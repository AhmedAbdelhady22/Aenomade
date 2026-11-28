<div
    data-intro
    class="intro-screen"
    role="status"
    aria-live="polite"
    aria-label="Loading the studio"
>
    <span class="sr-only">Loading the studio</span>

    <span class="intro-scan" aria-hidden="true"></span>
    <span class="studio-grain pointer-events-none absolute inset-0" aria-hidden="true"></span>

    <div class="relative z-10 flex h-full flex-col justify-between px-5 py-8 sm:px-8 sm:py-10">
        <p class="type-instrument">00 — Studio</p>

        <div class="flex flex-col gap-8">
            <p class="font-display text-heading font-medium italic leading-[1.12] tracking-tight text-ink">{{ $brand->name() }}</p>
            <ul class="flex flex-wrap gap-x-6 gap-y-3" aria-hidden="true">
                @foreach (['Build', 'Attract', 'Convert', 'Grow'] as $layer)
                    <li data-intro-layer class="type-overline">{{ $layer }}</li>
                @endforeach
            </ul>
        </div>

        <div class="flex items-end justify-between gap-6">
            <p class="type-instrument min-w-[3ch] tabular-nums text-ink" data-intro-percent>00</p>
            <p class="type-instrument text-ink-muted">Signal lock</p>
        </div>
    </div>
</div>
