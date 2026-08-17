@props([
    'variant' => 'muted',
])

@php
    $classes = $variant === 'accent'
        ? 'border-accent/40 text-accent'
        : 'border-line text-ink-secondary';
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center border px-2.5 py-1 font-display text-xs uppercase tracking-widest '.$classes]) }}>
    {{ $slot }}
</span>
