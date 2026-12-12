@props(['src' => null, 'alt' => '', 'eager' => false])
<div {{ $attributes->merge(['class' => 'smart-img']) }}>
    <span class="spinner"></span>
    <img src="{{ asset($src ?: 'images/fallback.svg') }}" data-fallback="{{ asset('images/fallback.svg') }}" alt="{{ $alt }}" loading="{{ $eager ? 'eager' : 'lazy' }}">
</div>
