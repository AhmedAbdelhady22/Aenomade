@props([
    'brand',
])

<x-section class="relative overflow-hidden bg-system-grid pt-10 sm:pt-16">
    <x-container class="flex flex-col gap-12 lg:gap-16">
        <div class="flex min-w-0 flex-col gap-8" data-reveal>
            <x-badge variant="accent">Growth systems</x-badge>
            <h1 class="type-display text-ink">
                <span class="block">TURN YOUR BUSINESS</span>
                <span class="block">INTO A GROWTH ENGINE.</span>
            </h1>
        </div>

        <div class="grid min-w-0 items-center gap-10 lg:grid-cols-2">
            <div class="flex min-w-0 flex-col gap-8" data-reveal>
                <p class="max-w-xl text-lg leading-relaxed text-ink-secondary">
                    Websites, marketing, and digital systems designed to turn attention into customers.
                </p>
                <div class="flex flex-wrap gap-4">
                    <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked">{{ $brand->primaryCta() }}</x-button>
                    <x-button href="#work" variant="secondary" analytics-event="cta_clicked">{{ $brand->secondaryCta() }} ↓</x-button>
                </div>
            </div>

            <x-growth-core size="hero" class="min-h-[22rem] min-w-0" />
        </div>
    </x-container>
</x-section>
