@extends('layouts.site')
@section('title', $page->title)
@section('description', $page->intro)

@section('content')
    <x-page-header :title="$page->title" :intro="$page->intro" :image="$page->image ?: 'images/art/header-default.svg'" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'Safeguarding', 'url' => route('safeguarding'), 'icon' => 'shield-check'],
        ['label' => 'Privacy notice', 'url' => route('privacy'), 'icon' => 'lock'],
        ['label' => 'Terms of use', 'url' => route('terms'), 'icon' => 'scale'],
        ['label' => 'Contact us', 'url' => route('contact'), 'icon' => 'mail'],
    ]">
        <div class="prose-site">{{ \App\Support\Md::render($page->body) }}</div>
    </x-with-sidebar>
@endsection
