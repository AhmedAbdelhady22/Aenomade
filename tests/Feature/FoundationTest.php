<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class FoundationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_the_home_page_renders(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee(config('brand.name'), false);
        $response->assertSee(config('brand.philosophy'), false);
    }

    public function test_the_admin_login_page_renders(): void
    {
        $response = $this->get('/admin/login');

        $response->assertOk();
    }
}
