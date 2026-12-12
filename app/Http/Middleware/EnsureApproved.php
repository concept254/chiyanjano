<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EnsureApproved
{
    /** Signs out anyone whose account is no longer approved. */
    public function handle(Request $request, Closure $next)
    {
        if ($request->user() && $request->user()->status !== 'approved') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')->withErrors(['email' => 'This account is not currently active.']);
        }

        return $next($request);
    }
}
