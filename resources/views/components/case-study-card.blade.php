@props([
    'caseStudy' => null,
    'href' => null,
    'index' => null,
])

@php
    $url = $href ?? ($caseStudy ? route('work.show', $caseStudy) : null);
    $number = $index ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
@endphp

<article {{ $attributes->merge(['class' => 'index-row grid gap-4 py-8 sm:grid-cols-[3.5rem_minmax(0,1fr)_auto] sm:items-baseline']) }} data-cursor-state="view">
    @if ($caseStudy)
        <p class="type-instrument text-accent">{{ $number ?? '—' }}</p>
        <div class="min-w-0">
            @if ($caseStudy->is_demo)
                <x-badge variant="demo">Demo / concept</x-badge>
            @endif
            <h3 class="mt-2 font-display text-2xl tracking-tight text-ink sm:text-3xl">
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-accent">{{ $caseStudy->title }}</a>
                @else
                    {{ $caseStudy->title }}
                @endif
            </h3>
            <p class="mt-3 text-sm text-ink-secondary">{{ $caseStudy->client_name }}</p>
        </div>
        <p class="type-instrument">{{ $caseStudy->industry?->name }}</p>
    @else
        {{ $slot }}
    @endif
</article>
