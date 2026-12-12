@props(['url', 'title', 'icon' => null, 'image' => null, 'badge' => null])
<a href="{{ $url }}" class="card group flex flex-col overflow-hidden transition hover:-translate-y-0.5 hover:border-brand-200 hover:shadow-md">
    @if ($image !== null)<x-img :src="$image" class="aspect-[16/8]" />@endif
    <div class="flex grow flex-col p-5">
        <div class="flex items-start justify-between gap-3">
            @if ($icon)<span class="icon-badge"><x-icon :name="$icon" /></span>@endif
            @if ($badge)<span class="badge">{{ $badge }}</span>@endif
        </div>
        <h3 class="mt-3">{{ $title }}</h3>
        <p class="mt-1.5 grow text-sm leading-6">{{ $slot }}</p>
        <span class="mt-3 inline-flex items-center gap-1 text-sm font-semibold text-brand-700">Learn more <x-icon name="arrow-right" class="size-4 transition group-hover:translate-x-1" /></span>
    </div>
</a>
