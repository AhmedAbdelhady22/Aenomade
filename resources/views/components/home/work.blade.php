@props([
    'caseStudies' => [],
])

<x-section id="work" class="anchor-target border-t border-line">
    <x-container class="flex flex-col gap-12">
        <x-section-header
            eyebrow="Work"
            title="Selected systems, not invented results."
            description="Featured work is published case studies only. Demo and concept pieces are labeled as such."
            data-reveal="clip"
        />

        @if (collect($caseStudies)->isEmpty())
            <p class="text-sm text-ink-secondary" data-reveal>Published case studies will appear here.</p>
        @else
            <div class="flex flex-col" data-reveal="shift">
                @foreach (collect($caseStudies) as $caseStudy)
                    <x-case-study-card :case-study="$caseStudy" :index="$loop->iteration" />
                @endforeach
            </div>
            <div data-reveal>
                <x-button href="{{ route('work.index') }}" variant="secondary">View all work</x-button>
            </div>
        @endif
    </x-container>
</x-section>
