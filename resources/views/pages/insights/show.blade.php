<x-layouts.public
    :title="$post->meta_title ?: $post->title.' — '.$brand->name()"
    :meta-description="$post->meta_description ?: $post->excerpt"
>
    <x-page-hero
        eyebrow="Insight"
        :title="$post->title"
        :description="$post->published_at?->format('F j, Y')"
    />

    <x-section>
        <x-container class="max-w-3xl">
            <div class="prose prose-invert max-w-none text-base leading-relaxed text-ink-secondary" data-reveal>
                @foreach (preg_split('/\R{2,}/', trim($post->body)) as $paragraph)
                    @if ($paragraph !== '')
                        <p class="mb-6">{{ $paragraph }}</p>
                    @endif
                @endforeach
            </div>

            <div class="mt-12 flex flex-wrap gap-4" data-reveal>
                <x-button href="{{ route('insights.index') }}" variant="secondary">All insights</x-button>
                <x-button href="{{ route('contact.create') }}">{{ $brand->primaryCta() }}</x-button>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
