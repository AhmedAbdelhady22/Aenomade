<x-layouts.public
    :title="$brand->name().' — Growth score'"
    meta-description="Your digital growth score based on the information you provided. Full diagnosis after a short contact form."
    robots="noindex, nofollow"
>
    <x-section class="pt-10 sm:pt-16">
        <x-container class="flex flex-col gap-16" data-result-reveal>
            @if (session('status'))
                <x-toast>{{ session('status') }}</x-toast>
            @endif
            <div class="grid gap-10 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)] lg:items-center" data-result-step>
                <div class="flex flex-col gap-4">
                    <p class="type-overline text-accent">Result</p>
                    <h1 class="type-display text-ink">YOUR DIGITAL GROWTH SCORE</h1>
                    <p class="max-w-xl text-sm leading-relaxed text-ink-secondary">
                        Based on the information you provided — not a live crawl, and not a verdict on the business.
                    </p>
                </div>
                <x-growth-core size="hero" state="success" class="min-h-[18rem]" />
            </div>

            <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_minmax(0,0.7fr)] lg:items-center" data-result-step>
                <x-radar-chart :scores="$audit->category_scores ?? []" />
                <x-score-ring
                    :score="$audit->overall_score"
                    :label="$audit->score_label?->headline()"
                />
            </div>

            <p class="text-sm text-ink-muted" data-result-step>
                Assessment confidence: {{ (int) $audit->confidence_score }}/100
            </p>

            @if (! $unlocked)
                <div class="grid gap-10 border border-line bg-surface p-6 sm:p-10 lg:grid-cols-[minmax(0,0.9fr)_minmax(0,1.1fr)]" data-result-step>
                    <div class="flex flex-col gap-4">
                        <x-section-header
                            eyebrow="Full report"
                            title="GET YOUR FULL GROWTH PLAN"
                            description="The basic score is visible. Diagnosis, priorities, and the growth path unlock after contact details."
                        />
                    </div>
                    <form method="POST" action="{{ route('audit.lead', $audit) }}" class="flex flex-col gap-6">
                        @csrf
                        <x-input
                            label="Name"
                            name="name"
                            :value="old('name')"
                            required
                            :error="$errors->first('name')"
                        />
                        <x-input
                            label="Email"
                            name="email"
                            type="email"
                            :value="old('email')"
                            required
                            :error="$errors->first('email')"
                        />
                        <x-input
                            label="WhatsApp"
                            name="whatsapp"
                            :value="old('whatsapp')"
                            :error="$errors->first('whatsapp')"
                        />
                        <x-input
                            label="Company"
                            name="company"
                            :value="old('company')"
                            :error="$errors->first('company')"
                        />
                        <x-button type="submit">GET YOUR FULL GROWTH PLAN</x-button>
                    </form>
                </div>
            @else
                <div class="grid gap-6 md:grid-cols-3" data-result-step>
                    <article class="border border-line bg-surface p-6">
                        <p class="type-overline text-accent">Strongest area</p>
                        <h2 class="mt-3 font-display text-xl text-ink">{{ $diagnosis['strongest']['name'] }}</h2>
                        <p class="mt-2 text-sm text-ink-muted">{{ (int) $diagnosis['strongest']['score'] }}/100</p>
                    </article>
                    <article class="border border-line bg-surface p-6">
                        <p class="type-overline text-accent">Biggest opportunity</p>
                        <h2 class="mt-3 font-display text-xl text-ink">{{ $diagnosis['opportunity']['name'] }}</h2>
                        <p class="mt-2 text-sm text-ink-muted">{{ (int) $diagnosis['opportunity']['score'] }}/100</p>
                    </article>
                    <article class="border border-line bg-surface p-6">
                        <p class="type-overline text-accent">Biggest risk</p>
                        <h2 class="mt-3 font-display text-xl text-ink">{{ $diagnosis['risk']['name'] }}</h2>
                        <p class="mt-2 text-sm text-ink-muted">{{ (int) $diagnosis['risk']['score'] }}/100</p>
                    </article>
                </div>

                <div class="flex flex-col gap-4" data-result-step>
                    <x-section-header
                        title="Category scores"
                        description="Six dimensions. Weighted by industry when a profile applies."
                    />
                    <div class="grid gap-4 md:grid-cols-2">
                        @foreach ($diagnosis['categories'] as $category)
                            <x-progress-bar
                                :value="(int) round($category['score'])"
                                :label="$category['name']"
                            />
                        @endforeach
                    </div>
                </div>

                @if ($recommendations->isNotEmpty())
                    <div class="flex flex-col gap-4" data-result-step>
                        <x-section-header
                            title="Top 3 priorities"
                            description="Highest-impact next steps from this audit. Not every service."
                        />
                        @foreach ($recommendations as $item)
                            <article class="border border-line bg-surface p-6">
                                <p class="type-overline text-accent">{{ $item['recommendation']->category?->name }}</p>
                                <h3 class="mt-3 font-display text-xl text-ink">{{ $item['recommendation']->title }}</h3>
                                <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $item['recommendation']->summary }}</p>
                            </article>
                        @endforeach
                    </div>
                @endif

                @if ($plan)
                    <div class="flex flex-col gap-6" data-result-step>
                        <x-section-header
                            title="Growth path"
                            description="{{ $plan->summary }}"
                        />
                        <div class="grid gap-4 md:grid-cols-2">
                            @foreach ($plan->items as $item)
                                <article class="border border-line bg-surface p-6">
                                    <p class="type-overline text-accent">{{ $item->phase?->headline() }}</p>
                                    <h3 class="mt-3 font-display text-xl text-ink">{{ $item->title }}</h3>
                                    <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $item->description }}</p>
                                </article>
                            @endforeach
                        </div>
                        <div class="flex flex-wrap gap-4">
                            <x-button href="{{ route('plan.show', $plan) }}">Open the growth plan</x-button>
                            <x-button href="{{ route('plan.create') }}" variant="secondary">Adjust in the plan builder</x-button>
                        </div>
                    </div>
                @endif
            @endif
        </x-container>
    </x-section>
</x-layouts.public>
