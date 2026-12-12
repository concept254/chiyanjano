@extends('layouts.site')
@section('title', 'Get urgent help')

@section('content')
    <x-page-header title="Get Urgent Help" intro="You do not have to face this alone. These services can help now." image="images/art/header-help.svg" />
    <div class="wrap section max-w-4xl">
        <div class="flex gap-4 rounded-xl border border-amber-200 bg-amber-50 p-5">
            <x-icon name="triangle-alert" class="size-6 text-amber-700" />
            <p><strong>If someone is in immediate danger, go to the nearest hospital or call the police.</strong> Chiyanjano is not an emergency service. If a number below does not connect, try another or go to the nearest health facility.</p>
        </div>
        <ul class="mt-6 grid gap-4 sm:grid-cols-2">
            @foreach ($helplines as $line)
                <li class="card p-5">
                    <h3>{{ $line->name }}</h3>
                    <p class="mt-2 flex flex-wrap items-center gap-2">
                        <x-icon name="phone-call" class="size-5 text-leaf-700" />
                        @foreach (preg_split('/\s+or\s+/', $line->number) as $number)
                            <a href="tel:{{ preg_replace('/[^\d+]/', '', $number) }}" class="text-xl font-semibold text-brand-800 underline">{{ $number }}</a>@if (! $loop->last)<span class="text-sm">or</span>@endif
                        @endforeach
                    </p>
                    <p class="mt-2 text-sm leading-6">{{ $line->description }}</p>
                </li>
            @endforeach
        </ul>
        <p class="mt-6 text-sm">Telling a trusted friend, family member, teacher or health worker how you are feeling is also a good step.</p>
    </div>
@endsection
