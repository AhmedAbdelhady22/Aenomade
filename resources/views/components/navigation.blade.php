@php
    $links = [
        ['index' => '01', 'label' => 'Work', 'url' => route('work.index')],
        ['index' => '02', 'label' => 'Services', 'url' => route('services.index')],
        ['index' => '03', 'label' => 'Process', 'url' => route('process')],
        ['index' => '04', 'label' => 'About', 'url' => route('about')],
        ['index' => '05', 'label' => 'Insights', 'url' => route('insights.index')],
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
    :class="scrolled ? 'border-line bg-background' : 'border-transparent bg-transparent'"
    class="sticky top-0 z-40 border-b transition duration-ui ease-ui"
>
    <x-container class="flex items-center justify-between gap-4 py-4">
        <x-logo href="{{ route('home') }}" />

        <nav class="hidden items-center gap-7 lg:flex" aria-label="Primary">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="group flex items-baseline gap-2 font-display text-xs uppercase tracking-widest text-ink-secondary transition duration-micro hover:text-ink">
                    <span class="type-instrument text-ink-muted group-hover:text-accent">{{ $link['index'] }}</span>
                    <span>{{ $link['label'] }}</span>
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
        class="border-t border-line bg-background lg:hidden"
    >
        <x-container class="flex flex-col gap-1 py-4">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="index-row flex min-h-11 items-baseline gap-4 font-display text-sm uppercase tracking-widest text-ink" @click="close()">
                    <span class="type-instrument text-accent">{{ $link['index'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
            <div class="pt-4">
                <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked" @click="close()">{{ $brand->primaryCta() }}</x-button>
            </div>
        </x-container>
    </div>
</header>
