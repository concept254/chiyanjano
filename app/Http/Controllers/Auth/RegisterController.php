<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\Service;
use App\Models\User;
use App\Notifications\SiteMessage;
use App\Support\Notify;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\URL;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    // Identical for new and existing addresses, so nobody can find out who has an account.
    private const SENT = 'Please check your email. If the address can be registered, we have sent you a confirmation link.';

    public function create(Request $request)
    {
        return view('auth.register', [
            'services' => Service::published()->ordered()->pluck('title'),
            'selected' => $request->query('service'),
        ]);
    }

    public function store(Request $request)
    {
        if ($request->filled('website')) {
            return redirect()->route('login')->with('status', self::SENT);
        }

        $data = $request->validate([
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:190',
            'phone' => 'nullable|string|max:40',
            'organisation' => 'nullable|string|max:190',
            'interest' => 'nullable|string|max:190',
            'password' => ['required', 'confirmed', Password::min(10)],
            'adult' => 'accepted',
            'consent' => 'accepted',
        ], ['adult.accepted' => 'Online accounts are for people aged 18 and over.']);

        $data['email'] = strtolower($data['email']);
        $existing = User::where('email', $data['email'])->first();

        if (! $existing) {
            $user = User::create($data)->refresh();
            ActivityLog::record('signup', "New sign-up: {$user->email}", $user);
            $this->sendConfirmation($user);
        } elseif ($existing->status === 'pending_email') {
            $this->sendConfirmation($existing);
        } else {
            Notify::send($existing, new SiteMessage(
                'You already have an account',
                ['Someone tried to register with your email address. If it was you, sign in or reset your password.'],
                'Sign in',
                route('login'),
            ));
        }

        return redirect()->route('login')->with('status', self::SENT);
    }

    public function confirm(User $user, string $hash)
    {
        abort_unless(hash_equals(sha1($user->email), $hash), 403);

        if ($user->status === 'pending_email') {
            $user->forceFill(['email_verified_at' => now(), 'status' => 'pending_approval'])->save();
            ActivityLog::record('email_confirmed', "Email confirmed: {$user->email}", $user);
            Notify::staff('A sign-up is waiting for approval', "{$user->name} has confirmed their email address.", route('admin.signups'));
        }

        return view('site.message', [
            'title' => 'Email confirmed',
            'text' => $user->status === 'approved'
                ? 'Your account is already approved. You can sign in.'
                : 'Thank you. Our team will review your sign-up and email you once it has been approved.',
            'link' => route('home'),
            'linkLabel' => 'Back to the website',
        ]);
    }

    public function resend(Request $request)
    {
        $data = $request->validate(['email' => 'required|email']);
        $user = User::where('email', strtolower($data['email']))->where('status', 'pending_email')->first();
        if ($user) {
            $this->sendConfirmation($user);
        }

        return back()->with('status', self::SENT);
    }

    private function sendConfirmation(User $user): void
    {
        Notify::send($user, new SiteMessage(
            'Confirm your email address',
            ['Open the link below to confirm your email address. The link works for 48 hours.', 'If you did not register, you can ignore this email.'],
            'Confirm my email',
            URL::temporarySignedRoute('verification.confirm', now()->addHours(48), ['user' => $user->id, 'hash' => sha1($user->email)]),
        ));
    }
}
