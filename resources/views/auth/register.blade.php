@extends('auth._shell', ['heading' => 'Sign up', 'intro' => 'Register for a consultation and other services.'])

@section('form')
    <form method="post" action="{{ route('register') }}" class="grid gap-4 sm:grid-cols-2">
        @csrf
        <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
        <x-field name="name" label="Full name" required />
        <x-field name="email" label="Email" type="email" required />
        <x-field name="phone" label="Phone (optional)" />
        <x-field name="organisation" label="Organisation or school (optional)" />
        <div class="sm:col-span-2">
            <label class="label" for="interest">What are you interested in?</label>
            <select class="input" id="interest" name="interest">
                <option value="">Not sure yet</option>
                @foreach ($services as $service)
                    <option @selected(old('interest', $selected) === $service)>{{ $service }}</option>
                @endforeach
            </select>
        </div>
        <x-field name="password" label="Password (10 characters or more)" type="password" required />
        <x-field name="password_confirmation" label="Confirm password" type="password" required />
        <div class="space-y-2 text-sm sm:col-span-2">
            <label class="flex gap-2"><input type="checkbox" name="adult" value="1" class="mt-1.5" required> I am 18 or older.</label>
            <label class="flex gap-2"><input type="checkbox" name="consent" value="1" class="mt-1.5" required> <span>I agree to the <a class="underline" href="{{ route('terms') }}" target="_blank">terms</a> and <a class="underline" href="{{ route('privacy') }}" target="_blank">privacy notice</a>.</span></label>
            <p class="text-slate-500">Under 18? Ask a parent or guardian to <a class="underline" href="{{ route('contact') }}">contact us</a> with you, or call the child helpline on 116.</p>
        </div>
        <div class="flex flex-wrap items-center gap-4 sm:col-span-2">
            <button class="btn-primary"><x-icon name="user-plus" class="size-4" /> Create account</button>
            <a href="{{ route('login') }}" class="text-sm underline">I already have an account</a>
        </div>
    </form>
@endsection
