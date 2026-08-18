<?php

namespace Tests\Unit;

use App\Support\RadarGeometry;
use PHPUnit\Framework\TestCase;

class RadarGeometryTest extends TestCase
{
    public function test_polygon_points_change_with_scores(): void
    {
        $empty = RadarGeometry::polygonPoints([]);
        $weakConversion = RadarGeometry::polygonPoints([
            'conversion' => 10,
        ]);
        $strongConversion = RadarGeometry::polygonPoints([
            'conversion' => 90,
        ]);

        $this->assertNotSame($empty, $weakConversion);
        $this->assertNotSame($weakConversion, $strongConversion);
        $this->assertSame(6, count(explode(' ', $empty)));
    }

    public function test_axes_match_the_spec_order(): void
    {
        $this->assertSame([
            'digital-foundation',
            'discoverability',
            'brand-trust',
            'acquisition',
            'conversion',
            'retention-optimization',
        ], array_keys(RadarGeometry::AXES));
    }
}
