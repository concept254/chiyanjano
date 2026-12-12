@extends('layouts.site')

@section('content')
    @php
        $slideData = $slides->map(fn ($s) => [
            'heading' => $s->heading, 'subheading' => $s->subheading,
            'primaryLabel' => $s->primary_label, 'primaryUrl' => $s->primary_url,
            'secondaryLabel' => $s->secondary_label, 'secondaryUrl' => $s->secondary_url,
            'image' => asset($s->image ?: 'images/fallback.svg'),
        ])->values();
    @endphp
    @if ($slides->isNotEmpty())
        <div data-vue="HeroSlider" data-props="{{ json_encode(['slides' => $slideData, 'fallback' => asset('images/fallback.svg')]) }}">
            <div class="bg-brand-50">
                <div class="wrap min-h-[26rem] py-14 md:min-h-[29rem]">
                    <h1>{{ $slides->first()->heading }}</h1>
                    <p class="mt-4 max-w-xl">{{ $slides->first()->subheading }}</p>
                </div>
            </div>
        </div>
    @endif

    <section class="section">
        <div class="wrap grid items-center gap-10 lg:grid-cols-2">
            <div>
                <p class="eyebrow">About us</p>
                <h2 class="mt-1">Safe, seen and supported</h2>
                <p class="mt-3">{{ $settings['about_short'] ?? '' }}</p>
                <p class="mt-3 font-semibold italic text-brand-700">&ldquo;{{ $settings['tagline'] ?? '' }}&rdquo;</p>
                <div class="mt-5 flex flex-wrap gap-3">
                    <a href="{{ route('about') }}" class="btn-primary">More about us</a>
                    <a href="{{ route('about', 'vision-and-mission') }}" class="btn-ghost">Vision and mission</a>
                </div>
            </div>
            <div class="grid gap-3">
                @foreach ([['wind', 'Breathe', 'A space to pause and be heard without judgement.'], ['heart', 'Heal', 'Peer and community support, and the way to further help.'], ['sprout', 'Grow', 'Life skills, confidence, leadership and connection.']] as [$icon, $title, $text])
                    <div class="card flex gap-4 p-5">
                        <span class="icon-badge !bg-leaf-50 !text-leaf-700"><x-icon :name="$icon" /></span>
                        <div><h3>{{ $title }}</h3><p class="text-sm leading-6">{{ $text }}</p></div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <section class="section bg-brand-50/60">
        <div class="wrap">
            <x-heading eyebrow="Our work" title="Where we focus" :link="route('our-work')">Six areas that guide what we do.</x-heading>
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($focus as $item)
                    <x-card :url="route('our-work.show', $item->slug)" :title="$item->title" :icon="$item->icon">{{ $item->summary }}</x-card>
                @endforeach
            </div>
        </div>
    </section>

    @if ($services->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <x-heading eyebrow="Services" title="How we can help" :link="route('services')">Register, then send a request for any of these.</x-heading>
                <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($services as $item)
                        <x-card :url="route('services.show', $item->slug)" :title="$item->title" :icon="$item->icon" :image="$item->image ?? ''">{{ $item->summary }}</x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section bg-leaf-50">
        <div class="wrap">
            <x-heading eyebrow="Registering" title="Three simple steps" />
            <ol class="grid gap-5 md:grid-cols-3">
                @foreach ([['user-plus', '1. Sign up', 'Create an account with your name and email address.'], ['mail', '2. Confirm your email', 'Open the confirmation link we send you.'], ['user-check', '3. Get approved', 'Our team reviews your sign-up, then you can send requests.']] as [$icon, $title, $text])
                    <li class="card flex gap-4 p-5"><span class="icon-badge"><x-icon :name="$icon" /></span><div><h3>{{ $title }}</h3><p class="text-sm leading-6">{{ $text }}</p></div></li>
                @endforeach
            </ol>
        </div>
    </section>

    @if ($programmes->isNotEmpty())
        <section class="section">
            <div class="wrap">
                <x-heading eyebrow="Programmes" title="What we are building" :link="route('programmes')" />
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($programmes as $item)
                        <x-card :url="route('programmes.show', $item->slug)" :title="$item->title" :icon="$item->icon" :badge="ucfirst($item->status)">{{ $item->summary }}</x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    @if ($products->isNotEmpty())
        <section class="section bg-brand-50/60">
            <div class="wrap">
                <x-heading eyebrow="Products" title="Resources from Chiyanjano" :link="route('products')" />
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($products as $item)
                        <x-card :url="route('products.show', $item->slug)" :title="$item->title" :image="$item->image ?? ''" :badge="$item->price">{{ $item->summary }}</x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section border-t border-slate-100">
        <div class="wrap grid gap-10 lg:grid-cols-[1fr_1.6fr]">
            <div>
                <p class="eyebrow">FAQs</p>
                <h2 class="mt-1">Questions people ask</h2>
                <p class="mt-2">Can&rsquo;t find your answer? Send us a message.</p>
                <a href="{{ route('faqs') }}" class="btn-ghost btn-sm mt-4">All FAQs</a>
            </div>
            <x-faqs :faqs="$faqs" />
        </div>
    </section>

    @if ($posts->isNotEmpty())
        <section class="section bg-brand-50/60">
            <div class="wrap">
                <x-heading eyebrow="News and updates" title="Latest from us" :link="route('news')" />
                <div class="grid gap-5 md:grid-cols-3">
                    @foreach ($posts as $post)
                        <x-card :url="route('news.show', $post->slug)" :title="$post->title" :image="$post->image ?? ''" :badge="$post->category">{{ $post->excerpt }}</x-card>
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section class="section" id="subscribe">
        <div class="wrap">
            <div class="card mx-auto grid max-w-4xl items-center gap-6 bg-brand-50 p-7 md:grid-cols-2">
                <div class="flex gap-4">
                    <span class="icon-badge !bg-white"><x-icon name="bell-ring" /></span>
                    <div><h2>Stay in touch</h2><p class="text-sm leading-6">Programme updates and awareness messages by email. Unsubscribe any time.</p></div>
                </div>
                <x-subscribe />
            </div>
        </div>
    </section>

    <x-cta />
@endsection
