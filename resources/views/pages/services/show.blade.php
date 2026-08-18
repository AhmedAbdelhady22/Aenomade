<x-layouts.public :seo="$seo">
    <x-page-hero
        :eyebrow="$service->category?->name"
        :title="$service->name"
        :description="$service->short_description"
    />

    <x-section>
        <x-container class="flex flex-col gap-16">
            <div class="max-w-3xl" data-reveal="clip">
                <p class="text-base leading-relaxed text-ink-secondary">{{ $service->description }}</p>
            </div>

            <div class="flex flex-col" data-reveal="shift">
                <article class="index-row">
                    <p class="type-instrument text-accent">Problem</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $service->problem }}</p>
                </article>
                <article class="index-row">
                    <p class="type-instrument text-accent">Solution</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $service->solution }}</p>
                </article>
            </div>

            @if (! empty($service->deliverables))
                <div data-reveal="shift">
                    <x-section-header title="Deliverables" description="What actually gets built, shipped, or measured." />
                    <ul class="mt-6 flex flex-col">
                        @foreach ($service->deliverables as $deliverable)
                            <li class="index-row text-sm text-ink-secondary">{{ $deliverable }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (! empty($service->process))
                <div data-reveal="shift">
                    <x-section-header title="Process" description="How this layer fits into the wider system." />
                    <ol class="mt-6 flex flex-col">
                        @foreach ($service->process as $step)
                            <li class="index-row grid gap-3 sm:grid-cols-[3.5rem_minmax(0,1fr)] sm:items-baseline">
                                <span class="type-instrument text-accent">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="text-sm text-ink-secondary">{{ $step }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if ($service->caseStudies->isNotEmpty())
                <div class="flex flex-col" data-reveal="shift">
                    <x-section-header title="Related work" description="Published case studies that include this service." />
                    <div class="mt-6 flex flex-col">
                        @foreach ($service->caseStudies as $caseStudy)
                            <x-case-study-card :case-study="$caseStudy" :index="$loop->iteration" />
                        @endforeach
                    </div>
                </div>
            @endif

            <div class="flex flex-wrap gap-4" data-reveal>
                <x-button href="{{ route('services.index') }}" variant="secondary">All services</x-button>
                <x-button href="{{ route('contact.create') }}">{{ $brand->primaryCta() }}</x-button>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
