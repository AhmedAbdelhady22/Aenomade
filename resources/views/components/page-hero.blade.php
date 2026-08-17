@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<x-section {{ $attributes->class(['border-b border-line bg-system-grid pt-10 sm:pt-16']) }}>
    <x-container class="flex max-w-4xl flex-col gap-6" data-reveal>
        @if ($eyebrow)
            <x-badge variant="accent">{{ $eyebrow }}</x-badge>
        @endif
        <h1 class="type-display text-ink">{{ $title }}</h1>
        @if ($description)
            <p class="max-w-2xl text-lg leading-relaxed text-ink-secondary">{{ $description }}</p>
        @endif
    </x-container>
</x-section>
