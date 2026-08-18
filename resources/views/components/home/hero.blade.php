@props([
    'brand',
])

<section class="relative min-h-[92vh] overflow-hidden lg:min-h-screen">
    <x-growth-core size="hero" variant="field" :caption="false" class="pointer-events-none" />

    <x-container class="relative z-10 flex min-h-[92vh] flex-col justify-between gap-20 py-20 lg:min-h-screen lg:py-24">
        <div class="flex max-w-6xl flex-col gap-8">
            <p class="type-instrument" data-reveal="shift">01 — Studio</p>
            <h1 class="type-display text-ink" aria-label="Turn your business into a growth engine.">
                <span class="block font-sans text-[0.22em] font-medium uppercase tracking-[0.22em] text-ink-secondary" data-split>TURN YOUR BUSINESS</span>
                <span class="mt-5 block italic" data-split>INTO A GROWTH ENGINE.</span>
            </h1>
        </div>

        <div class="grid items-end gap-10 lg:grid-cols-[minmax(0,1.1fr)_minmax(0,0.9fr)]">
            <div class="flex max-w-xl flex-col gap-8" data-reveal="shift">
                <p class="text-lg leading-relaxed text-ink-secondary">
                    Websites, marketing, and digital systems designed to turn attention into customers.
                </p>
                <div class="flex flex-wrap items-center gap-8">
                    <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked">{{ $brand->primaryCta() }}</x-button>
                    <x-button href="#work" variant="ghost" analytics-event="cta_clicked">{{ $brand->secondaryCta() }}</x-button>
                </div>
            </div>
            <p class="max-w-sm text-sm leading-relaxed text-ink-muted lg:justify-self-end" data-reveal>
                Build → Attract → Convert → Grow. A closed system. Noise becomes a lock.
            </p>
        </div>
    </x-container>
</section>
