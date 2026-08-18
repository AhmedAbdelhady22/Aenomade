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
    $canvasSize = $isField ? 'h-[86%] w-[86%]' : 'h-[70%] w-[70%]';

    $stages = [
        ['label' => 'BUILD', 'hint' => 'Foundation', 'slot' => 'top-6 left-1/2 -translate-x-1/2 text-center'],
        ['label' => 'ATTRACT', 'hint' => 'Attention', 'slot' => 'right-6 top-1/2 -translate-y-1/2 text-right'],
        ['label' => 'CONVERT', 'hint' => 'Customers', 'slot' => 'bottom-6 left-1/2 -translate-x-1/2 text-center'],
        ['label' => 'GROW', 'hint' => 'Compounding', 'slot' => 'left-6 top-1/2 -translate-y-1/2'],
    ];
@endphp

<figure @class(['absolute inset-0 h-full w-full' => $isField, 'flex flex-col gap-3' => ! $isField])>
    <div
        {{ $attributes->merge(['class' => trim(($isField ? 'growth-core growth-core--field ' : 'growth-core ').'relative overflow-hidden '.$height)]) }}
        data-growth-core
        data-state="{{ $state }}"
        data-intended-state="{{ $state }}"
        aria-label="The growth system as a cycle: build, attract, convert, grow"
    >
        <div data-growth-core-fallback class="absolute inset-[12%] transition-opacity duration-ui sm:inset-[16%]">
            <svg viewBox="0 0 400 400" class="h-full w-full" role="presentation">
                <g fill="none" stroke="#1a1714" stroke-width="1.5">
                    <line x1="200" y1="52" x2="200" y2="118" />
                    <line x1="282" y1="200" x2="348" y2="200" />
                    <line x1="200" y1="282" x2="200" y2="348" />
                    <line x1="52" y1="200" x2="118" y2="200" />
                </g>
                <line x1="70" y1="200" x2="330" y2="200" stroke="#d24a2c" stroke-opacity="0.55" stroke-width="1" class="growth-core-orbit" style="transform-origin: 200px 200px" />
                <circle cx="200" cy="200" r="5" fill="#1a1714" class="growth-core-core-dot" />
            </svg>
        </div>

        <canvas data-growth-core-canvas class="absolute left-1/2 top-1/2 {{ $canvasSize }} -translate-x-1/2 -translate-y-1/2" hidden aria-hidden="true"></canvas>

        <div @class(['pointer-events-none absolute inset-0 z-10', 'hidden md:block' => $isField])>
            @foreach ($stages as $stage)
                <div class="absolute {{ $stage['slot'] }}">
                    <p class="type-instrument text-ink">{{ $stage['label'] }}</p>
                    <p class="mt-1 text-[0.62rem] uppercase tracking-[0.16em] text-ink-muted">{{ $stage['hint'] }}</p>
                </div>
            @endforeach
        </div>
    </div>

    @if ($caption && ! $isField)
        <figcaption class="text-center text-xs uppercase tracking-[0.18em] text-ink-muted">
            Build → Attract → Convert → Grow
        </figcaption>
    @endif
</figure>
