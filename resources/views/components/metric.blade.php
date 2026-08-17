@props([
    'label',
    'value',
])

<div {{ $attributes->class(['border border-line bg-surface p-5']) }}>
    <p class="font-display text-xs uppercase tracking-widest text-ink-muted">{{ $label }}</p>
    <p class="mt-3 font-display text-3xl text-ink">{{ $value }}</p>
</div>
