<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Insights"
        title="Thinking in systems."
        description="Editorial notes on build, attract, convert, and grow — not trend-chasing listicles."
    />

    <x-section>
        <x-container class="flex flex-col">
            @if ($posts->isEmpty())
                <p class="text-sm text-ink-secondary" data-reveal>Published insights will appear here.</p>
            @else
                <div class="flex flex-col" data-reveal="shift">
                    @foreach ($posts as $post)
                        <x-blog-post-card :post="$post" :index="$loop->iteration" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </x-section>
</x-layouts.public>
