@props([
    'href' => null,
])

@php
    $brandName = app(\App\Support\Brand::class)->name();
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['font-display text-sm font-semibold tracking-[0.2em] text-ink uppercase']) }}>
        {{ $brandName }}
    </a>
@else
    <span {{ $attributes->class(['font-display text-sm font-semibold tracking-[0.2em] text-ink uppercase']) }}>
        {{ $brandName }}
    </span>
@endif
