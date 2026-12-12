@extends('layouts.site')
@section('title', 'News and updates')

@section('content')
    <x-page-header title="News and Updates" intro="Stories, event updates, awareness messages and announcements." image="images/art/header-news.svg" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'Programmes', 'url' => route('programmes'), 'icon' => 'calendar-days'],
        ['label' => 'Our work', 'url' => route('our-work'), 'icon' => 'compass'],
        ['label' => 'Get involved', 'url' => route('get-involved'), 'icon' => 'heart-handshake'],
    ]">
        <div class="grid gap-5 sm:grid-cols-2">
            @forelse ($posts as $post)
                <x-card :url="route('news.show', $post->slug)" :title="$post->title" :image="$post->image ?? ''" :badge="$post->category">{{ $post->excerpt }}</x-card>
            @empty
                <p>No news yet.</p>
            @endforelse
        </div>
        <div class="mt-8">{{ $posts->links() }}</div>
        <div class="card mt-10 p-6"><h3 class="mb-3 flex items-center gap-2"><x-icon name="bell-ring" /> Get updates by email</h3><x-subscribe /></div>
    </x-with-sidebar>
@endsection
