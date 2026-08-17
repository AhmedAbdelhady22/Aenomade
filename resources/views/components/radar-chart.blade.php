@props([
    'scores' => [],
])

@php
    $labels = ['Foundation', 'Discoverability', 'Brand & Trust', 'Acquisition', 'Conversion', 'Retention'];
@endphp

<figure {{ $attributes->class(['border border-line bg-surface p-6']) }} aria-label="Growth score radar">
    <svg viewBox="0 0 200 200" class="mx-auto h-56 w-56 text-accent" role="img">
        <title>Radar chart placeholder</title>
        <circle cx="100" cy="100" r="80" fill="none" stroke="currentColor" stroke-opacity="0.15" />
        <circle cx="100" cy="100" r="50" fill="none" stroke="currentColor" stroke-opacity="0.15" />
        <circle cx="100" cy="100" r="20" fill="none" stroke="currentColor" stroke-opacity="0.15" />
        <polygon points="100,30 155,65 155,135 100,170 45,135 45,65" fill="currentColor" fill-opacity="0.12" stroke="currentColor" />
    </svg>
    <figcaption class="mt-4 text-center text-xs uppercase tracking-widest text-ink-muted">
        Radar visualization ships in Phase 6. {{ implode(' · ', $labels) }}
    </figcaption>
</figure>
