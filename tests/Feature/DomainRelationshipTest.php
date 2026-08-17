<?php

namespace Tests\Feature;

use App\Enums\LeadStatus;
use App\Models\Audit;
use App\Models\CaseStudy;
use App\Models\GrowthPlan;
use App\Models\Industry;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Service;
use App\Models\ServiceCategory;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class DomainRelationshipTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_services_belong_to_categories(): void
    {
        $category = ServiceCategory::factory()->create(['slug' => 'build']);
        $service = Service::factory()->for($category, 'category')->create();

        $this->assertTrue($service->category->is($category));
        $this->assertTrue($category->services->contains($service));
    }

    public function test_leads_connect_to_audits_and_activities(): void
    {
        $audit = Audit::factory()->create();
        $lead = Lead::factory()->for($audit)->create(['status' => LeadStatus::New]);
        $activity = LeadActivity::factory()->for($lead)->create();

        $this->assertTrue($lead->audit->is($audit));
        $this->assertTrue($audit->lead->is($lead));
        $this->assertTrue($lead->activities->contains($activity));
    }

    public function test_case_studies_can_attach_services(): void
    {
        $industry = Industry::factory()->create();
        $caseStudy = CaseStudy::factory()->for($industry)->create(['is_demo' => true]);
        $service = Service::factory()->create();

        $caseStudy->services()->attach($service);

        $this->assertTrue($caseStudy->services->contains($service));
        $this->assertTrue($caseStudy->is_demo);
    }

    public function test_growth_plans_use_uuids(): void
    {
        $plan = GrowthPlan::factory()->create();

        $this->assertNotEmpty($plan->id);
        $this->assertSame(36, strlen($plan->id));
    }

    public function test_only_admins_can_open_the_filament_panel(): void
    {
        $admin = User::factory()->admin()->create();
        $member = User::factory()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk();

        $this->actingAs($member)
            ->get('/admin')
            ->assertForbidden();
    }
}
