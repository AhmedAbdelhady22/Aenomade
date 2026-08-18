@props([
    'href' => null,
])

@php
    $brandName = $brand->name();
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->class(['font-display text-xl italic tracking-tight text-ink']) }}>
        {{ $brandName }}
    </a>
@else
    <span {{ $attributes->class(['font-display text-xl italic tracking-tight text-ink']) }}>
        {{ $brandName }}
    </span>
@endif
