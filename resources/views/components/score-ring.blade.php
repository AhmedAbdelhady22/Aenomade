@props([
    'score' => 0,
    'label' => null,
])

<div {{ $attributes->class(['inline-flex flex-col items-center gap-2']) }}>
    <p class="font-display text-4xl text-ink">{{ (int) $score }}<span class="text-ink-muted">/100</span></p>
    @if ($label)
        <p class="font-display text-xs uppercase tracking-widest text-accent">{{ $label }}</p>
    @endif
</div>
