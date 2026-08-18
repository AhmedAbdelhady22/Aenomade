@props([
    'variant' => 'primary',
    'href' => null,
    'type' => 'button',
    'disabled' => false,
    'loading' => false,
    'analyticsEvent' => null,
    'analyticsLabel' => null,
])

@php
    $isDisabled = $disabled || $loading;

    $classes = match ($variant) {
        'secondary' => 'border-b border-ink bg-transparent px-0 text-ink hover:border-accent hover:text-accent',
        'ghost' => 'bg-transparent px-0 text-ink-secondary hover:text-ink',
        default => 'bg-ink px-6 text-background hover:bg-accent hover:text-background',
    };

    $base = 'inline-flex min-h-11 items-center justify-center gap-2 py-3 font-sans text-sm font-medium tracking-[0.14em] uppercase transition duration-micro ease-response';
    $state = $isDisabled ? 'pointer-events-none opacity-50' : '';

    $analytics = $analyticsEvent ? [
        'data-analytics-event' => $analyticsEvent,
        'data-analytics-label' => $analyticsLabel ?? trim(strip_tags($slot)),
    ] : [];
@endphp

@if ($href)
    <a
        @if (! $isDisabled) href="{{ $href }}" @endif
        aria-disabled="{{ $isDisabled ? 'true' : 'false' }}"
        @if ($loading) aria-busy="true" @endif
        {{ $attributes->merge(['class' => trim($base.' '.$classes.' '.$state)])->merge($analytics) }}
    >
        {{ $slot }}
    </a>
@else
    <button
        type="{{ $type }}"
        @disabled($isDisabled)
        @if ($loading) aria-busy="true" @endif
        {{ $attributes->merge(['class' => trim($base.' '.$classes.' '.$state)])->merge($analytics) }}
    >
        {{ $slot }}
    </button>
@endif
