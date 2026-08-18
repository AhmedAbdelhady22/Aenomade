@props([
    'caseStudy' => null,
    'href' => null,
    'index' => null,
])

@php
    $url = $href ?? ($caseStudy ? route('work.show', $caseStudy) : null);
    $number = $index ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
@endphp

<article {{ $attributes->merge(['class' => 'index-row grid gap-6 py-10 sm:grid-cols-[4rem_minmax(0,1fr)] sm:items-baseline']) }} data-cursor-state="view">
    @if ($caseStudy)
        <p class="type-instrument">{{ $number ?? '—' }}</p>
        <div class="min-w-0">
            @if ($caseStudy->is_demo)
                <x-badge variant="demo">Demo / concept</x-badge>
            @endif
            <h3 class="mt-3 font-display text-4xl italic tracking-tight text-ink sm:text-5xl lg:text-6xl">
                @if ($url)
                    <a href="{{ $url }}" class="hover:text-accent">{{ $caseStudy->title }}</a>
                @else
                    {{ $caseStudy->title }}
                @endif
            </h3>
            <p class="mt-4 text-sm text-ink-secondary">{{ $caseStudy->client_name }}@if ($caseStudy->industry) · {{ $caseStudy->industry->name }}@endif</p>
        </div>
    @else
        {{ $slot }}
    @endif
</article>
