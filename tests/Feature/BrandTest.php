<?php

namespace Tests\Feature;

use App\Support\Brand;
use Tests\TestCase;

class BrandTest extends TestCase
{
    public function test_brand_name_is_centralized(): void
    {
        $brand = app(Brand::class);

        $this->assertSame(config('brand.name'), $brand->name());
        $this->assertNotSame('', $brand->name());
    }
}
