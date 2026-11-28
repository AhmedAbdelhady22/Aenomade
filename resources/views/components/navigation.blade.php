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
    :class="scrolled ? 'border-line bg-background/55 backdrop-blur-md' : 'border-transparent bg-transparent'"
    class="sticky top-0 z-40 border-b transition duration-ui ease-ui"
>
    <x-container class="flex items-center justify-between gap-4 py-5">
        <x-logo href="{{ route('home') }}" />

        <nav class="hidden items-center gap-8 lg:flex" aria-label="Primary">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="font-display text-sm tracking-tight text-ink-secondary transition duration-micro hover:text-ink">
                    {{ $link['label'] }}
                </a>
            @endforeach
        </nav>

        <div class="hidden lg:block">
            <x-button href="{{ route('plan.create') }}" variant="ghost" analytics-event="cta_clicked">{{ $brand->primaryCta() }}</x-button>
        </div>

        <button
            type="button"
            class="min-h-11 font-display text-base italic tracking-tight text-ink lg:hidden"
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
        x-transition.opacity.duration.300ms
        class="border-t border-line bg-background/90 backdrop-blur-md lg:hidden"
    >
        <x-container class="flex min-h-[70vh] flex-col justify-center gap-2 py-10">
            @foreach ($links as $link)
                <a href="{{ $link['url'] }}" class="flex min-h-14 items-baseline gap-4 font-display text-4xl italic tracking-tight text-ink" @click="close()">
                    <span class="type-instrument">{{ $link['index'] }}</span>
                    <span>{{ $link['label'] }}</span>
                </a>
            @endforeach
            <div class="pt-8">
                <x-button href="{{ route('plan.create') }}" analytics-event="cta_clicked" @click="close()">{{ $brand->primaryCta() }}</x-button>
            </div>
        </x-container>
    </div>
</header>
