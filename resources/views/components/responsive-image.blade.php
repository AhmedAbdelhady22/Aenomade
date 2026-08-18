@props([
    'src',
    'alt' => '',
    'width' => null,
    'height' => null,
    'priority' => false,
])

@php
    $loading = $priority ? 'eager' : 'lazy';
    $fetchPriority = $priority ? 'high' : 'auto';
@endphp

<img
    src="{{ $src }}"
    alt="{{ $alt }}"
    @if ($width) width="{{ $width }}" @endif
    @if ($height) height="{{ $height }}" @endif
    loading="{{ $loading }}"
    fetchpriority="{{ $fetchPriority }}"
    decoding="async"
    {{ $attributes->class(['max-w-full']) }}
>
