@props([
    'stages' => [],
])

<x-section id="process" class="anchor-target border-t border-line">
    <x-container class="grid gap-12 lg:grid-cols-[minmax(0,0.85fr)_minmax(0,1.15fr)] lg:items-start">
        <x-section-header
            eyebrow="Process"
            title="Discover, then grow the system that works."
            description="Six stages. The point is a path that can be improved — not a one-off campaign."
            data-reveal="clip"
        />

        <ol class="flex flex-col" data-reveal="shift">
            @foreach ($stages as $stage)
                <li class="index-row grid gap-3 sm:grid-cols-[3.5rem_minmax(0,1fr)] sm:items-baseline">
                    <p class="type-overline text-accent">{{ $stage['number'] }}</p>
                    <div>
                        <h3 class="font-display text-xl text-ink">{{ $stage['name'] }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-secondary">{{ $stage['body'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </x-container>
</x-section>
