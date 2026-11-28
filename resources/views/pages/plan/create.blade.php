<x-layouts.public :seo="$seo">
    <x-page-hero
        eyebrow="Growth plan"
        title="Build the growth path."
        description="Four taps. Optional extras. Then a path you can actually use. Pricing stays custom."
    />

    <x-section>
        <x-container class="max-w-3xl">
            @if ($audit)
                <p class="mb-8 border border-line bg-elevated px-4 py-3 text-sm text-ink-secondary">
                    This plan can use your latest audit score of {{ (int) $audit->overall_score }}/100.
                </p>
            @endif

            <x-plan.builder
                :goals="$goals"
                :stages="$stages"
                :budgets="$budgets"
                :timelines="$timelines"
                :categories="$categories"
            />
        </x-container>
    </x-section>
</x-layouts.public>
