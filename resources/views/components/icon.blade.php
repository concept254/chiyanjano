@props(['name' => 'sparkles'])
@php
    // The default size applies only when none is passed; otherwise the two classes would clash.
    $size = str_contains((string) $attributes->get('class'), 'size-') ? 'shrink-0' : 'size-5 shrink-0';
@endphp
<svg {{ $attributes->merge(['class' => $size]) }} viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">{!! \App\Support\Icons::get($name) !!}</svg>
