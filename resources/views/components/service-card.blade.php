@props([
    'service' => null,
    'href' => null,
])

@php
    $url = $href ?? ($service ? route('services.show', $service) : null);
@endphp

<article {{ $attributes->merge(['class' => 'border border-line bg-surface p-6 transition duration-micro ease-response hover:border-ink/20']) }} data-cursor-state="view">
    @if ($service)
        <p class="type-overline text-ink-muted">{{ $service->category?->name }}</p>
        <h3 class="mt-3 font-display text-xl text-ink">
            @if ($url)
                <a href="{{ $url }}" class="hover:text-accent">{{ $service->name }}</a>
            @else
                {{ $service->name }}
            @endif
        </h3>
        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $service->short_description }}</p>
    @else
        {{ $slot }}
    @endif
</article>
