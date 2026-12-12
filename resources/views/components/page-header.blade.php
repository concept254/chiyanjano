@props(['title', 'intro' => null, 'image' => 'images/art/header-default.svg', 'crumbs' => []])
<header class="relative border-b border-brand-100">
    <x-img :src="$image" eager class="!absolute inset-0" />
    <div class="absolute inset-0 bg-gradient-to-r from-white via-white/90 to-white/20"></div>
    <div class="wrap relative py-10 md:py-14">
        <nav aria-label="Breadcrumb">
            <ol class="flex flex-wrap items-center gap-1.5 text-xs font-semibold text-slate-500">
                <li><a href="{{ route('home') }}" class="inline-flex items-center gap-1 hover:text-brand-700"><x-icon name="house" class="size-3.5" /> Home</a></li>
                @foreach ($crumbs as $label => $url)
                    <li class="flex items-center gap-1.5"><x-icon name="chevron-right" class="size-3" /><a href="{{ $url }}" class="hover:text-brand-700">{{ $label }}</a></li>
                @endforeach
                <li class="flex items-center gap-1.5 text-brand-800" aria-current="page"><x-icon name="chevron-right" class="size-3" />{{ $title }}</li>
            </ol>
        </nav>
        <h1 class="mt-3 max-w-2xl">{{ $title }}</h1>
        @if ($intro)<p class="mt-2 max-w-xl">{{ $intro }}</p>@endif
    </div>
</header>
