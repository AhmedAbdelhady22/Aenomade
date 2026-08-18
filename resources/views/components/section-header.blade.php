@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<header {{ $attributes->class(['max-w-3xl']) }}>
    @if ($eyebrow)
        <p class="mb-4 type-instrument text-accent">{{ $eyebrow }}</p>
    @endif

    <h2 class="font-display text-heading font-medium tracking-tight text-ink">{{ $title }}</h2>

    @if ($description)
        <p class="mt-4 text-base leading-relaxed text-ink-secondary">{{ $description }}</p>
    @endif
</header>
