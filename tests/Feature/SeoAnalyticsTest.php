<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\Service;
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SeoAnalyticsTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            ServiceSeeder::class,
            DemoContentSeeder::class,
            BlogPostSeeder::class,
        ]);
    }

    public function test_robots_txt_lists_sitemap_and_disallows_private_paths(): void
    {
        $response = $this->get(route('robots'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->assertSee('User-agent: *', false);
        $response->assertSee('Sitemap: '.route('sitemap'), false);
        $response->assertSee('Disallow: /admin', false);
        $response->assertSee('Disallow: /audit', false);
    }

    public function test_sitemap_includes_core_and_published_content_urls(): void
    {
        $service = Service::query()->active()->firstOrFail();
        $post = BlogPost::query()->published()->firstOrFail();

        $response = $this->get(route('sitemap'));

        $response->assertOk();
        $response->assertHeader('Content-Type', 'application/xml; charset=UTF-8');
        $response->assertSee(route('home'), false);
        $response->assertSee(route('services.show', $service), false);
        $response->assertSee(route('insights.show', $post), false);
    }

    public function test_homepage_renders_canonical_and_organization_json_ld(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('<link rel="canonical" href="'.route('home').'"', false);
        $response->assertSee('property="og:title"', false);
        $response->assertSee('application/ld+json', false);
        $response->assertSee('"@type":"Organization"', false);
    }

    public function test_service_page_renders_service_json_ld_and_analytics_config(): void
    {
        config([
            'analytics.ga4_measurement_id' => 'G-TEST123',
            'analytics.meta_pixel_id' => '1234567890',
        ]);

        $service = Service::query()->active()->firstOrFail();

        $response = $this->get(route('services.show', $service));

        $response->assertOk();
        $response->assertSee('"@type":"Service"', false);
        $response->assertSee('window.__agencyAnalytics', false);
        $response->assertSee('G-TEST123', false);
        $response->assertSee('1234567890', false);
        $response->assertSee('service_viewed', false);
        $response->assertSee('window.__agencyPendingAnalytics', false);
    }

    public function test_insight_page_renders_article_json_ld(): void
    {
        $post = BlogPost::query()->published()->firstOrFail();

        $response = $this->get(route('insights.show', $post));

        $response->assertOk();
        $response->assertSee('"@type":"Article"', false);
        $response->assertSee('"@type":"BreadcrumbList"', false);
    }

    public function test_noindex_pages_emit_robots_meta(): void
    {
        $this->get(route('audit.create'))
            ->assertOk()
            ->assertSee('name="robots" content="noindex, nofollow"', false);

        $this->get(route('plan.create'))
            ->assertOk()
            ->assertSee('name="robots" content="noindex, nofollow"', false)
            ->assertSee('plan_started', false);
    }

    public function test_cta_buttons_expose_analytics_attributes(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('data-analytics-event="cta_clicked"', false);
    }

    public function test_analytics_events_config_lists_required_funnel_events(): void
    {
        $events = config('analytics.events');

        $this->assertContains('cta_clicked', $events);
        $this->assertContains('audit_started', $events);
        $this->assertContains('audit_completed', $events);
        $this->assertContains('contact_submitted', $events);
        $this->assertContains('plan_completed', $events);
    }
}
