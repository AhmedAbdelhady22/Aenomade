<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class CorePagesTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            IndustrySeeder::class,
            ServiceSeeder::class,
            DemoContentSeeder::class,
            BlogPostSeeder::class,
        ]);
    }

    public function test_core_index_pages_render(): void
    {
        $this->get(route('work.index'))
            ->assertOk()
            ->assertSee('Systems in practice.', false)
            ->assertSee('overflow-visible italic', false);
        $this->get(route('services.index'))->assertOk()->assertSee('Website Development', false);
        $this->get(route('process'))->assertOk()->assertSee('Discover', false);
        $this->get(route('about'))->assertOk()->assertSee('WE DON', false)->assertSee('BUILD WEBSITES.', false);
        $this->get(route('insights.index'))->assertOk()->assertSee('Growth is a system, not a channel', false);
        $this->get(route('contact.create'))->assertOk()->assertSee('Start the conversation.', false);
    }

    public function test_published_case_study_detail_page_renders(): void
    {
        $caseStudy = CaseStudy::query()->published()->firstOrFail();

        $this->get(route('work.show', $caseStudy))
            ->assertOk()
            ->assertSee($caseStudy->title, false)
            ->assertSee('Demo / concept', false);
    }

    public function test_active_service_detail_page_renders(): void
    {
        $service = Service::query()->active()->firstOrFail();

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertSee($service->name, false)
            ->assertSee('Problem', false);
    }

    public function test_published_insight_detail_page_renders(): void
    {
        $post = BlogPost::query()->published()->firstOrFail();

        $this->get(route('insights.show', $post))
            ->assertOk()
            ->assertSee($post->title, false);
    }

    public function test_unpublished_case_studies_return_not_found(): void
    {
        $caseStudy = CaseStudy::factory()->create([
            'is_published' => false,
            'slug' => 'hidden-case-study',
        ]);

        $this->get(route('work.show', $caseStudy))->assertNotFound();
    }

    public function test_inactive_services_return_not_found(): void
    {
        $service = Service::factory()->create([
            'is_active' => false,
            'slug' => 'hidden-service',
        ]);

        $this->get(route('services.show', $service))->assertNotFound();
    }
}
