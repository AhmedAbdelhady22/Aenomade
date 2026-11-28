@props([
    'explorer' => [],
])

@php
    $stages = [
        ['slug' => 'build', 'number' => '01', 'name' => 'BUILD', 'topics' => ['Brand', 'Website', 'Digital Infrastructure']],
        ['slug' => 'attract', 'number' => '02', 'name' => 'ATTRACT', 'topics' => ['SEO', 'Paid Media', 'Social', 'Content']],
        ['slug' => 'convert', 'number' => '03', 'name' => 'CONVERT', 'topics' => ['Landing Pages', 'Funnels', 'Lead Systems', 'CRO']],
        ['slug' => 'grow', 'number' => '04', 'name' => 'GROW', 'topics' => ['Analytics', 'Automation', 'Optimization', 'Scaling']],
    ];

    $catalog = collect($explorer)->keyBy('slug');
@endphp

<x-section
    id="system"
    class="anchor-target border-t border-line"
    x-data="{
        active: 'build',
        motionReady: false,
        init() {
            this.$nextTick(() => {
                this.motionReady = true
            })

            const items = this.$el.querySelectorAll('[data-stage]')
            if (! ('IntersectionObserver' in window) || ! items.length) {
                return
            }

            const observer = new IntersectionObserver((entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        this.active = entry.target.getAttribute('data-stage')
                        document.querySelectorAll('[data-growth-core]').forEach((core) => {
                            if (core.dataset.intendedState === 'idle') {
                                core.dataset.state = 'scroll'
                            }
                        })
                    }
                })
            }, { threshold: 0.45, rootMargin: '-12% 0px -35% 0px' })

            items.forEach((item) => observer.observe(item))
        },
    }"
>
    <x-container class="grid gap-12 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:items-start">
        <div class="lg:sticky lg:top-28" data-reveal="clip">
            <x-section-header
                eyebrow="Growth system"
                title="GROWTH ISN'T ONE THING. IT'S A SYSTEM."
                description="Build the foundation, attract attention, convert it, then compound. Each stage feeds the next."
            />
            <div
                class="explorer-stage is-sync mt-8"
                :class="{ 'is-ready': motionReady }"
            >
                <span class="sr-only" aria-live="polite" x-text="'ACTIVE LAYER / ' + active.toUpperCase()"></span>
                @foreach ($stages as $stage)
                    <p
                        class="explorer-crossfade type-instrument text-accent"
                        :class="{ 'is-active': active === '{{ $stage['slug'] }}' }"
                        aria-hidden="true"
                    >ACTIVE LAYER / {{ $stage['name'] }}</p>
                @endforeach
            </div>
        </div>

        <div class="flex flex-col">
            @foreach ($stages as $stage)
                @php
                    $category = $catalog->get($stage['slug']);
                @endphp
                <article
                    data-stage="{{ $stage['slug'] }}"
                    data-reveal="shift"
                    class="index-row system-stage grid gap-4 py-8 sm:grid-cols-[3.5rem_minmax(0,1fr)]"
                    :class="active === '{{ $stage['slug'] }}' ? 'is-active' : ''"
                >
                    <p class="type-instrument text-accent">{{ $stage['number'] }}</p>
                    <div>
                        <p class="type-overline system-stage-kicker">{{ $stage['name'] }}</p>
                        <h3 class="system-stage-title mt-3 font-display text-3xl tracking-tight">{{ $stage['name'] }}</h3>
                        <p class="mt-3 max-w-xl text-sm leading-relaxed text-ink-secondary">
                            {{ $category['tagline'] ?? $category['description'] ?? 'A defined layer of the growth system — not a disconnected service.' }}
                        </p>
                        <ul class="mt-5 flex flex-wrap gap-x-4 gap-y-2">
                            @foreach ($stage['topics'] as $topic)
                                <li>
                                    <x-tag>{{ $topic }}</x-tag>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </article>
            @endforeach
        </div>
    </x-container>
</x-section>
