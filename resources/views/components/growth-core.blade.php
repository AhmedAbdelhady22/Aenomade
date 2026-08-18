@props([
    'size' => 'default',
    'state' => 'idle',
    'variant' => 'panel',
    'caption' => true,
])

@php
    $uid = 'gc-'.Str::uuid();
    $isField = $variant === 'field';
    $height = $size === 'hero'
        ? ($isField ? 'h-full min-h-[28rem] md:min-h-[36rem]' : 'min-h-[22rem] md:min-h-[28rem] lg:min-h-[34rem]')
        : 'min-h-[16rem]';
    $canvasSize = $isField ? 'h-[78%] w-[78%]' : 'h-[62%] w-[62%]';

    $stages = [
        ['label' => 'BUILD', 'hint' => 'Foundation', 'slot' => 'top-4 left-1/2 -translate-x-1/2 text-center'],
        ['label' => 'ATTRACT', 'hint' => 'Attention', 'slot' => 'right-4 top-1/2 -translate-y-1/2 text-right sm:right-6'],
        ['label' => 'CONVERT', 'hint' => 'Customers', 'slot' => 'bottom-4 left-1/2 -translate-x-1/2 text-center'],
        ['label' => 'GROW', 'hint' => 'Compounding', 'slot' => 'left-4 top-1/2 -translate-y-1/2 sm:left-6'],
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
        <div data-growth-core-fallback class="absolute inset-[16%] transition-opacity duration-ui sm:inset-[18%]">
            <svg viewBox="0 0 400 400" class="h-full w-full" role="presentation">
                <defs>
                    <radialGradient id="{{ $uid }}-wash" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#c8ff3d" stop-opacity="0.18" />
                        <stop offset="60%" stop-color="#c8ff3d" stop-opacity="0.03" />
                        <stop offset="100%" stop-color="#08090b" stop-opacity="0" />
                    </radialGradient>
                    <filter id="{{ $uid }}-glow" x="-40%" y="-40%" width="180%" height="180%">
                        <feGaussianBlur stdDeviation="3" result="blur" />
                        <feMerge>
                            <feMergeNode in="blur" />
                            <feMergeNode in="SourceGraphic" />
                        </feMerge>
                    </filter>
                </defs>

                <rect width="400" height="400" fill="url(#{{ $uid }}-wash)" />
                <circle cx="200" cy="200" r="112" fill="none" stroke="#c8ff3d" stroke-opacity="0.1" stroke-width="16" />
                <circle cx="200" cy="200" r="112" fill="none" stroke="#c8ff3d" stroke-width="2" filter="url(#{{ $uid }}-glow)" />

                <g class="growth-core-orbit" style="transform-origin: 200px 200px">
                    <circle cx="200" cy="88" r="4.5" fill="#c8ff3d" filter="url(#{{ $uid }}-glow)" />
                </g>

                @foreach ([[200, 88], [312, 200], [200, 312], [88, 200]] as [$cx, $cy])
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="10" fill="#101216" stroke="#c8ff3d" stroke-width="1.5" />
                    <circle cx="{{ $cx }}" cy="{{ $cy }}" r="3.5" fill="#c8ff3d" />
                @endforeach

                <circle cx="200" cy="200" r="32" fill="none" stroke="#c8ff3d" stroke-opacity="0.18" class="growth-core-core-ring" />
                <circle cx="200" cy="200" r="22" fill="none" stroke="#c8ff3d" stroke-opacity="0.35" class="growth-core-core-ring growth-core-core-ring--delay" />
                <circle cx="200" cy="200" r="8" fill="#c8ff3d" class="growth-core-core-dot" />
            </svg>
        </div>

        <canvas data-growth-core-canvas class="absolute left-1/2 top-1/2 {{ $canvasSize }} -translate-x-1/2 -translate-y-1/2" hidden aria-hidden="true"></canvas>

        <div @class(['pointer-events-none absolute inset-0 z-10', 'hidden md:block' => $isField])>
            @foreach ($stages as $stage)
                <div class="absolute {{ $stage['slot'] }}">
                    <p class="font-display text-[0.7rem] font-medium uppercase tracking-[0.22em] text-accent">{{ $stage['label'] }}</p>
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
