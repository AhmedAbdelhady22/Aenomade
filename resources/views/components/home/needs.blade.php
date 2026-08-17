@props([
    'needs' => [],
    'explorer' => [],
])

<x-section
    id="needs"
    class="anchor-target border-t border-line"
    x-data="{
        needs: {{ \Illuminate\Support\Js::from($needs) }},
        categories: {{ \Illuminate\Support\Js::from($explorer) }},
        selected: null,
        get option() {
            return this.needs.find((item) => item.key === this.selected) ?? null
        },
        get recommended() {
            if (! this.option) {
                return []
            }

            if (! this.option.category) {
                return this.categories
            }

            return this.categories.filter((category) => category.slug === this.option.category)
        },
    }"
>
    <x-container class="flex flex-col gap-10">
        <x-section-header
            eyebrow="Start here"
            title="WHAT DOES YOUR BUSINESS NEED?"
            description="You should not need marketing vocabulary to find a starting point. Pick the outcome. We map it to the system."
            data-reveal
        />

        <div class="flex flex-col gap-3" data-reveal>
            @foreach ($needs as $option)
                <button
                    type="button"
                    class="flex min-h-14 items-center justify-between border px-4 py-3 text-left transition duration-micro ease-response"
                    :class="selected === '{{ $option['key'] }}' ? 'border-accent bg-elevated text-ink' : 'border-line bg-surface text-ink-secondary hover:text-ink'"
                    :aria-pressed="(selected === '{{ $option['key'] }}').toString()"
                    @click="selected = '{{ $option['key'] }}'"
                >
                    <span class="font-display text-sm uppercase tracking-widest">{{ $option['label'] }}</span>
                    <span class="hidden text-xs text-ink-muted sm:inline">{{ $option['summary'] }}</span>
                </button>
            @endforeach
        </div>

        <div class="border border-line bg-surface p-6 sm:p-8" aria-live="polite" data-reveal>
            <template x-if="! option">
                <p class="text-sm text-ink-secondary">Select a need to see the recommended layer of the system.</p>
            </template>

            <template x-if="option">
                <div class="flex flex-col gap-6">
                    <div>
                        <p class="type-overline text-accent" x-text="option.label"></p>
                        <p class="mt-3 max-w-2xl text-base leading-relaxed text-ink-secondary" x-text="option.summary"></p>
                    </div>

                    <template x-if="recommended.length === 0">
                        <p class="text-sm text-ink-secondary">Recommendations will appear when services are published.</p>
                    </template>

                    <div class="grid gap-4 md:grid-cols-2">
                        <template x-for="category in recommended" :key="category.slug">
                            <article class="border border-line bg-elevated p-5">
                                <p class="font-display text-sm uppercase tracking-widest text-ink" x-text="category.name"></p>
                                <p class="mt-2 text-sm text-ink-secondary" x-text="category.tagline"></p>
                                <ul class="mt-4 flex flex-col gap-1 text-sm text-ink-muted">
                                    <template x-for="service in (category.services || [])" :key="service.slug">
                                        <li x-text="service.name"></li>
                                    </template>
                                </ul>
                            </article>
                        </template>
                    </div>
                </div>
            </template>
        </div>
    </x-container>
</x-section>
