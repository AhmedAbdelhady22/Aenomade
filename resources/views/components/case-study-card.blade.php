@props([
    'caseStudy' => null,
    'href' => null,
])

@php
    $url = $href ?? ($caseStudy ? route('work.show', $caseStudy) : null);
@endphp

<article {{ $attributes->merge(['class' => 'border border-line bg-surface p-6 transition duration-micro ease-response hover:border-ink/20']) }} data-cursor-state="view">
    @if ($caseStudy)
        @if ($caseStudy->is_demo)
            <x-badge variant="demo">Demo / concept</x-badge>
        @endif
        <h3 class="mt-4 font-display text-xl text-ink">
            @if ($url)
                <a href="{{ $url }}" class="hover:text-accent">{{ $caseStudy->title }}</a>
            @else
                {{ $caseStudy->title }}
            @endif
        </h3>
        <p class="mt-3 text-sm text-ink-secondary">{{ $caseStudy->client_name }}</p>
        @if ($caseStudy->industry)
            <p class="mt-2 text-xs uppercase tracking-widest text-ink-muted">{{ $caseStudy->industry->name }}</p>
        @endif
    @else
        {{ $slot }}
    @endif
</article>
