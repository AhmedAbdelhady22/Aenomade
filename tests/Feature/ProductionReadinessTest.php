<?php

namespace Tests\Feature;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\GrowthPlan;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\BlogPostSeeder;
use Database\Seeders\DemoContentSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class ProductionReadinessTest extends TestCase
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

    public function test_health_endpoint_is_available(): void
    {
        $this->get('/up')->assertOk();
    }

    public function test_core_public_get_routes_respond_successfully(): void
    {
        $service = Service::query()->active()->firstOrFail();
        $caseStudy = CaseStudy::query()->published()->firstOrFail();
        $post = BlogPost::query()->published()->firstOrFail();

        $routes = [
            route('home'),
            route('work.index'),
            route('work.show', $caseStudy),
            route('services.index'),
            route('services.show', $service),
            route('process'),
            route('about'),
            route('insights.index'),
            route('insights.show', $post),
            route('contact.create'),
            route('audit.create'),
            route('plan.create'),
            route('robots'),
            route('sitemap'),
        ];

        foreach ($routes as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_private_flow_routes_require_session(): void
    {
        $plan = GrowthPlan::factory()->create();

        $this->get(route('plan.show', $plan))->assertNotFound();
    }

    public function test_admin_panel_requires_authentication(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_env_example_documents_production_keys(): void
    {
        $example = file_get_contents(base_path('.env.example'));

        $this->assertNotFalse($example);

        foreach ([
            'APP_KEY',
            'APP_URL',
            'SESSION_SECURE_COOKIE',
            'GA4_MEASUREMENT_ID',
            'META_PIXEL_ID',
            'SEO_DEFAULT_IMAGE',
            'SEO_TWITTER_HANDLE',
            'ADMIN_EMAIL',
            'ADMIN_PASSWORD',
        ] as $key) {
            $this->assertStringContainsString($key.'=', $example);
        }
    }

    public function test_gitignore_excludes_secrets_and_build_artifacts(): void
    {
        $gitignore = file_get_contents(base_path('.gitignore'));

        $this->assertNotFalse($gitignore);
        $this->assertStringContainsString('.env', $gitignore);
        $this->assertStringContainsString('node_modules', $gitignore);
        $this->assertStringContainsString('/vendor', $gitignore);
    }

    public function test_named_public_get_routes_are_registered(): void
    {
        $expected = [
            'home',
            'work.index',
            'services.index',
            'process',
            'about',
            'insights.index',
            'contact.create',
            'audit.create',
            'plan.create',
            'robots',
            'sitemap',
        ];

        $registered = collect(Route::getRoutes())
            ->map(fn ($route) => $route->getName())
            ->filter()
            ->values()
            ->all();

        foreach ($expected as $name) {
            $this->assertContains($name, $registered, "Missing route: {$name}");
        }
    }
}
