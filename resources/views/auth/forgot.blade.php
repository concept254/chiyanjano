@extends('auth._shell', ['heading' => 'Reset password', 'intro' => 'We will email you a reset link.'])

@section('form')
    <form method="post" action="{{ route('password.email') }}" class="max-w-sm space-y-4">
        @csrf
        <x-field name="email" label="Email" type="email" required />
        <button class="btn-primary">Send reset link</button>
    </form>
@endsection
