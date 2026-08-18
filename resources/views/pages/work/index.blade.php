<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Work"
        title="Systems in practice."
        description="Selected case studies and concept work. Demo pieces are labeled. We do not invent client results."
    />

    <x-section>
        <x-container class="flex flex-col">
            @if ($caseStudies->isEmpty())
                <p class="text-sm text-ink-secondary" data-reveal>Published case studies will appear here.</p>
            @else
                <div class="flex flex-col" data-reveal="shift">
                    @foreach ($caseStudies as $caseStudy)
                        <x-case-study-card :case-study="$caseStudy" :index="$loop->iteration" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </x-section>
</x-layouts.public>
