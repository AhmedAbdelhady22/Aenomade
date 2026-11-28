@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<x-section {{ $attributes->class(['relative overflow-visible border-b border-line pt-16 sm:pt-24']) }}>
    <x-container class="relative flex max-w-5xl flex-col gap-8" data-reveal="clip">
        @if ($eyebrow)
            <p class="type-instrument">{{ $eyebrow }}</p>
        @endif
        <h1 class="type-display max-w-[14ch] overflow-visible italic text-ink" aria-label="{{ $title }}" data-split>{{ $title }}</h1>
        @if ($description)
            <p class="max-w-xl text-lg leading-relaxed text-ink-secondary">{{ $description }}</p>
        @endif
    </x-container>
</x-section>
