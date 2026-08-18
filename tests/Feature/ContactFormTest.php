<?php

namespace Tests\Feature;

use App\Models\Lead;
use App\Models\LeadActivity;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_contact_form_renders_shared_identity_fields(): void
    {
        $this->get(route('contact.create'))
            ->assertOk()
            ->assertSee('Name', false)
            ->assertSee('Email', false)
            ->assertSee('Company', false);
    }

    public function test_contact_form_creates_a_lead(): void
    {
        $response = $this->post(route('contact.store'), [
            'name' => 'Alex Morgan',
            'email' => 'alex@example.com',
            'company' => 'Example Co',
            'message' => 'We need a growth system for a service business.',
        ]);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHas('status');

        $lead = Lead::query()->where('email', 'alex@example.com')->first();

        $this->assertNotNull($lead);
        $this->assertSame('contact', $lead->source);
        $this->assertTrue(LeadActivity::query()->where('lead_id', $lead->id)->exists());
    }

    public function test_contact_form_requires_name_email_and_message(): void
    {
        $response = $this->from(route('contact.create'))->post(route('contact.store'), []);

        $response->assertRedirect(route('contact.create'));
        $response->assertSessionHasErrors(['name', 'email', 'message']);
        $this->assertSame(0, Lead::query()->count());
    }
}
