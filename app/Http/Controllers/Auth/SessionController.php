<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class SessionController extends Controller
{
    public function create()
    {
        return view('auth.login');
    }

    public function store(Request $request)
    {
        $credentials = $request->validate(['email' => 'required|email', 'password' => 'required|string']);
        $credentials['email'] = strtolower($credentials['email']);

        if (! Auth::validate($credentials)) {
            ActivityLog::record('login_failed', "Failed sign-in for {$credentials['email']}");
            throw ValidationException::withMessages(['email' => 'Those details do not match our records.']);
        }

        // The password is correct, so it is safe to explain why access is not yet possible.
        $user = Auth::getProvider()->retrieveByCredentials($credentials);
        if ($user->status !== 'approved') {
            throw ValidationException::withMessages(['email' => match ($user->status) {
                'pending_email' => 'Please confirm your email address first. You can request a new link below.',
                'pending_approval' => 'Your sign-up is waiting for approval. We will email you.',
                default => 'This account is not currently active.',
            }]);
        }

        Auth::login($user, $request->boolean('remember'));
        $request->session()->regenerate();
        $user->forceFill(['last_login_at' => now()])->save();
        ActivityLog::record('login', "{$user->email} signed in", $user);

        return redirect()->intended($user->isStaff() ? route('admin.dashboard') : route('account'));
    }

    public function destroy(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
