@props([
    'explorer' => [],
    'brand',
])

<x-section id="services" class="anchor-target border-t border-line">
    <div
        x-data="{
            categories: {{ \Illuminate\Support\Js::from($explorer) }},
            activeSlug: {{ \Illuminate\Support\Js::from(data_get($explorer, '0.slug')) }},
            serviceIndex: 0,
            get category() {
                return this.categories.find((item) => item.slug === this.activeSlug) ?? this.categories[0] ?? null
            },
            get service() {
                return this.category?.services?.[this.serviceIndex] ?? this.category?.services?.[0] ?? null
            },
            selectCategory(slug) {
                this.activeSlug = slug
                this.serviceIndex = 0
                document.querySelectorAll('[data-growth-core]').forEach((core) => {
                    core.dataset.state = slug === 'grow' ? 'success' : 'hover'
                })
            },
            handleTabKey(event) {
                const tabs = Array.from(this.$refs.tablist?.querySelectorAll('[role=tab]') ?? [])
                const index = tabs.indexOf(event.target)
                if (index === -1) {
                    return
                }
                let next = index
                if (event.key === 'ArrowDown' || event.key === 'ArrowRight') {
                    next = (index + 1) % tabs.length
                } else if (event.key === 'ArrowUp' || event.key === 'ArrowLeft') {
                    next = (index - 1 + tabs.length) % tabs.length
                } else if (event.key === 'Home') {
                    next = 0
                } else if (event.key === 'End') {
                    next = tabs.length - 1
                } else {
                    return
                }
                event.preventDefault()
                const slug = tabs[next]?.dataset?.tab
                if (slug) {
                    this.selectCategory(slug)
                    tabs[next]?.focus()
                }
            },
        }"
    >
        <x-container class="flex flex-col gap-10">
            <x-section-header
                eyebrow="Services"
                title="Explore the system, not a menu."
                description="Choose a layer. See the problem, the solution, and what actually gets delivered."
                data-reveal
            />

            @if ($explorer === [])
                <p class="text-sm text-ink-secondary" data-reveal>Services will appear here when they are published.</p>
            @else
                <div class="grid gap-8 lg:grid-cols-[minmax(0,0.72fr)_minmax(0,1.28fr)]" data-reveal>
                    <div
                        x-ref="tablist"
                        role="tablist"
                        aria-label="Service categories"
                        class="flex flex-col gap-2"
                        @keydown="handleTabKey($event)"
                    >
                        <template x-for="category in categories" :key="category.slug">
                            <button
                                type="button"
                                role="tab"
                                class="index-row flex min-h-14 items-center justify-between px-0 text-left"
                                :class="activeSlug === category.slug ? 'is-active text-ink' : 'text-ink-secondary hover:text-ink'"
                                :id="'tab-' + category.slug"
                                :data-tab="category.slug"
                                :aria-selected="(activeSlug === category.slug).toString()"
                                :aria-controls="'panel-' + category.slug"
                                :tabindex="activeSlug === category.slug ? 0 : -1"
                                @click="selectCategory(category.slug)"
                            >
                                <span class="font-display text-sm uppercase tracking-widest" x-text="category.name"></span>
                                <span class="text-xs text-ink-muted" x-text="(category.services || []).length"></span>
                            </button>
                        </template>
                    </div>

                    <div
                        class="border-t border-line py-6 sm:py-8"
                        role="tabpanel"
                        :id="'panel-' + activeSlug"
                        :aria-labelledby="'tab-' + activeSlug"
                        :data-layer="activeSlug"
                        tabindex="0"
                    >
                        <template x-if="category">
                            <div class="flex flex-col gap-6">
                                <div>
                                    <p class="type-overline text-accent" x-text="category.name"></p>
                                    <p class="mt-3 max-w-xl text-base leading-relaxed text-ink-secondary" x-text="category.tagline || category.description"></p>
                                </div>

                                <div class="flex flex-wrap gap-2" role="list">
                                    <template x-for="(item, index) in category.services" :key="item.slug">
                                        <button
                                            type="button"
                                            class="min-h-11 border px-3 py-2 font-display text-xs uppercase tracking-widest transition duration-micro"
                                            :class="serviceIndex === index ? 'border-accent text-accent' : 'border-line text-ink-secondary hover:text-ink'"
                                            :aria-pressed="(serviceIndex === index).toString()"
                                            @click="serviceIndex = index"
                                            x-text="item.name"
                                        ></button>
                                    </template>
                                </div>

                                <template x-if="service">
                                    <div class="flex flex-col">
                                        <div class="index-row">
                                            <p class="type-instrument text-accent">Problem</p>
                                            <p class="mt-3 text-sm leading-relaxed text-ink-secondary" x-text="service.problem"></p>
                                        </div>
                                        <div class="index-row">
                                            <p class="type-instrument text-accent">Solution</p>
                                            <p class="mt-3 text-sm leading-relaxed text-ink-secondary" x-text="service.solution"></p>
                                        </div>
                                        <div class="index-row">
                                            <p class="type-instrument text-accent">Deliverables</p>
                                            <ul class="mt-3 flex flex-col gap-2 text-sm text-ink-secondary">
                                                <template x-for="(deliverable, index) in (service.deliverables || [])" :key="index">
                                                    <li x-text="deliverable"></li>
                                                </template>
                                            </ul>
                                        </div>
                                    </div>
                                </template>

                                <div>
                                    <x-button href="{{ route('plan.create') }}">{{ $brand->primaryCta() }}</x-button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>
            @endif
        </x-container>
    </div>
</x-section>
