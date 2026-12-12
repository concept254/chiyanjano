@extends('auth._shell', ['heading' => 'Log in', 'intro' => 'Access your account and requests.'])

@section('form')
    <form method="post" action="{{ route('login') }}" class="max-w-sm space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" required />
        <x-field name="password" label="Password" type="password" required />
        <label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
        <div class="flex flex-wrap items-center gap-4">
            <button class="btn-primary"><x-icon name="log-in" class="size-4" /> Log in</button>
            <a href="{{ route('password.request') }}" class="text-sm underline">Forgot password?</a>
            <a href="{{ route('register') }}" class="text-sm underline">Sign up</a>
        </div>
    </form>
    <details class="mt-8 border-t border-slate-100 pt-4 text-sm">
        <summary class="cursor-pointer font-semibold text-brand-800">Did not get your confirmation email?</summary>
        <form method="post" action="{{ route('verification.resend') }}" class="mt-3 flex max-w-sm gap-2">
            @csrf
            <input type="email" name="email" class="input" required placeholder="Your email" aria-label="Your email">
            <button class="btn-ghost shrink-0">Send again</button>
        </form>
    </details>
@endsection
