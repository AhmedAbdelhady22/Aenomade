@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<x-section {{ $attributes->class(['relative overflow-hidden border-b border-line pt-10 sm:pt-16']) }}>
    <div class="pointer-events-none absolute inset-0 bg-system-grid opacity-30" aria-hidden="true"></div>
    <x-container class="relative flex max-w-5xl flex-col gap-6" data-reveal="clip">
        @if ($eyebrow)
            <p class="type-instrument text-accent">{{ $eyebrow }}</p>
        @endif
        <h1 class="type-display max-w-[16ch] text-ink">{{ $title }}</h1>
        @if ($description)
            <p class="max-w-2xl text-lg leading-relaxed text-ink-secondary">{{ $description }}</p>
        @endif
    </x-container>
</x-section>
