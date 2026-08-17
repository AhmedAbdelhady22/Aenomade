@props([
    'caseStudy' => null,
])

<article {{ $attributes->merge(['class' => 'border border-line bg-surface p-6']) }}>
    @if ($caseStudy)
        @if ($caseStudy->is_demo)
            <x-badge>Demo / concept</x-badge>
        @endif
        <h3 class="mt-4 font-display text-xl text-ink">{{ $caseStudy->title }}</h3>
        <p class="mt-3 text-sm text-ink-secondary">{{ $caseStudy->client_name }}</p>
    @else
        {{ $slot }}
    @endif
</article>
