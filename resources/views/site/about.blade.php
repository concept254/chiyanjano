@extends('layouts.site')
@section('title', $title)
@section('description', $intro)

@php
    $links = [
        ['label' => 'About us', 'url' => route('about'), 'icon' => 'info'],
        ['label' => 'Our story', 'url' => route('about', 'our-story'), 'icon' => 'book-open'],
        ['label' => 'Vision, mission and goals', 'url' => route('about', 'vision-and-mission'), 'icon' => 'target'],
        ['label' => 'Our values', 'url' => route('about', 'values'), 'icon' => 'scale'],
        ['label' => 'Who we work with', 'url' => route('about', 'who-we-work-with'), 'icon' => 'handshake'],
        ['label' => 'Our team', 'url' => route('about', 'team'), 'icon' => 'users'],
        ['label' => 'FAQs', 'url' => route('faqs'), 'icon' => 'circle-question-mark'],
    ];
@endphp

@section('content')
    <x-page-header :title="$title" :intro="$intro" image="images/art/header-about.svg" :crumbs="$section ? ['About Us' => route('about')] : []" />
    <x-with-sidebar heading="About Chiyanjano" :links="$links">
        <div class="space-y-12">
            @if (! $section)
                <div class="prose-site">
                    <p>Chiyanjano Social and Mental Wellness is a growing, community focused organisation in Malawi working to promote mental wellness, social wellbeing, peer support, youth empowerment and community connection.</p>
                    <p>We aim to help create communities where people feel safe to speak, seek support, learn, connect and grow.</p>
                </div>
            @endif
            @if (! $section || $section === 'our-story')@include('site.partials.story')@endif
            @if (! $section || $section === 'vision-and-mission')@include('site.partials.vision', ['full' => (bool) $section])@endif
            @if (! $section || $section === 'values')@include('site.partials.values')@endif
            @if (! $section || $section === 'who-we-work-with')@include('site.partials.partners')@endif
            @if (! $section || $section === 'team')@include('site.partials.team')@endif
            @if (! $section && $faqs->isNotEmpty())
                <div><h2 class="mb-4">Common questions</h2><x-faqs :faqs="$faqs" /></div>
            @endif
        </div>
    </x-with-sidebar>
    <x-cta />
@endsection
