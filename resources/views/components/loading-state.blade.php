@props([
    'label' => 'Loading',
])

<div {{ $attributes->class(['flex items-center gap-3 text-ink-secondary']) }} role="status" aria-live="polite">
    <span class="h-2 w-2 bg-accent"></span>
    <span class="font-display text-xs uppercase tracking-widest">{{ $label }}</span>
</div>
