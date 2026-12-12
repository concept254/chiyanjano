@extends('layouts.site')
@section('title', 'Frequently asked questions')

@section('content')
    <x-page-header title="FAQs" intro="Answers about Chiyanjano, support, programmes and getting involved." image="images/art/header-default.svg" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'About us', 'url' => route('about'), 'icon' => 'info'],
        ['label' => 'Services', 'url' => route('services'), 'icon' => 'hand-heart'],
        ['label' => 'Safeguarding', 'url' => route('safeguarding'), 'icon' => 'shield-check'],
        ['label' => 'Contact us', 'url' => route('contact'), 'icon' => 'mail'],
    ]">
        <div class="space-y-10">
            @foreach ($groups as $category => $faqs)
                <div><h2 class="mb-4">{{ $category }}</h2><x-faqs :faqs="$faqs" /></div>
            @endforeach
        </div>
    </x-with-sidebar>
    <x-cta />
@endsection
