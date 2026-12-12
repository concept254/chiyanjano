@extends('layouts.site')
@section('title', $post->title)
@section('description', $post->excerpt)

@section('content')
    <x-page-header :title="$post->title" :intro="$post->excerpt" image="images/art/header-news.svg" :crumbs="['News' => route('news')]" />
    <x-with-sidebar heading="Recent updates" :links="$recent->map(fn ($p) => ['label' => $p->title, 'url' => route('news.show', $p->slug), 'icon' => 'newspaper'])->all()">
        <article>
            <p class="mb-4 flex items-center gap-3 text-xs font-semibold text-slate-500"><span class="badge">{{ $post->category }}</span> <x-icon name="calendar-days" class="size-4" /> {{ $post->published_at->format('j F Y') }}</p>
            <x-img :src="$post->image" :alt="$post->title" class="mb-6 aspect-[16/6] rounded-xl" />
            <div class="prose-site">{{ \App\Support\Md::render($post->body) }}</div>
        </article>
    </x-with-sidebar>
    <x-cta />
@endsection
