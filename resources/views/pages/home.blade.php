<x-layouts.public :title="app(\App\Support\Brand::class)->name().' — Foundation'">
    <x-section>
        <x-container class="grid gap-12 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div data-reveal>
                <x-badge variant="accent">Phase 1 foundation</x-badge>
                <h1 class="mt-6 font-display text-display font-medium leading-[0.95] tracking-tight text-ink">
                    {{ config('brand.philosophy') }}
                </h1>
                <p class="mt-6 max-w-xl text-lg leading-relaxed text-ink-secondary">
                    {{ app(\App\Support\Brand::class)->tagline() }}
                </p>
                <div class="mt-10 flex flex-wrap gap-4">
                    <x-button href="#">{{ app(\App\Support\Brand::class)->primaryCta() }}</x-button>
                    <x-button href="#work-placeholder" variant="secondary">{{ app(\App\Support\Brand::class)->secondaryCta() }}</x-button>
                </div>
            </div>
            <x-growth-core />
        </x-container>
    </x-section>
</x-layouts.public>
