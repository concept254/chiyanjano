@extends('layouts.site')
@section('title', $heading)

@section('content')
    <x-page-header :title="$heading" :intro="$intro" image="images/art/header-default.svg" />
    <div class="wrap section grid gap-10 lg:grid-cols-[minmax(0,1fr)_19rem]">
        <div class="card w-full max-w-2xl p-6 md:p-8">
            <x-flash />
            @yield('form')
        </div>
        <aside class="space-y-4">
            @foreach ([['mail', 'Email confirmation', 'We send a link to confirm your address. It works for 48 hours.'], ['user-check', 'Approval', 'Our team reviews every sign-up to keep the community safe.'], ['lock', 'Your privacy', 'We handle personal information carefully.']] as [$icon, $title, $text])
                <div class="card flex gap-4 p-4"><span class="icon-badge"><x-icon :name="$icon" /></span><div><h3>{{ $title }}</h3><p class="text-sm leading-6">{{ $text }}</p></div></div>
            @endforeach
        </aside>
    </div>
@endsection
