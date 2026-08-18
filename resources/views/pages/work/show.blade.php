<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Case study"
        :title="$caseStudy->title"
        :description="$caseStudy->client_name.($caseStudy->industry ? ' · '.$caseStudy->industry->name : '')"
    />

    <x-section>
        <x-container class="flex flex-col gap-16">
            @if ($caseStudy->is_demo)
                <x-badge variant="demo" data-reveal>Demo / concept — not a live client engagement</x-badge>
            @endif

            <div class="flex flex-col" data-reveal="shift">
                @foreach ([
                    ['01', 'Challenge', $caseStudy->challenge],
                    ['02', 'Diagnosis', $caseStudy->diagnosis],
                    ['03', 'Strategy', $caseStudy->strategy],
                    ['04', 'Execution', $caseStudy->execution],
                    ['05', 'Results', $caseStudy->results],
                    ['06', 'Lessons', $caseStudy->lessons],
                ] as [$number, $label, $body])
                    <article class="index-row grid gap-4 py-8 lg:grid-cols-[3.5rem_minmax(0,12rem)_minmax(0,1fr)] lg:items-baseline">
                        <p class="type-instrument text-accent">{{ $number }}</p>
                        <h2 class="font-display text-lg text-ink">{{ $label }}</h2>
                        <p class="text-sm leading-relaxed text-ink-secondary">{{ $body }}</p>
                    </article>
                @endforeach
            </div>

            @if ($caseStudy->services->isNotEmpty())
                <div class="flex flex-col" data-reveal="shift">
                    <x-section-header
                        title="Services in this system"
                        description="The layers of the growth system this work connects to."
                    />
                    <div class="mt-6 flex flex-col">
                        @foreach ($caseStudy->services as $service)
                            <x-service-card :service="$service" :index="$loop->iteration" />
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
