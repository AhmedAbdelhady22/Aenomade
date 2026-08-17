<?php

namespace Tests\Feature;

use Database\Seeders\DemoContentSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class HomepageTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_the_homepage_renders_the_growth_narrative(): void
    {
        $this->seed([
            IndustrySeeder::class,
            ServiceSeeder::class,
            DemoContentSeeder::class,
        ]);

        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('TURN YOUR BUSINESS', false);
        $response->assertSee('INTO A GROWTH ENGINE.', false);
        $response->assertSee("GROWTH ISN'T ONE THING.");
        $response->assertSee('BUILD', false);
        $response->assertSee('ATTRACT', false);
        $response->assertSee('CONVERT', false);
        $response->assertSee('GROW', false);
        $response->assertSee('Website Development', false);
        $response->assertSee('SEO', false);
        $response->assertSee('Landing Pages', false);
        $response->assertSee('Demo / concept', false);
        $response->assertSee('HOW STRONG IS YOUR DIGITAL PRESENCE?', false);
        $response->assertSee('I need a website', false);
    }

    public function test_the_homepage_renders_when_the_catalog_is_empty(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('TURN YOUR BUSINESS', false);
        $response->assertSee('Services will appear here when they are published.', false);
        $response->assertDontSee('Website Development', false);
    }
}
