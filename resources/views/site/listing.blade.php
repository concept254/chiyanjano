@extends('layouts.site')
@section('title', $meta->title)
@section('description', $meta->intro)

@section('content')
    <x-page-header :title="$meta->title" :intro="$meta->intro" :image="$meta->image" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'Our work', 'url' => route('our-work'), 'icon' => 'compass'],
        ['label' => 'Programmes', 'url' => route('programmes'), 'icon' => 'calendar-days'],
        ['label' => 'Services', 'url' => route('services'), 'icon' => 'hand-heart'],
        ['label' => 'Get involved', 'url' => route('get-involved'), 'icon' => 'heart-handshake'],
        ['label' => 'FAQs', 'url' => route('faqs'), 'icon' => 'circle-question-mark'],
    ]">
        <x-page-body :page="$meta" />
        @if ($section === 'programmes')
            <p class="mb-6 flex gap-3 rounded-xl bg-brand-50 p-4 text-sm"><x-icon name="info" class="mt-1 text-brand-700" /> Programmes are prioritised according to our capacity, community needs, available resources and appropriate safeguarding arrangements. Each one shows its current status.</p>
        @endif
        <div class="grid gap-5 sm:grid-cols-2">
            @forelse ($items as $item)
                <x-card :url="route($section.'.show', $item->slug)" :title="$item->title" :icon="$item->icon" :image="$item->image ?? ''"
                        :badge="$section === 'programmes' ? ucfirst($item->status) : ($section === 'products' ? $item->price : null)">{{ $item->summary }}</x-card>
            @empty
                <div class="card p-6 sm:col-span-2"><h3>Nothing to show yet</h3><p class="text-sm">Please check back soon, or <a href="{{ route('contact') }}" class="underline">contact us</a>.</p></div>
            @endforelse
        </div>
    </x-with-sidebar>
    <x-cta />
@endsection
