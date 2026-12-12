@extends('layouts.site')
@section('title', $item->title)
@section('description', $item->summary)

@section('content')
    <x-page-header :title="$item->title" :intro="$item->summary" :image="'images/art/'.$header.'.svg'" :crumbs="[$title => route($section)]" />
    <x-with-sidebar :heading="'More in '.$title" :links="$siblings->map(fn ($s) => ['label' => $s->title, 'url' => route($section.'.show', $s->slug), 'icon' => $s->icon])->all()">
        <x-img :src="$item->image" :alt="$item->title" class="mb-6 aspect-[16/6] rounded-xl" />
        <div class="mb-5 flex flex-wrap items-center gap-3">
            <span class="icon-badge"><x-icon :name="$item->icon" /></span>
            @if ($section === 'programmes')<span class="badge">Status: {{ ucfirst($item->status) }}</span>@endif
            @if ($section === 'services' && $item->audience)<span class="badge">For: {{ $item->audience }}</span>@endif
            @if ($section === 'products' && $item->price)<span class="badge">{{ $item->price }}</span>@endif
        </div>
        <div class="prose-site">{{ \App\Support\Md::render($item->body) }}</div>
        <div class="mt-8 flex flex-wrap gap-3">
            @if ($section === 'services')
                <a href="{{ auth()->check() ? route('account', ['service' => $item->id]) : route('register', ['service' => $item->title]) }}" class="btn-primary"><x-icon name="send" class="size-4" /> Request this service</a>
            @endif
            <a href="{{ route('contact', ['subject' => $item->title]) }}" class="btn-ghost"><x-icon name="mail" class="size-4" /> Ask a question</a>
        </div>
    </x-with-sidebar>
    <x-cta />
@endsection
