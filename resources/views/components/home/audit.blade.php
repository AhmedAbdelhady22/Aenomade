@props([
    'brand',
])

<x-section id="audit" class="anchor-target border-t border-line bg-elevated/40">
    <x-container class="grid gap-10 lg:grid-cols-[minmax(0,1.2fr)_minmax(0,0.8fr)] lg:items-center">
        <div data-reveal>
            <x-section-header
                eyebrow="Growth audit"
                title="HOW STRONG IS YOUR DIGITAL PRESENCE?"
                description="A scored look at foundation, acquisition, conversion, and measurement — not a generic website checklist. The full diagnostic ships next; start by mapping the system."
            />
        </div>
        <div class="flex flex-col gap-4" data-reveal>
            <x-button href="#plan">{{ $brand->primaryCta() }}</x-button>
            <p class="text-sm text-ink-muted">No fake scores. The audit only reports what it can measure.</p>
        </div>
    </x-container>
</x-section>
