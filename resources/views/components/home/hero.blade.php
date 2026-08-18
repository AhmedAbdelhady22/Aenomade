@props([
    'brand',
])

<section class="relative min-h-[86vh] overflow-hidden border-b border-line lg:min-h-[92vh]">
    <div class="pointer-events-none absolute inset-0 bg-system-grid opacity-40" aria-hidden="true"></div>
    <x-growth-core size="hero" variant="field" :caption="false" class="pointer-events-auto" />

    <x-container class="relative z-10 flex min-h-[86vh] flex-col justify-between gap-16 py-16 sm:py-20 lg:min-h-[92vh]">
        <div class="flex min-w-0 flex-col gap-8" data-reveal="clip">
            <p class="type-instrument text-accent">00 / Operating system</p>
            <h1 class="type-display max-w-[18ch] text-ink">
                <span class="block">TURN YOUR BUSINESS</span>
                <span class="block">INTO A GROWTH ENGINE.</span>
            </h1>
        </div>

        <div class="grid min-w-0 items-end gap-10 lg:grid-cols-[minmax(0,1.15fr)_minmax(0,0.85fr)]">
            <div class="flex min-w-0 flex-col gap-8" data-reveal="shift">
                <p class="max-w-xl text-lg leading-relaxed text-ink-secondary">
                    Websites, marketing, and digital systems designed to turn attention into customers.
                </p>
                <div class="flex flex-wrap gap-4">
                    <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked">{{ $brand->primaryCta() }}</x-button>
                    <x-button href="#work" variant="secondary" analytics-event="cta_clicked">{{ $brand->secondaryCta() }} ↓</x-button>
                </div>
            </div>

            <p class="type-instrument max-w-sm lg:justify-self-end" data-reveal>
                Build → Attract → Convert → Grow. The loop is the product: a closed system, not a stack of disconnected tactics.
            </p>
        </div>
    </x-container>
</section>
