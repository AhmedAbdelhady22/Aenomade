@props([
    'brand',
])

<x-section id="plan" class="anchor-target border-t border-line">
    <x-container class="flex flex-col gap-8" data-reveal="clip">
        <p class="type-instrument text-accent">Next / Growth path</p>
        <h2 class="type-display max-w-[16ch] text-ink">Turn the business into a growth engine.</h2>
        <p class="max-w-xl text-lg leading-relaxed text-ink-secondary">
            Start with the system: what to build, what to attract, how to convert, and how to grow. The plan builder is the working conversation — not a quiz that invents a strategy.
        </p>
        <div class="flex flex-wrap gap-4">
            <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked">{{ $brand->primaryCta() }}</x-button>
            <x-button href="#work" variant="secondary" analytics-event="cta_clicked">{{ $brand->secondaryCta() }}</x-button>
        </div>
    </x-container>
</x-section>
