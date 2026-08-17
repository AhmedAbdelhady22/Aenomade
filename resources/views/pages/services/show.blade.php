<x-layouts.public
    :title="$service->meta_title ?: $service->name.' — '.$brand->name()"
    :meta-description="$service->meta_description ?: $service->short_description"
>
    <x-page-hero
        :eyebrow="$service->category?->name"
        :title="$service->name"
        :description="$service->short_description"
    />

    <x-section>
        <x-container class="flex flex-col gap-12">
            <div class="max-w-3xl" data-reveal>
                <p class="text-base leading-relaxed text-ink-secondary">{{ $service->description }}</p>
            </div>

            <div class="grid gap-6 md:grid-cols-2" data-reveal>
                <article class="border border-line bg-surface p-6">
                    <p class="type-overline text-accent">Problem</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $service->problem }}</p>
                </article>
                <article class="border border-line bg-surface p-6">
                    <p class="type-overline text-accent">Solution</p>
                    <p class="mt-4 text-sm leading-relaxed text-ink-secondary">{{ $service->solution }}</p>
                </article>
            </div>

            @if (! empty($service->deliverables))
                <div data-reveal>
                    <x-section-header title="Deliverables" description="What actually gets built, shipped, or measured." />
                    <ul class="mt-6 flex flex-wrap gap-3">
                        @foreach ($service->deliverables as $deliverable)
                            <li><x-tag>{{ $deliverable }}</x-tag></li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @if (! empty($service->process))
                <div data-reveal>
                    <x-section-header title="Process" description="How this layer fits into the wider system." />
                    <ol class="mt-6 flex flex-col gap-3">
                        @foreach ($service->process as $step)
                            <li class="border border-line bg-elevated px-4 py-3 text-sm text-ink-secondary">{{ $step }}</li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if ($service->caseStudies->isNotEmpty())
                <div class="flex flex-col gap-6" data-reveal>
                    <x-section-header title="Related work" description="Published case studies that include this service." />
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ($service->caseStudies as $caseStudy)
                            <x-case-study-card :case-study="$caseStudy" />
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
