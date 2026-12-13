@extends('layouts.site')
@section('title', $meta->title)

@section('content')
    <x-page-header :title="$meta->title" :intro="$meta->intro" :image="$meta->image" />
    <x-with-sidebar heading="Related pages" :links="[
        ['label' => 'Who we work with', 'url' => route('about', 'who-we-work-with'), 'icon' => 'handshake'],
        ['label' => 'Programmes', 'url' => route('programmes'), 'icon' => 'calendar-days'],
        ['label' => 'Our values', 'url' => route('about', 'values'), 'icon' => 'scale'],
        ['label' => 'Contact us', 'url' => route('contact'), 'icon' => 'mail'],
    ]">
        <x-page-body :page="$meta" />
        <div class="mt-6 grid gap-5 sm:grid-cols-2">
            @foreach ([
                ['hand-helping', 'Volunteer', 'Give your time to awareness activities, outreach and programme support.', 'I would like to volunteer'],
                ['handshake', 'Collaborate', 'Schools, universities, community and youth organisations: plan something with us.', 'Partnership enquiry'],
                ['lightbulb', 'Share expertise', 'Mental health, social service and other professionals can advise, train or support.', 'Sharing my expertise'],
                ['heart', 'Support our work', 'Donors, businesses and well-wishers can ask how to support what we are building.', 'Supporting Chiyanjano'],
            ] as [$icon, $title, $text, $subject])
                <div class="card flex flex-col p-6">
                    <span class="icon-badge"><x-icon :name="$icon" /></span>
                    <h3 class="mt-3">{{ $title }}</h3>
                    <p class="mt-1 grow text-sm leading-6">{{ $text }}</p>
                    <a href="{{ route('contact', ['subject' => $subject]) }}" class="btn-ghost btn-sm mt-4 self-start">Get in touch</a>
                </div>
            @endforeach
        </div>
    </x-with-sidebar>
@endsection
