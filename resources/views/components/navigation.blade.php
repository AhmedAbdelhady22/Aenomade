@php
    $brand = app(\App\Support\Brand::class);
    $links = [
        ['label' => 'Work', 'url' => route('work.index')],
        ['label' => 'Services', 'url' => route('services.index')],
        ['label' => 'Process', 'url' => route('process')],
        ['label' => 'About', 'url' => route('about')],
        ['label' => 'Insights', 'url' => route('insights.index')],
    ];
@endphp

<header
    x-data="{
        open: false,
        scrolled: false,
        onScroll() {
            this.scrolled = window.scrollY > 16
        },
        close() {
            this.open = false
        },
    }"
    x-init="onScroll()"
    @scroll.window.passive="onScroll()"
    @keydown.escape.window="close()"
    :class="scrolled ? 'border-line bg-surface/85 backdrop-blur-md' : 'border-transparent bg-transparent'"
    class="sticky top-0 z-40 border-b transition duration-ui ease-ui"
>
    <x-container class="flex items-center justify-between gap-4 py-4">
        <x-logo href="{{ route('home') }}" />

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="font-display text-xs uppercase tracking-widest text-ink-secondary transition duration-micro hover:text-ink">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:block">
            <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked">{{ $brand->primaryCta() }}</x-button>
        </div>

        <button
            type="button"
            class="min-h-11 font-display text-xs uppercase tracking-widest text-ink lg:hidden"
            @click="open = !open"
            :aria-expanded="open.toString()"
            :aria-label="open ? 'Close menu' : 'Open menu'"
            aria-controls="mobile-menu"
        >
            <span x-text="open ? 'Close' : 'Menu'"></span>
        </button>
    </x-container>

    <div
        id="mobile-menu"
        x-show="open"
        x-cloak
        x-transition.opacity.duration.200ms
        class="border-t border-line bg-surface lg:hidden"
    >
        <x-container class="flex flex-col gap-4 py-6">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="min-h-11 font-display text-sm uppercase tracking-widest text-ink" @click="close()">
                    {{ $link['label'] }}
                </a>
            @endforeach
            <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked" @click="close()">{{ $brand->primaryCta() }}</x-button>
        </x-container>
    </div>
</header>
