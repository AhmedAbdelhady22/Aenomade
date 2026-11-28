<?php

namespace Tests\Feature;

use Tests\TestCase;

class DesignSystemTest extends TestCase
{
    public function test_the_design_system_page_renders(): void
    {
        $response = $this->get(route('design-system'));

        $response->assertOk();
        $response->assertSee('Visual language', false);
        $response->assertSee('Primary action', false);
        $response->assertSee('control-check', false);
        $response->assertSee('noindex', false);
    }

    public function test_interactive_controls_do_not_depend_on_the_custom_cursor(): void
    {
        $response = $this->get(route('design-system'));

        $response->assertOk();
        $response->assertSee('aria-hidden="true"', false);
        $response->assertSee('Skip to content', false);
    }

    public function test_the_design_system_is_unavailable_outside_local_development(): void
    {
        $this->app['env'] = 'production';

        $this->get(route('design-system'))->assertNotFound();
    }
}
