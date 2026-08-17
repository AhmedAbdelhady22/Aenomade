@props([
    'service' => null,
])

<article {{ $attributes->merge(['class' => 'border border-line bg-surface p-6']) }}>
    @if ($service)
        <p class="font-display text-xs uppercase tracking-widest text-ink-muted">{{ $service->category?->name }}</p>
        <h3 class="mt-3 font-display text-xl text-ink">{{ $service->name }}</h3>
        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $service->short_description }}</p>
    @else
        {{ $slot }}
    @endif
</article>
