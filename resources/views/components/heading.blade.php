@props(['eyebrow' => null, 'title', 'link' => null, 'linkLabel' => 'View all'])
<div class="mb-8 flex flex-wrap items-end justify-between gap-4">
    <div class="max-w-2xl">
        @if ($eyebrow)<p class="eyebrow">{{ $eyebrow }}</p>@endif
        <h2 class="mt-1">{{ $title }}</h2>
        @if (! $slot->isEmpty())<p class="mt-2">{{ $slot }}</p>@endif
    </div>
    @if ($link)<a href="{{ $link }}" class="btn-ghost btn-sm">{{ $linkLabel }} <x-icon name="arrow-right" class="size-3.5" /></a>@endif
</div>
