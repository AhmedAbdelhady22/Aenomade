<?php

namespace App\Support;

final class RadarGeometry
{
    /**
     * Spec axes, clockwise from the top.
     *
     * @var array<string, string>
     */
    public const AXES = [
        'digital-foundation' => 'Foundation',
        'discoverability' => 'Discoverability',
        'brand-trust' => 'Brand & Trust',
        'acquisition' => 'Acquisition',
        'conversion' => 'Conversion',
        'retention-optimization' => 'Retention',
    ];

    /**
     * @param  array<string, float|int|string|null>  $scores
     */
    public static function polygonPoints(array $scores, float $cx = 100, float $cy = 100, float $maxRadius = 72): string
    {
        $points = [];

        foreach (array_keys(self::AXES) as $index => $slug) {
            [$x, $y] = self::point($index, (float) ($scores[$slug] ?? 0), $cx, $cy, $maxRadius);
            $points[] = round($x, 2).','.round($y, 2);
        }

        return implode(' ', $points);
    }

    /**
     * @return list<string>
     */
    public static function ringPoints(float $score, float $cx = 100, float $cy = 100, float $maxRadius = 72): array
    {
        $points = [];
        $count = count(self::AXES);

        for ($index = 0; $index < $count; $index++) {
            [$x, $y] = self::point($index, $score, $cx, $cy, $maxRadius);
            $points[] = round($x, 2).','.round($y, 2);
        }

        return $points;
    }

    /**
     * @return array{0: float, 1: float}
     */
    public static function point(int $index, float $score, float $cx, float $cy, float $maxRadius): array
    {
        $count = count(self::AXES);
        $angle = deg2rad(-90 + ($index * (360 / $count)));
        $radius = $maxRadius * (max(0, min(100, $score)) / 100);

        return [
            $cx + ($radius * cos($angle)),
            $cy + ($radius * sin($angle)),
        ];
    }
}
