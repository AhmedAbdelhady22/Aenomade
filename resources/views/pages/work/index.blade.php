<x-layouts.public
    :title="$brand->name().' — Work'"
    meta-description="Published case studies and concept systems. Demo work is clearly labeled — we do not invent client results."
>
    <x-page-hero
        eyebrow="Work"
        title="Systems in practice."
        description="Selected case studies and concept work. Demo pieces are labeled. We do not invent client results."
    />

    <x-section>
        <x-container class="flex flex-col gap-10">
            @if ($caseStudies->isEmpty())
                <p class="text-sm text-ink-secondary" data-reveal>Published case studies will appear here.</p>
            @else
                <div class="grid gap-6 md:grid-cols-2" data-reveal>
                    @foreach ($caseStudies as $caseStudy)
                        <x-case-study-card :case-study="$caseStudy" />
                    @endforeach
                </div>
            @endif
        </x-container>
    </x-section>
</x-layouts.public>
