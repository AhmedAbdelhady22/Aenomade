@props([
    'stages' => [],
])

<x-section id="process" class="anchor-target border-t border-line">
    <x-container class="flex flex-col gap-10">
        <x-section-header
            eyebrow="Process"
            title="Discover, then grow the system that works."
            description="Six stages. The point is a path that can be improved — not a one-off campaign."
            data-reveal
        />

        <ol class="grid gap-4 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($stages as $stage)
                <li class="border border-line bg-surface p-6" data-reveal>
                    <p class="type-overline text-accent">{{ $stage['number'] }}</p>
                    <h3 class="mt-4 font-display text-xl text-ink">{{ $stage['name'] }}</h3>
                    <p class="mt-3 text-sm leading-relaxed text-ink-secondary">{{ $stage['body'] }}</p>
                </li>
            @endforeach
        </ol>
    </x-container>
</x-section>
