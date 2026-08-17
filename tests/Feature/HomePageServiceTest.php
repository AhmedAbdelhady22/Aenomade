<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\ServiceCategory;
use App\Services\Content\HomePageService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HomePageServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_explorer_maps_active_categories_and_services(): void
    {
        $category = ServiceCategory::factory()->create([
            'name' => 'BUILD',
            'slug' => 'build',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        Service::factory()->for($category, 'category')->create([
            'name' => 'Website Development',
            'slug' => 'website-development',
            'is_active' => true,
            'sort_order' => 1,
        ]);

        ServiceCategory::factory()->create([
            'name' => 'Hidden',
            'slug' => 'hidden',
            'is_active' => false,
        ]);

        $explorer = app(HomePageService::class)->explorer();

        $this->assertCount(1, $explorer);
        $this->assertSame('build', $explorer[0]['slug']);
        $this->assertSame('Website Development', $explorer[0]['services'][0]['name']);
    }

    public function test_explorer_is_empty_when_nothing_is_published(): void
    {
        $this->assertSame([], app(HomePageService::class)->explorer());
    }
}
