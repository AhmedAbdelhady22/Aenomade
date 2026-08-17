@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
])

@php
    $classes = match ($variant) {
        'secondary' => 'border border-line bg-transparent text-ink hover:border-accent hover:text-accent',
        'ghost' => 'bg-transparent text-ink-secondary hover:text-ink',
        default => 'bg-accent text-background hover:bg-accent-hover',
    };
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-5 py-3 font-display text-sm font-semibold tracking-wide uppercase transition duration-200 '.$classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => 'inline-flex items-center justify-center gap-2 px-5 py-3 font-display text-sm font-semibold tracking-wide uppercase transition duration-200 '.$classes]) }}>
        {{ $slot }}
    </button>
@endif
