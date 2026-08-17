@props([
    'title',
])

<div x-data="{ open: false }" {{ $attributes->class(['border-b border-line py-4']) }}>
    <button
        type="button"
        class="flex min-h-11 w-full items-center justify-between gap-4 text-left font-display text-sm uppercase tracking-widest text-ink"
        @click="open = !open"
        :aria-expanded="open.toString()"
    >
        <span>{{ $title }}</span>
        <span x-text="open ? '−' : '+'" aria-hidden="true"></span>
    </button>
    <div x-show="open" x-cloak class="mt-3 text-sm leading-relaxed text-ink-secondary">
        {{ $slot }}
    </div>
</div>
