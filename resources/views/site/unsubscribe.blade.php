@extends('layouts.site')
@section('title', 'Unsubscribe')

@section('content')
    <div class="wrap section max-w-lg text-center">
        <h1>Unsubscribe from updates?</h1>
        <form method="post" action="{{ route('unsubscribe', $token) }}" class="mt-5">@csrf<button class="btn-primary">Yes, unsubscribe me</button></form>
    </div>
@endsection
