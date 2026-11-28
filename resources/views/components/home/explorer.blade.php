@props([
    'explorer' => [],
])

<x-section id="services" class="anchor-target border-t border-line">
    <div
        x-data="{
            categories: {{ \Illuminate\Support\Js::from($explorer) }},
            activeSlug: {{ \Illuminate\Support\Js::from(data_get($explorer, '0.slug')) }},
            selected: {},
            motionReady: false,
            layoutTimer: null,
            init() {
                this.$nextTick(() => {
                    this.motionReady = true
                })
            },
            serviceIndexFor(slug) {
                return this.selected[slug] ?? 0
            },
            layerIndex(index) {
                return String(index + 1).padStart(2, '0')
            },
            prefersReducedMotion() {
                return window.matchMedia('(prefers-reduced-motion: reduce)').matches
            },
            queueLayout() {
                window.clearTimeout(this.layoutTimer)
                const wait = this.prefersReducedMotion() ? 0 : 520
                this.layoutTimer = window.setTimeout(() => {
                    window.dispatchEvent(new CustomEvent('agency:layout'))
                    this.layoutTimer = null
                }, wait)
            },
            selectCategory(slug) {
                if (slug === this.activeSlug) {
                    return
                }
                this.activeSlug = slug
                document.querySelectorAll('[data-growth-core]').forEach((core) => {
                    core.dataset.state = slug === 'grow' ? 'success' : 'hover'
                })
                this.queueLayout()
            },
            selectService(index) {
                if (index === this.serviceIndexFor(this.activeSlug)) {
                    return
                }
                this.selected = { ...this.selected, [this.activeSlug]: index }
                this.queueLayout()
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
                <div class="grid min-w-0 gap-8 lg:grid-cols-[minmax(0,0.72fr)_minmax(0,1.28fr)] lg:gap-x-12" data-reveal>
                    <div
                        x-ref="tablist"
                        role="tablist"
                        aria-label="Service categories"
                        class="flex min-w-0 flex-col gap-2"
                        @keydown="handleTabKey($event)"
                    >
                        <template x-for="(category, index) in categories" :key="category.slug">
                            <button
                                type="button"
                                role="tab"
                                class="index-row is-quiet is-index min-h-14 px-0 text-left transition duration-ui ease-ui"
                                :class="activeSlug === category.slug ? 'is-active text-ink' : 'text-ink-secondary hover:text-ink'"
                                :id="'tab-' + category.slug"
                                :data-tab="category.slug"
                                :aria-label="category.name"
                                :aria-selected="(activeSlug === category.slug).toString()"
                                :aria-controls="'panel-' + category.slug"
                                :tabindex="activeSlug === category.slug ? 0 : -1"
                                @click="selectCategory(category.slug)"
                            >
                                <span class="type-instrument" aria-hidden="true" x-text="layerIndex(index)"></span>
                                <span class="min-w-0 font-display text-sm uppercase tracking-widest" x-text="category.name"></span>
                            </button>
                        </template>
                    </div>

                    <div
                        class="explorer-tabpanel min-w-0 border-t border-t-line pt-10 pb-8 pl-6 sm:pt-12 sm:pb-10 sm:pl-8"
                        :class="{ 'is-ready': motionReady }"
                        :data-layer="activeSlug"
                    >
                        <div class="explorer-stage">
                            <template x-for="category in categories" :key="category.slug">
                                <div
                                    class="explorer-crossfade flex flex-col gap-8"
                                    :class="{ 'is-active': activeSlug === category.slug }"
                                    role="tabpanel"
                                    :id="'panel-' + category.slug"
                                    :aria-labelledby="'tab-' + category.slug"
                                    :aria-hidden="(activeSlug !== category.slug).toString()"
                                    :inert="activeSlug !== category.slug"
                                    :tabindex="activeSlug === category.slug ? 0 : -1"
                                >
                                    <div>
                                        <p class="type-overline text-accent" x-text="category.name"></p>
                                        <p class="mt-4 max-w-xl text-base leading-relaxed text-ink-secondary" x-text="category.tagline || category.description"></p>
                                    </div>

                                    <div class="flex flex-wrap gap-3" role="list">
                                        <template x-for="(item, index) in category.services" :key="item.slug">
                                            <button
                                                type="button"
                                                class="inline-flex min-h-11 items-center whitespace-nowrap border px-5 py-3 font-sans text-xs uppercase leading-none tracking-[0.14em] transition duration-ui ease-ui"
                                                :class="serviceIndexFor(category.slug) === index ? 'border-accent text-accent' : 'border-line text-ink-secondary hover:text-ink'"
                                                :aria-pressed="(serviceIndexFor(category.slug) === index).toString()"
                                                @click="selectService(index)"
                                                x-text="item.name"
                                            ></button>
                                        </template>
                                    </div>

                                    <div class="explorer-stage">
                                        <template x-for="(item, index) in category.services" :key="item.slug">
                                            <div
                                                class="explorer-crossfade flex flex-col"
                                                :class="{ 'is-active': serviceIndexFor(category.slug) === index }"
                                                :aria-hidden="(serviceIndexFor(category.slug) !== index).toString()"
                                            >
                                                <div class="index-row">
                                                    <p class="type-instrument text-accent">Problem</p>
                                                    <p class="text-sm leading-relaxed text-ink-secondary" x-text="item.problem"></p>
                                                </div>
                                                <div class="index-row">
                                                    <p class="type-instrument text-accent">Solution</p>
                                                    <p class="text-sm leading-relaxed text-ink-secondary" x-text="item.solution"></p>
                                                </div>
                                                <div class="index-row">
                                                    <p class="type-instrument text-accent">Deliverables</p>
                                                    <ul class="flex flex-col gap-4 text-sm leading-relaxed text-ink-secondary">
                                                        <template x-for="(deliverable, line) in (item.deliverables || [])" :key="line">
                                                            <li class="py-0.5" x-text="deliverable"></li>
                                                        </template>
                                                    </ul>
                                                </div>
                                            </div>
                                        </template>
                                    </div>
                                </div>
                            </template>
                        </div>
                    </div>
                </div>
            @endif
        </x-container>
    </div>
</x-section>
