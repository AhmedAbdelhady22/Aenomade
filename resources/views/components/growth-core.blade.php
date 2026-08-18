@props([
    'size' => 'default',
    'state' => 'idle',
    'variant' => 'panel',
    'caption' => true,
])

@php
    $isField = $variant === 'field';
    $height = $size === 'hero'
        ? ($isField ? 'h-full min-h-[28rem] md:min-h-[36rem]' : 'min-h-[22rem] md:min-h-[28rem] lg:min-h-[34rem]')
        : 'min-h-[16rem]';
@endphp

<figure @class(['absolute inset-0 h-full w-full' => $isField, 'flex flex-col gap-3' => ! $isField])>
    <div
        {{ $attributes->merge(['class' => trim(($isField ? 'growth-core growth-core--field ' : 'growth-core ').'relative overflow-hidden '.$height)]) }}
        data-growth-core
        data-state="{{ $state }}"
        data-intended-state="{{ $state }}"
        aria-label="The growth system as a cycle: build, attract, convert, grow"
    >
        <div data-growth-core-fallback class="studio-field-fallback pointer-events-none absolute inset-0 transition-opacity duration-ui">
            <span class="studio-blob studio-blob--a" aria-hidden="true"></span>
            <span class="studio-blob studio-blob--b" aria-hidden="true"></span>
            <span class="studio-blob studio-blob--c" aria-hidden="true"></span>
        </div>

        <canvas data-growth-core-canvas class="pointer-events-none absolute inset-0 h-full w-full" hidden aria-hidden="true"></canvas>
        <div class="studio-grain pointer-events-none absolute inset-0" aria-hidden="true"></div>
    </div>

    @if ($caption && ! $isField)
        <figcaption class="text-center text-xs uppercase tracking-[0.18em] text-ink-muted">
            Build → Attract → Convert → Grow
        </figcaption>
    @endif
</figure>
