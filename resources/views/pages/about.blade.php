<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="About"
        :title="$about['headline']['primary'].' '.$about['headline']['secondary']"
        :description="$about['philosophy']"
    />

    <x-section>
        <x-container class="flex flex-col gap-16">
            <div class="grid gap-10 lg:grid-cols-2" data-reveal="shift">
                <article class="index-row border-b-0">
                    <p class="type-instrument text-accent">Approach</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $about['approach'] }}</p>
                </article>
                <article class="index-row border-b-0">
                    <p class="type-instrument text-accent">Technology</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $about['technology'] }}</p>
                </article>
            </div>

            <div class="flex flex-col" data-reveal="shift">
                @foreach ($about['principles'] as $principle)
                    <article class="index-row grid gap-3 sm:grid-cols-[3.5rem_minmax(0,1fr)] sm:items-baseline">
                        <p class="type-instrument text-accent">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</p>
                        <div>
                            <h2 class="font-display text-lg text-ink">{{ $principle['title'] }}</h2>
                            <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $principle['body'] }}</p>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-4" data-reveal>
                <x-button href="{{ route('contact.create') }}">{{ $brand->primaryCta() }}</x-button>
                <x-button href="{{ route('work.index') }}" variant="secondary">{{ $brand->secondaryCta() }}</x-button>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
