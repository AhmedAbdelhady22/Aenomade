@props([
    'brand',
])

<x-section id="audit" class="anchor-target border-t border-line">
    <x-container class="grid gap-12 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)] lg:items-end">
        <div data-reveal="clip">
            <x-section-header
                eyebrow="Growth audit"
                title="HOW STRONG IS YOUR DIGITAL PRESENCE?"
                description="A scored look at the current digital path — not a generic website checklist. No email required to start."
            />
        </div>
        <div class="flex flex-col gap-4 border-t border-line pt-8 lg:border-t-0 lg:pt-0" data-reveal>
            <p class="type-instrument">Diagnostic / ~60 seconds</p>
            <x-button href="{{ route('audit.create') }}">Start my audit →</x-button>
            <p class="text-sm text-ink-muted">No fake scores. The audit only reports what you tell it.</p>
        </div>
    </x-container>
</x-section>
