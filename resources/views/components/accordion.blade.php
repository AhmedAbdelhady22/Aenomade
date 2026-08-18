@props([
    'title',
])

@php
    $headingId = 'accordion-heading-'.Str::uuid();
    $panelId = 'accordion-panel-'.Str::uuid();
@endphp

<div x-data="{ open: false }" {{ $attributes->class(['border-b border-line py-4']) }}>
    <button
        type="button"
        id="{{ $headingId }}"
        class="flex min-h-11 w-full items-center justify-between gap-4 text-left font-display text-sm uppercase tracking-widest text-ink"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-controls="{{ $panelId }}"
    >
        <span>{{ $title }}</span>
        <span x-text="open ? '−' : '+'" aria-hidden="true"></span>
    </button>
    <div
        id="{{ $panelId }}"
        role="region"
        aria-labelledby="{{ $headingId }}"
        x-show="open"
        x-cloak
        class="mt-3 text-sm leading-relaxed text-ink-secondary"
    >
        {{ $slot }}
    </div>
</div>
