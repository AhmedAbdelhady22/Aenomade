<x-layouts.public :seo="$seo">
    <div>
        <x-section>
            <x-container class="flex flex-col gap-6">
                <p class="type-instrument">Studio language</p>
                <h1 class="type-display max-w-4xl italic text-ink" data-reveal>Visual language</h1>
                <p class="max-w-2xl text-lg leading-relaxed text-ink-secondary" data-reveal>
                    Paper, ink, and a rare oxide lock. Type is the architecture. The signal is not decoration.
                </p>
            </x-container>
        </x-section>

        <x-section class="border-t border-line">
            <x-container class="flex flex-col gap-10">
                <x-section-header eyebrow="Color" title="Paper and ink" description="Oxide is rare. Primary actions are ink on paper." />
                <div class="grid grid-cols-2 gap-4 md:grid-cols-4">
                    @foreach ([
                        ['Background', 'bg-background', 'border-line'],
                        ['Surface', 'bg-surface', 'border-line'],
                        ['Elevated', 'bg-elevated', 'border-line'],
                        ['Accent', 'bg-accent', 'border-accent'],
                    ] as [$label, $fill, $border])
                        <div class="flex flex-col gap-3">
                            <div class="h-24 border {{ $border }} {{ $fill }}"></div>
                            <p class="type-overline text-ink-secondary">{{ $label }}</p>
                        </div>
                    @endforeach
                </div>
                <div class="flex flex-wrap gap-6 text-sm">
                    <p class="text-ink">Primary text</p>
                    <p class="text-ink-secondary">Secondary text</p>
                    <p class="text-ink-muted">Muted text</p>
                    <p class="text-danger">Danger text</p>
                </div>
            </x-container>
        </x-section>

        <x-section class="border-t border-line">
            <x-container class="flex flex-col gap-10">
                <x-section-header eyebrow="Typography" title="Editorial, not template." description="Fraunces for headlines, navigation, and the wordmark. Inter for body and forms." />
                <div class="flex flex-col gap-8">
                    <p class="type-display italic">Turn attention into customers.</p>
                    <p class="type-heading">Growth is a system.</p>
                    <p class="font-display text-subheading text-ink">Build. Attract. Convert. Grow.</p>
                    <p class="max-w-2xl text-base leading-relaxed text-ink-secondary">
                        Body copy stays readable at every breakpoint. Long sentences should wrap without colliding with the accent or the grid.
                    </p>
                    <p class="type-overline text-accent">Overline / navigation / metrics</p>
                    <p class="type-instrument text-accent">01 / Instrument label</p>
                </div>
            </x-container>
        </x-section>

        <x-section class="border-t border-line">
            <x-container class="flex flex-col gap-10">
                <x-section-header eyebrow="Components" title="Reusable interface" description="Every control works with keyboard, focus, and reduced motion. The custom cursor is decoration." />

                <div class="flex flex-wrap items-center gap-4">
                    <x-button>Primary action</x-button>
                    <x-button variant="secondary">Secondary</x-button>
                    <x-button variant="ghost">Ghost</x-button>
                    <x-button disabled>Disabled</x-button>
                    <x-button loading>Loading</x-button>
                </div>

                <div class="flex flex-wrap gap-3">
                    <x-badge>Muted</x-badge>
                    <x-badge variant="accent">Accent</x-badge>
                    <x-badge variant="demo">Demo / concept</x-badge>
                    <x-tag>Tag</x-tag>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <x-card>
                        <p class="type-overline text-ink-muted">Card</p>
                        <p class="mt-3 font-display text-xl">Sharp geometry. No decorative rounding.</p>
                    </x-card>
                    <x-service-card>
                        <p class="type-overline text-ink-muted">Build</p>
                        <h3 class="mt-3 font-display text-xl text-ink">Website Development</h3>
                        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">A website designed to convert attention into customers.</p>
                    </x-service-card>
                </div>

                <div class="grid gap-6 md:grid-cols-2">
                    <x-input name="ds_name" label="Name" required hint="Visible label, required marker, and hint." />
                    <x-input name="ds_email" label="Email" type="email" error="Enter a valid email." />
                    <x-select name="ds_stage" label="Business stage">
                        <option value="">Select</option>
                        <option value="growing">Growing</option>
                    </x-select>
                    <x-textarea name="ds_notes" label="Notes" placeholder="Write on the paper, under the label." />
                </div>
                <div class="flex flex-col">
                    <x-checkbox name="ds_services[]" value="analytics" label="Analytics" />
                    <x-checkbox name="ds_services[]" value="automation" label="Automation" checked />
                </div>

                <div class="grid gap-6 md:grid-cols-3">
                    <x-metric label="Score" value="64" />
                    <x-score-ring :score="64" label="Growth opportunity" />
                    <x-progress-bar :value="64" label="Foundation" />
                </div>

                <x-accordion title="What does the motion system do?">
                    Reveal for sections, transform for UI state, response for hover and press. The site must never feel slow.
                </x-accordion>
                <x-accordion title="Is the cursor required?">
                    No. Links, buttons, and forms work with a normal pointer, keyboard, and touch.
                </x-accordion>

                <div class="flex flex-col gap-4" x-data="{ open: false }">
                    <x-button type="button" variant="secondary" @click="open = true">Open modal</x-button>
                    <div
                        x-show="open"
                        x-cloak
                        @keydown.escape.window="open = false"
                        class="fixed inset-0 z-50 flex items-center justify-center bg-background/80 p-4"
                        role="dialog"
                        aria-modal="true"
                        aria-labelledby="ds-modal-title"
                    >
                        <button type="button" class="absolute inset-0" aria-label="Close dialog" @click="open = false"></button>
                        <div class="relative w-full max-w-lg border border-line bg-elevated p-6">
                            <h2 id="ds-modal-title" class="font-display text-xl text-ink">Modal</h2>
                            <p class="mt-4 text-sm text-ink-secondary">Escape, overlay click, and the close button all dismiss it.</p>
                            <x-button type="button" variant="secondary" class="mt-6" @click="open = false">Close</x-button>
                        </div>
                    </div>
                </div>

                <div class="grid gap-4 md:grid-cols-2">
                    <x-toast message="Plan saved. This is a status, not a blocker." />
                    <x-error-state title="Form error" message="Fix the highlighted fields and try again." />
                    <x-loading-state label="Loading state" />
                    <x-radar-chart :scores="[
                        'digital-foundation' => 72,
                        'discoverability' => 58,
                        'brand-trust' => 64,
                        'acquisition' => 41,
                        'conversion' => 36,
                        'retention-optimization' => 48,
                    ]" />
                </div>

                <div class="max-w-xl">
                    <p class="type-overline mb-4 text-ink-muted">Growth Core placeholder</p>
                    <x-growth-core />
                </div>
            </x-container>
        </x-section>

        <x-section class="border-t border-line">
            <x-container>
                <x-section-header
                    eyebrow="Motion"
                    title="Fast enough to feel premium"
                    description="Micro 150–250ms. UI 300–500ms. Section 600–1000ms. The intro is a one-session signal lock, then a clip exit. Reduced motion gets a static fallback."
                />
            </x-container>
        </x-section>
    </div>
</x-layouts.public>
