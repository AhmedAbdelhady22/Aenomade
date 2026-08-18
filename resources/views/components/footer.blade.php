<footer class="border-t border-line py-12">
    <x-container class="grid gap-8 lg:grid-cols-[minmax(0,0.7fr)_minmax(0,1.3fr)] lg:items-end">
        <div class="flex flex-col gap-4">
            <x-logo href="{{ route('home') }}" />
            <p class="max-w-md text-sm leading-relaxed text-ink-secondary">{{ $brand->tagline() }}</p>
        </div>
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <p class="type-instrument">Build · Attract · Convert · Grow</p>
            <p class="type-instrument">{{ config('brand.philosophy') }}</p>
        </div>
    </x-container>
</footer>
