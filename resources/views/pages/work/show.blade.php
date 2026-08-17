<x-layouts.public
    :title="$caseStudy->meta_title ?: $caseStudy->title.' — '.$brand->name()"
    :meta-description="$caseStudy->meta_description ?: Str::limit(strip_tags($caseStudy->challenge), 160)"
>
    <x-page-hero
        eyebrow="Case study"
        :title="$caseStudy->title"
        :description="$caseStudy->client_name.($caseStudy->industry ? ' · '.$caseStudy->industry->name : '')"
    />

    <x-section>
        <x-container class="flex flex-col gap-12">
            @if ($caseStudy->is_demo)
                <x-badge variant="demo" data-reveal>Demo / concept — not a live client engagement</x-badge>
            @endif

            <div class="grid gap-10 lg:grid-cols-2" data-reveal>
                @foreach ([
                    ['Challenge', $caseStudy->challenge],
                    ['Diagnosis', $caseStudy->diagnosis],
                    ['Strategy', $caseStudy->strategy],
                    ['Execution', $caseStudy->execution],
                ] as [$label, $body])
                    <article class="border border-line bg-surface p-6">
                        <p class="type-overline text-accent">{{ $label }}</p>
                        <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $body }}</p>
                    </article>
                @endforeach
            </div>

            <article class="border border-line bg-elevated p-6 sm:p-8" data-reveal>
                <p class="type-overline text-ink-muted">Results</p>
                <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $caseStudy->results }}</p>
            </article>

            <article class="border border-line bg-surface p-6 sm:p-8" data-reveal>
                <p class="type-overline text-accent">Lessons</p>
                <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $caseStudy->lessons }}</p>
            </article>

            @if ($caseStudy->services->isNotEmpty())
                <div class="flex flex-col gap-6" data-reveal>
                    <x-section-header
                        title="Services in this system"
                        description="The layers of the growth system this work connects to."
                    />
                    <div class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
                        @foreach ($caseStudy->services as $service)
                            <x-service-card :service="$service" />
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap gap-4" data-reveal>
                <x-button href="{{ route('work.index') }}" variant="secondary">Back to work</x-button>
                <x-button href="{{ route('contact.create') }}">{{ $brand->primaryCta() }}</x-button>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
