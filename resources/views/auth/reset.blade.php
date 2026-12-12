@extends('auth._shell', ['heading' => 'Choose a new password', 'intro' => 'Use at least 10 characters.'])

@section('form')
    <form method="post" action="{{ route('password.update') }}" class="max-w-sm space-y-4">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        <x-field name="email" label="Email" type="email" :value="$email" required />
        <x-field name="password" label="New password" type="password" required />
        <x-field name="password_confirmation" label="Confirm new password" type="password" required />
        <button class="btn-primary">Save password</button>
    </form>
@endsection
