@props([
    'scores' => [],
])

@php
    $geometry = \App\Support\RadarGeometry::class;
    $axes = $geometry::AXES;
    $cx = 100;
    $cy = 100;
    $maxRadius = 72;
    $polygon = $geometry::polygonPoints($scores, $cx, $cy, $maxRadius);
    $rings = [25, 50, 75, 100];
@endphp

<figure {{ $attributes->class(['border border-line bg-surface p-6'])->merge(['data-radar' => '']) }} aria-label="Growth score radar">
    <svg viewBox="0 0 200 200" class="mx-auto h-64 w-64 text-accent" role="img">
        <title>Digital growth score across six dimensions</title>
        @foreach ($rings as $ring)
            <polygon
                points="{{ implode(' ', $geometry::ringPoints($ring, $cx, $cy, $maxRadius)) }}"
                fill="none"
                stroke="currentColor"
                stroke-opacity="0.16"
            />
        @endforeach
        @foreach (array_keys($axes) as $index => $slug)
            @php
                [$x, $y] = $geometry::point($index, 100, $cx, $cy, $maxRadius);
                [$lx, $ly] = $geometry::point($index, 100, $cx, $cy, 94);
            @endphp
            <line
                x1="{{ $cx }}"
                y1="{{ $cy }}"
                x2="{{ round($x, 2) }}"
                y2="{{ round($y, 2) }}"
                stroke="currentColor"
                stroke-opacity="0.28"
                data-radar-axis
            />
            <g class="text-ink-secondary">
                <text
                    x="{{ round($lx, 2) }}"
                    y="{{ round($ly, 2) }}"
                    fill="currentColor"
                    text-anchor="middle"
                    dominant-baseline="middle"
                    class="text-[7px] uppercase tracking-wider"
                    data-radar-label
                >{{ $axes[$slug] }}</text>
            </g>
        @endforeach
        <polygon
            points="{{ $polygon }}"
            fill="currentColor"
            fill-opacity="0.14"
            stroke="currentColor"
            stroke-width="1.5"
            data-radar-polygon
        />
    </svg>
    <figcaption class="mt-4 text-center text-xs uppercase tracking-widest text-ink-muted">
        {{ implode(' · ', $axes) }}
    </figcaption>
</figure>
