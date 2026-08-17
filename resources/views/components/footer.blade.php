@php
    $brand = app(\App\Support\Brand::class);
@endphp

<footer class="border-t border-line py-12">
    <x-container class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
        <x-logo href="{{ route('home') }}" />
        <p class="max-w-md text-sm leading-relaxed text-ink-secondary">{{ $brand->tagline() }}</p>
        <p class="type-overline text-ink-muted">{{ config('brand.philosophy') }}</p>
    </x-container>
</footer>
