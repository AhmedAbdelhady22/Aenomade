<x-filament-widgets::widget>
    <x-filament::section heading="Growth funnel" description="Counts from audits, plans, and leads. Visitor analytics ships in Phase 8.">
        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-7">
            @foreach ($steps as $index => $step)
                <div class="rounded-xl border border-gray-200 bg-white p-4 dark:border-white/10 dark:bg-gray-900">
                    <p class="text-xs font-medium uppercase tracking-wide text-gray-500 dark:text-gray-400">
                        {{ $step['label'] }}
                    </p>
                    <p class="mt-2 text-2xl font-semibold text-gray-950 dark:text-white">
                        @if ($step['value'] === null)
                            —
                        @else
                            {{ number_format($step['value']) }}
                        @endif
                    </p>
                    @if ($step['hint'])
                        <p class="mt-2 text-xs text-gray-500 dark:text-gray-400">{{ $step['hint'] }}</p>
                    @endif
                </div>
                @if ($index < count($steps) - 1)
                    <div class="hidden items-center justify-center text-gray-400 xl:flex" aria-hidden="true">→</div>
                @endif
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
