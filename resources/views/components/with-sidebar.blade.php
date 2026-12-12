@props(['heading' => 'Explore', 'links' => []])
<div class="wrap section grid gap-10 lg:grid-cols-[minmax(0,1fr)_17rem]">
    <div class="min-w-0">{{ $slot }}</div>
    <aside class="space-y-5">
        @if ($links)
            <nav class="card p-3" aria-label="{{ $heading }}">
                <p class="eyebrow px-3 pb-2 pt-1">{{ $heading }}</p>
                @foreach ($links as $link)
                    <a href="{{ $link['url'] }}" @class(['side-link', 'bg-brand-50 font-semibold !text-brand-800' => url()->current() === $link['url']])>
                        <x-icon :name="$link['icon']" class="size-4 text-leaf-700" /> {{ $link['label'] }}
                    </a>
                @endforeach
            </nav>
        @endif
        <div class="card bg-leaf-50 p-5">
            <span class="icon-badge !bg-white !text-leaf-700"><x-icon name="calendar-heart" /></span>
            <h3 class="mt-3">Ask for a consultation</h3>
            <p class="mt-1 text-sm leading-6">Register, confirm your email and send us a request.</p>
            <a href="{{ auth()->check() ? route('account') : route('register') }}" class="btn-primary btn-sm mt-3">Get started</a>
        </div>
        <div class="card border-amber-200 bg-amber-50 p-5">
            <h3 class="flex items-center gap-2"><x-icon name="life-buoy" class="size-5 text-amber-700" /> Need help now?</h3>
            <p class="mt-1 text-sm leading-6">We are not an emergency service.</p>
            <a href="{{ route('urgent-help') }}" class="mt-2 inline-block text-sm font-semibold text-amber-800 underline">See urgent help numbers</a>
        </div>
    </aside>
</div>
