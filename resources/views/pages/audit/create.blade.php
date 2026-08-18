<x-layouts.public
    :title="$brand->name().' — Growth Audit'"
    meta-description="Find the biggest leaks in your digital path. About a minute. No email required to start."
>
    <x-page-hero
        eyebrow="Growth audit"
        title="HOW STRONG IS YOUR DIGITAL PRESENCE?"
        description="Find your biggest growth opportunities in about 60 seconds."
    />

    <x-section>
        <x-container class="grid gap-12 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:items-center">
            <div class="flex flex-col gap-6" data-reveal>
                <p class="max-w-xl text-base leading-relaxed text-ink-secondary">
                    Six dimensions. Deterministic scoring. No invented results. You do not need to give us an email to start.
                </p>
                <form method="POST" action="{{ route('audit.store') }}">
                    @csrf
                    <x-button type="submit">Start my audit →</x-button>
                </form>
            </div>
            <x-growth-core size="hero" class="min-h-[18rem]" />
        </x-container>
    </x-section>
</x-layouts.public>
