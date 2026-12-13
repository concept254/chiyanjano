@extends('layouts.site')
@section('title', $meta->title)

@section('content')
    <x-page-header :title="$meta->title" :intro="$meta->intro" :image="$meta->image" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'About us', 'url' => route('about'), 'icon' => 'info'],
        ['label' => 'Services', 'url' => route('services'), 'icon' => 'hand-heart'],
        ['label' => 'Safeguarding', 'url' => route('safeguarding'), 'icon' => 'shield-check'],
        ['label' => 'Contact us', 'url' => route('contact'), 'icon' => 'mail'],
    ]">
        <x-page-body :page="$meta" />
        <div class="space-y-10">
            @foreach ($groups as $category => $faqs)
                <div><h2 class="mb-4">{{ $category }}</h2><x-faqs :faqs="$faqs" /></div>
            @endforeach
        </div>
    </x-with-sidebar>
    <x-cta />
@endsection
