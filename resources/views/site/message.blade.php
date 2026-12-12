@extends('layouts.site')
@section('title', $title)

@section('content')
    <div class="wrap section max-w-lg text-center">
        <span class="icon-badge !bg-leaf-50 !text-leaf-700"><x-icon name="check" /></span>
        <h1 class="mt-4">{{ $title }}</h1>
        <p class="mt-2">{{ $text }}</p>
        @isset($link)<a href="{{ $link }}" class="btn-ghost mt-5">{{ $linkLabel }}</a>@endisset
    </div>
@endsection
