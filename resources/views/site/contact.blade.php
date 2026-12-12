@extends('layouts.site')
@section('title', 'Contact us')

@php
    $s = \App\Models\Setting::map();
    $lat = (float) ($s['map_lat'] ?? -13.25);
    $lng = (float) ($s['map_lng'] ?? 34.3);
    $span = (float) ($s['map_span'] ?? 4);
    $bbox = implode(',', [$lng - $span / 2, $lat - $span / 2, $lng + $span / 2, $lat + $span / 2]);
    $map = 'https://www.openstreetmap.org/export/embed.html?bbox='.$bbox.'&layer=mapnik'.(! empty($s['address']) ? "&marker={$lat},{$lng}" : '');
    $details = array_filter([
        ['map-pin', 'Location', $s['address'] ?? ($s['country'] ?? 'Malawi'), null],
        ! empty($s['email']) ? ['mail', 'Email', $s['email'], 'mailto:'.$s['email']] : null,
        ! empty($s['phone']) ? ['phone', 'Phone', $s['phone'], 'tel:'.preg_replace('/\s+/', '', $s['phone'])] : null,
        ! empty($s['whatsapp']) ? ['message-circle', 'WhatsApp', $s['whatsapp'], 'https://wa.me/'.preg_replace('/\D+/', '', $s['whatsapp'])] : null,
        ! empty($s['office_hours']) ? ['clock', 'Office hours', $s['office_hours'], null] : null,
    ]);
@endphp

@section('content')
    <x-page-header title="Contact Us" intro="Questions, partnership ideas or offers to help: send us a message." image="images/art/header-contact.svg" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'FAQs', 'url' => route('faqs'), 'icon' => 'circle-question-mark'],
        ['label' => 'Services', 'url' => route('services'), 'icon' => 'hand-heart'],
        ['label' => 'Get involved', 'url' => route('get-involved'), 'icon' => 'heart-handshake'],
    ]">
        <div class="grid gap-4 sm:grid-cols-2">
            @foreach ($details as [$icon, $label, $value, $url])
                <div class="card flex gap-4 p-5">
                    <span class="icon-badge"><x-icon :name="$icon" /></span>
                    <div class="min-w-0"><h3>{{ $label }}</h3>
                        @if ($url)<a href="{{ $url }}" class="break-words text-sm text-brand-700 underline">{{ $value }}</a>@else<p class="whitespace-pre-line text-sm">{{ $value }}</p>@endif
                    </div>
                </div>
            @endforeach
        </div>

        <h2 class="mt-10">Send a message</h2>
        <p class="mt-1 text-sm">Please do not include sensitive health details here. If you are in danger, <a href="{{ route('urgent-help') }}" class="font-semibold underline">get urgent help</a>.</p>
        <div class="mt-4"><x-flash /></div>
        <form method="post" action="{{ route('contact.send') }}" class="grid gap-4 sm:grid-cols-2">
            @csrf
            <input type="text" name="website" class="hidden" tabindex="-1" autocomplete="off" aria-hidden="true">
            <x-field name="name" label="Your name" required />
            <x-field name="email" label="Email" type="email" required />
            <x-field name="phone" label="Phone (optional)" />
            <x-field name="subject" label="Subject" :value="is_string(request('subject')) ? request('subject') : null" required />
            <x-field name="message" label="Message" type="textarea" required class="sm:col-span-2" />
            <div><button class="btn-primary"><x-icon name="send" class="size-4" /> Send message</button></div>
        </form>

        <h2 class="mb-4 mt-10">Find us</h2>
        <div class="smart-img h-80 rounded-xl border border-slate-200">
            <span class="spinner"></span>
            <iframe class="relative size-full" src="{{ $map }}" title="Map of {{ $s['address'] ?? 'Malawi' }}" loading="lazy"></iframe>
        </div>
    </x-with-sidebar>
@endsection
