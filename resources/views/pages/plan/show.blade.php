<x-layouts.public
    :title="$brand->name().' — Growth plan'"
    meta-description="Recommended growth path assembled from the information provided. Custom strategy — not a published price list."
    robots="noindex, nofollow"
>
    <x-page-hero
        eyebrow="Growth plan"
        title="{{ $plan->title }}"
        :description="$plan->summary"
    />

    <x-section>
        <x-container class="flex max-w-4xl flex-col gap-10">
            <dl class="grid gap-6 sm:grid-cols-2">
                @if ($plan->budget_range)
                    <div>
                        <dt class="type-overline text-ink-muted">Budget range</dt>
                        <dd class="mt-2 text-ink">{{ $plan->budget_range->label() }}</dd>
                    </div>
                @endif
                @if ($plan->timeline)
                    <div>
                        <dt class="type-overline text-ink-muted">Timeline</dt>
                        <dd class="mt-2 text-ink">{{ $plan->timeline }}</dd>
                    </div>
                @endif
                @if ($plan->digital_presence)
                    <div class="sm:col-span-2">
                        <dt class="type-overline text-ink-muted">Digital presence</dt>
                        <dd class="mt-2 text-ink-secondary">{{ $plan->digital_presence }}</dd>
                    </div>
                @endif
            </dl>

            @if ($plan->custom_strategy_required)
                <p class="border border-line bg-elevated px-4 py-3 text-sm text-ink-secondary">
                    {{ config('plan.custom_strategy') }} Pricing is not published as a package.
                </p>
            @endif

            <div class="grid gap-4 md:grid-cols-2">
                @foreach ($plan->items as $item)
                    <article class="border border-line bg-surface p-6">
                        <p class="type-overline text-accent">{{ $item->phase?->headline() }}</p>
                        <h2 class="mt-3 font-display text-xl text-ink">{{ $item->title }}</h2>
                        <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $item->description }}</p>
                        @if ($item->service)
                            <p class="mt-4 text-xs uppercase tracking-widest text-ink-muted">{{ $item->service->name }}</p>
                        @endif
                    </article>
                @endforeach
            </div>

            <div class="flex flex-wrap gap-4">
                <x-button href="{{ route('contact.create') }}">Talk through this plan</x-button>
                <x-button href="{{ route('plan.create') }}" variant="secondary">Build another plan</x-button>
            </div>
        </x-container>
    </x-section>
</x-layouts.public>
