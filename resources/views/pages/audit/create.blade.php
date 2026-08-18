<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Growth audit"
        title="HOW STRONG IS YOUR DIGITAL PRESENCE?"
        description="Find your biggest growth opportunities in about 60 seconds."
    />

    <x-section>
        <x-container class="grid gap-12 lg:grid-cols-[minmax(0,1.05fr)_minmax(0,0.95fr)] lg:items-center">
            <div class="flex flex-col gap-8" data-reveal="shift">
                <p class="type-instrument text-accent">Diagnostic system / no email to start</p>
                <p class="max-w-xl text-base leading-relaxed text-ink-secondary">
                    Six dimensions. Deterministic scoring. No invented results. You do not need to give us an email to start.
                </p>
                <dl class="grid gap-4 sm:grid-cols-2">
                    @foreach (['Foundation', 'Acquisition', 'Conversion', 'Offer', 'Retention', 'Measurement'] as $index => $dimension)
                        <div class="index-row border-b-0 py-3">
                            <dt class="type-instrument text-accent">{{ str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) }}</dt>
                            <dd class="mt-1 text-sm text-ink-secondary">{{ $dimension }}</dd>
                        </div>
                    @endforeach
                </dl>
                <form method="POST" action="{{ route('audit.store') }}">
                    @csrf
                    <x-button type="submit">Start my audit →</x-button>
                </form>
            </div>
            <x-growth-core size="hero" state="audit" class="min-h-[18rem]" />
        </x-container>
    </x-section>
</x-layouts.public>
