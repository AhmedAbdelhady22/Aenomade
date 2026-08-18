@props([
    'post' => null,
    'index' => null,
])

@php
    $number = $index ? str_pad((string) $index, 2, '0', STR_PAD_LEFT) : null;
@endphp

<article {{ $attributes->merge(['class' => 'index-row grid gap-3 py-8 sm:grid-cols-[3.5rem_minmax(0,1fr)] sm:items-baseline']) }} data-cursor-state="view">
    @if ($post)
        <p class="type-instrument text-accent">{{ $number ?? $post->published_at?->format('y.m') }}</p>
        <div>
            <p class="type-instrument">{{ $post->published_at?->format('M j, Y') }}</p>
            <h3 class="mt-3 font-display text-2xl tracking-tight text-ink">
                <a href="{{ route('insights.show', $post) }}" class="hover:text-accent">
                    {{ $post->title }}
                </a>
            </h3>
            <p class="mt-3 max-w-2xl text-sm leading-relaxed text-ink-secondary">{{ $post->excerpt }}</p>
        </div>
    @else
        {{ $slot }}
    @endif
</article>
