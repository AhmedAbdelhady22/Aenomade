<footer class="border-t border-line py-16">
    <x-container class="flex flex-col gap-10 lg:flex-row lg:items-end lg:justify-between">
        <div class="flex flex-col gap-4">
            <x-logo href="{{ route('home') }}" />
            <p class="max-w-md text-sm leading-relaxed text-ink-secondary">{{ $brand->tagline() }}</p>
        </div>
        <p class="font-display text-lg italic text-ink sm:text-end">{{ config('brand.philosophy') }}</p>
    </x-container>
</footer>
