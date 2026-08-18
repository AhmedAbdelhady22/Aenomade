@props([
    'service' => null,
    'href' => null,
    'index' => null,
])

@php
    $url = $href ?? ($service ? route('services.show', $service) : null);
    $number = $index ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
@endphp

<article {{ $attributes->merge(['class' => 'index-row grid gap-3 py-6 sm:grid-cols-[3.5rem_minmax(0,1fr)] sm:items-baseline']) }} data-cursor-state="view">
    @if ($service)
        <p class="type-instrument text-accent">{{ $number ?? $service->category?->name }}</p>
        <div>
            <h3 class="font-display text-xl tracking-tight text-ink">
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-accent">{{ $service->name }}</a>
                @else
                    {{ $service->name }}
                @endif
            </h3>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-ink-secondary">{{ $service->short_description }}</p>
        </div>
    @else
        {{ $slot }}
    @endif
</article>
