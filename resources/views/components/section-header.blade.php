@props([
    'eyebrow' => null,
    'title',
    'description' => null,
])

<header {{ $attributes->class(['max-w-3xl']) }}>
    @if ($eyebrow)
        <p class="mb-5 type-instrument">{{ $eyebrow }}</p>
    @endif

    <h2 class="font-display text-heading font-medium italic tracking-tight text-ink">{{ $title }}</h2>

    @if ($description)
        <p class="mt-5 text-base leading-relaxed text-ink-secondary">{{ $description }}</p>
    @endif
</header>
