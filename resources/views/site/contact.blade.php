@extends('layouts.site')
@section('title', $meta->title)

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
    <x-page-header :title="$meta->title" :intro="$meta->intro" :image="$meta->image" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'FAQs', 'url' => route('faqs'), 'icon' => 'circle-question-mark'],
        ['label' => 'Services', 'url' => route('services'), 'icon' => 'hand-heart'],
        ['label' => 'Get involved', 'url' => route('get-involved'), 'icon' => 'heart-handshake'],
    ]">
        <x-page-body :page="$meta" />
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

        @if ($branches->isNotEmpty())
            <h2 class="mb-4 mt-10">Our branches</h2>
            <div class="space-y-8">
                @foreach ($branches as $country => $list)
                    <section>
                        <h3 class="mb-3 flex items-center gap-2 text-base"><x-icon name="globe" class="size-5 text-brand-700" /> {{ $country }}</h3>
                        <div class="grid gap-4 sm:grid-cols-2">
                            @foreach ($list as $b)
                                <div class="card p-5">
                                    <h4 class="font-semibold text-brand-900">{{ $b->name }}@if ($b->city)<span class="font-normal text-slate-500"> · {{ $b->city }}</span>@endif</h4>
                                    <ul class="mt-3 space-y-2 text-sm">
                                        @if ($b->address)<li class="flex gap-2"><x-icon name="map-pin" class="mt-0.5 size-4 shrink-0 text-brand-700" /><span class="whitespace-pre-line">{{ $b->address }}</span></li>@endif
                                        @if ($b->phone)<li class="flex gap-2"><x-icon name="phone" class="mt-0.5 size-4 shrink-0 text-brand-700" /><a href="tel:{{ preg_replace('/[^\d+]/', '', $b->phone) }}" class="underline">{{ $b->phone }}</a></li>@endif
                                        @if ($b->email)<li class="flex gap-2"><x-icon name="mail" class="mt-0.5 size-4 shrink-0 text-brand-700" /><a href="mailto:{{ $b->email }}" class="break-all underline">{{ $b->email }}</a></li>@endif
                                        @if ($b->whatsapp)<li class="flex gap-2"><x-icon name="message-circle" class="mt-0.5 size-4 shrink-0 text-brand-700" /><a href="https://wa.me/{{ preg_replace('/\D+/', '', $b->whatsapp) }}" class="underline">{{ $b->whatsapp }}</a></li>@endif
                                        @if ($b->hours)<li class="flex gap-2"><x-icon name="clock" class="mt-0.5 size-4 shrink-0 text-brand-700" /><span>{{ $b->hours }}</span></li>@endif
                                        @if (is_numeric($b->latitude) && is_numeric($b->longitude))<li class="flex gap-2"><x-icon name="external-link" class="mt-0.5 size-4 shrink-0 text-brand-700" /><a href="https://www.openstreetmap.org/?mlat={{ $b->latitude }}&amp;mlon={{ $b->longitude }}#map=15/{{ $b->latitude }}/{{ $b->longitude }}" target="_blank" rel="noopener" class="underline">View on map</a></li>@endif
                                    </ul>
                                </div>
                            @endforeach
                        </div>
                    </section>
                @endforeach
            </div>
        @endif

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
