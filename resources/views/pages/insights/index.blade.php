<x-layouts.public
    :title="$brand->name().' — Insights'"
    meta-description="Practical writing on growth systems, digital infrastructure, and measurable marketing."
>
    <x-page-hero
        eyebrow="Insights"
        title="Thinking in systems."
        description="Editorial notes on build, attract, convert, and grow — not trend-chasing listicles."
    />

    <x-section>
        <x-container class="flex flex-col gap-10">
            @if ($posts->isEmpty())
                <p class="text-sm text-ink-secondary" data-reveal>Published insights will appear here.</p>
            @else
                <div class="grid gap-6 md:grid-cols-2" data-reveal>
                    @foreach ($posts as $post)
                        <x-blog-post-card :post="$post" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </x-section>
</x-layouts.public>
