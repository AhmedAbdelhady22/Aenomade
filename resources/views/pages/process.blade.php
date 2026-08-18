<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Process"
        title="Discover, then grow the system that works."
        description="Six stages. The point is a path that can be improved — not a one-off campaign."
    />

    <x-section>
        <x-container>
            <ol class="flex flex-col" data-reveal="shift">
                @foreach ($stages as $stage)
                    <li class="index-row grid gap-3 sm:grid-cols-[3.5rem_minmax(0,1fr)] sm:items-baseline">
                        <p class="type-overline text-accent">{{ $stage['number'] }}</p>
                        <div>
                            <h2 class="font-display text-xl text-ink">{{ $stage['name'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $stage['body'] }}</p>
                        </div>
                    </li>
                @endforeach
            </ol>

            <div class="mt-12 flex flex-wrap gap-4" data-reveal>
                <x-button href="{{ route('contact.create') }}">{{ $brand->primaryCta() }}</x-button>
                <x-button href="{{ route('services.index') }}" variant="secondary">Explore services</x-button>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
