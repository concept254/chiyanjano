@extends('layouts.admin')
@section('title', 'Message')

@section('content')
    <div class="card max-w-2xl p-6">
        <h2>{{ $item->subject }}</h2>
        <p class="mt-1 text-sm">{{ $item->name }} &middot; {{ $item->email }} &middot; {{ $item->phone }}</p>
        <p class="mt-4 whitespace-pre-line">{{ $item->message }}</p>
        <div class="mt-6 flex gap-3">
            <a href="mailto:{{ $item->email }}?subject={{ rawurlencode('Re: '.$item->subject) }}" data-no-progress class="btn-primary"><x-icon name="mail" class="size-4" /> Reply</a>
            <form method="post" action="{{ route('admin.messages.destroy', $item) }}" data-confirm="Delete this message?">@csrf @method('DELETE')<button class="btn-danger">Delete</button></form>
        </div>
    </div>
@endsection
