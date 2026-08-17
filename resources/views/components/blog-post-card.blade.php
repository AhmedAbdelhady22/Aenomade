@props([
    'post' => null,
])

<article {{ $attributes->merge(['class' => 'border border-line bg-surface p-6 transition duration-micro ease-response hover:border-ink/20']) }} data-cursor-state="view">
    @if ($post)
        <p class="type-overline text-ink-muted">
            {{ $post->published_at?->format('M j, Y') }}
        </p>
        <h3 class="mt-4 font-display text-xl text-ink">
            <a href="{{ route('insights.show', $post) }}" class="hover:text-accent">
                {{ $post->title }}
            </a>
        </h3>
        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $post->excerpt }}</p>
    @else
        {{ $slot }}
    @endif
</article>
