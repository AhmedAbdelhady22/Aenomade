<?php

namespace Tests\Feature;

use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AccessibilityTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([ServiceSeeder::class]);
    }

    public function test_homepage_includes_skip_link_and_tablist_semantics(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Skip to content', false);
        $response->assertSee('role="tablist"', false);
        $response->assertSee('role="tabpanel"', false);
        $response->assertSee('aria-controls', false);
        $response->assertSee('explorer-crossfade', false);
        $response->assertSee('data-intro', false);
        $response->assertSee('Loading the studio', false);
    }

    public function test_contact_form_fields_have_labels_and_error_support(): void
    {
        $response = $this->get(route('contact.create'));

        $response->assertOk();
        $response->assertSee('for="name"', false);
        $response->assertSee('for="email"', false);
        $response->assertSee('aria-describedby', false);
    }

    public function test_navigation_menu_toggle_has_accessible_name(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('Open menu', false);
        $response->assertSee('aria-controls="mobile-menu"', false);
    }

    public function test_audit_question_options_use_radio_semantics(): void
    {
        $response = $this->post(route('audit.store'));
        $audit = $response->headers->get('Location');
        $this->assertNotNull($audit);

        $show = $this->get($response->headers->get('Location'));

        $show->assertOk();
        $show->assertSee('role="group"', false);
    }
}
