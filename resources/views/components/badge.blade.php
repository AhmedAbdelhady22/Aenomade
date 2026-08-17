@props([
    'variant' => 'muted',
])

@php
    $classes = match ($variant) {
        'accent' => 'border-accent/40 text-accent',
        'demo' => 'border-line text-ink-muted',
        default => 'border-line text-ink-secondary',
    };
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center border px-2.5 py-1 font-display text-xs uppercase tracking-widest '.$classes]) }}>
    {{ $slot }}
</span>
