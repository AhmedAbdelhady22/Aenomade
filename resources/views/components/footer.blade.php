<footer class="border-t border-line py-16">
    <x-container class="flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex flex-col gap-4">
            <x-logo href="{{ route('home') }}" />
            <p class="max-w-md text-sm leading-relaxed text-ink-secondary">{{ $brand->tagline() }}</p>
        </div>
        <div class="flex flex-col gap-2 sm:items-end">
            <p class="type-instrument">Build · Attract · Convert · Grow</p>
            <p class="font-display text-lg italic text-ink">{{ config('brand.philosophy') }}</p>
        </div>
    </x-container>
</footer>
