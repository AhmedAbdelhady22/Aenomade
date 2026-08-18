<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class RateLimitTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_contact_form_is_rate_limited(): void
    {
        $payload = [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'message' => 'We need a growth system.',
        ];

        for ($attempt = 0; $attempt < 10; $attempt++) {
            $this->post(route('contact.store'), $payload)->assertRedirect();
        }

        $this->post(route('contact.store'), $payload)->assertStatus(429);
    }
}
