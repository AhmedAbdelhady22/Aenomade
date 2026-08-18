@props([
    'size' => 'default',
    'state' => 'idle',
])

@php
    $height = $size === 'hero'
        ? 'min-h-[22rem] md:min-h-[28rem] lg:min-h-[34rem]'
        : 'min-h-[16rem]';
@endphp

<figure
    {{ $attributes->merge(['class' => 'relative overflow-hidden border border-line bg-elevated '.$height]) }}
    data-growth-core
    data-cursor-state="explore"
    data-state="{{ $state }}"
    data-intended-state="{{ $state }}"
    aria-label="Visualization of traffic moving through a digital growth system"
>
    <div data-growth-core-fallback class="absolute inset-0 transition-opacity duration-ui">
        <svg viewBox="0 0 320 240" class="h-full w-full text-accent" role="presentation">
            <g fill="none" stroke="currentColor" stroke-opacity="0.35">
                <line x1="64" y1="88" x2="160" y2="48" />
                <line x1="160" y1="48" x2="256" y2="88" />
                <line x1="256" y1="88" x2="160" y2="176" />
                <line x1="160" y1="176" x2="64" y2="88" />
                <line x1="64" y1="88" x2="160" y2="112" />
                <line x1="256" y1="88" x2="160" y2="112" />
                <line x1="160" y1="48" x2="160" y2="112" />
                <line x1="160" y1="176" x2="160" y2="112" />
            </g>
            <circle cx="64" cy="88" r="5" fill="currentColor" />
            <circle cx="160" cy="48" r="5" fill="currentColor" />
            <circle cx="256" cy="88" r="5" fill="currentColor" />
            <circle cx="160" cy="176" r="5" fill="currentColor" />
            <circle cx="160" cy="112" r="7" fill="currentColor" />
        </svg>
    </div>
    <canvas data-growth-core-canvas class="absolute inset-0 h-full w-full" hidden aria-hidden="true"></canvas>
</figure>
