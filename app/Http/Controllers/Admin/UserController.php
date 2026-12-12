<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use App\Notifications\SiteMessage;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function signups()
    {
        return view('admin.users.signups', [
            'users' => User::whereIn('status', ['pending_approval', 'pending_email'])->orderBy('status')->latest('id')->paginate(20),
        ]);
    }

    public function index(Request $request)
    {
        $q = trim((string) $request->query('q'));
        $status = $request->query('status');

        return view('admin.users.index', [
            'users' => User::query()
                ->when($q !== '', fn ($query) => $query->where(fn ($w) => $w->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%")))
                ->when($status, fn ($query) => $query->where('status', $status))
                ->latest('id')->paginate(20)->withQueryString(),
            'q' => $q,
            'status' => $status,
        ]);
    }

    public function approve(Request $request, User $user)
    {
        abort_unless($user->status === 'pending_approval', 422, 'Only confirmed sign-ups can be approved.');
        $user->forceFill(['status' => 'approved', 'approved_at' => now(), 'approved_by' => $request->user()->id])->save();
        ActivityLog::record('signup_approved', "Approved {$user->email}", $user);
        Notify::send($user, new SiteMessage('Your account is approved', ['You can now sign in and request services.'], 'Sign in', route('login')));

        return back()->with('status', "{$user->name} has been approved.");
    }

    public function reject(User $user)
    {
        abort_if($user->isStaff(), 403);
        $user->forceFill(['status' => 'rejected'])->save();
        ActivityLog::record('signup_rejected', "Declined {$user->email}", $user);
        Notify::send($user, new SiteMessage('About your sign-up', ['We are not able to approve your account at this time. You are welcome to contact us.'], 'Contact us', route('contact')));

        return back()->with('status', "{$user->name} has been declined.");
    }

    public function edit(Request $request, User $user)
    {
        $this->guard($request, $user);

        return view('admin.users.edit', ['user' => $user]);
    }

    public function update(Request $request, User $user)
    {
        $this->guard($request, $user);
        $super = $request->user()->isSuperAdmin();
        $self = $user->is($request->user());

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'phone' => 'nullable|string|max:40',
            'organisation' => 'nullable|string|max:190',
            'status' => ['required', Rule::in(array_keys(User::STATUSES))],
            'role' => [$super ? 'required' : 'prohibited', Rule::in(array_keys(User::ROLES))],
        ]);

        $user->fill(collect($data)->only('name', 'phone', 'organisation')->all());
        // Nobody can lock themselves out.
        if (! $self) {
            $user->status = $data['status'];
            if ($super) {
                $user->role = $data['role'];
            }
        }
        $user->save();
        ActivityLog::record('user_updated', "Updated {$user->email} ({$user->role}, {$user->status})", $user);

        return redirect()->route('admin.users.index')->with('status', 'User saved.');
    }

    public function destroy(Request $request, User $user)
    {
        abort_unless($request->user()->isSuperAdmin(), 403);
        abort_if($user->is($request->user()), 422, 'You cannot delete your own account.');
        ActivityLog::record('user_deleted', "Deleted {$user->email}", $user);
        $user->delete();

        return redirect()->route('admin.users.index')->with('status', 'User deleted.');
    }

    /** Only a super administrator may manage staff accounts. */
    private function guard(Request $request, User $user): void
    {
        abort_if($user->isStaff() && ! $request->user()->isSuperAdmin(), 403);
    }
}
