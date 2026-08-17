<x-layouts.public
    :title="$brand->name().' — Process'"
    meta-description="Discover, strategize, build, launch, optimize, and grow — a repeatable path for digital growth systems."
>
    <x-page-hero
        eyebrow="Process"
        title="Discover, then grow the system that works."
        description="Six stages. The point is a path that can be improved — not a one-off campaign."
    />

    <x-section>
        <x-container>
            <ol class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                @foreach ($stages as $stage)
                    <li class="border border-line bg-surface p-6" data-reveal>
                        <p class="type-overline text-accent">{{ $stage['number'] }}</p>
                        <h2 class="mt-4 font-display text-xl text-ink">{{ $stage['name'] }}</h2>
                        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $stage['body'] }}</p>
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
