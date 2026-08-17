<x-layouts.public
    :title="$brand->name().' — About'"
    meta-description="We do not build websites. We build growth systems — philosophy, approach, technology, and principles."
>
    <x-page-hero
        eyebrow="About"
        :title="$about['headline']['primary'].' '.$about['headline']['secondary']"
        :description="$about['philosophy']"
    />

    <x-section>
        <x-container class="flex flex-col gap-12">
            <div class="grid gap-6 lg:grid-cols-2" data-reveal>
                <article class="border border-line bg-surface p-6 sm:p-8">
                    <p class="type-overline text-accent">Approach</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $about['approach'] }}</p>
                </article>
                <article class="border border-line bg-surface p-6 sm:p-8">
                    <p class="type-overline text-accent">Technology</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $about['technology'] }}</p>
                </article>
            </div>

            <div class="grid gap-4 md:grid-cols-2" data-reveal>
                @foreach ($about['principles'] as $principle)
                    <article class="border border-line bg-elevated p-6">
                        <h2 class="font-display text-lg text-ink">{{ $principle['title'] }}</h2>
                        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $principle['body'] }}</p>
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
