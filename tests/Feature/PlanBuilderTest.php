<?php

namespace Tests\Feature;

use App\Enums\AuditStatus;
use App\Enums\BudgetRange;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Enums\GrowthPlanPhase;
use App\Models\Audit;
use App\Models\GrowthPlan;
use App\Models\Service;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PlanBuilderTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([ServiceSeeder::class]);
    }

    public function test_the_plan_builder_renders(): void
    {
        $this->get(route('plan.create'))
            ->assertOk()
            ->assertSee('Build the growth path.', false)
            ->assertSee('Website Development', false)
            ->assertSee('Ranges are labels, not published prices.', false)
            ->assertSee("What's the one outcome that matters?", false)
            ->assertSee('data-plan-step', false)
            ->assertSee('Generate recommended plan', false)
            ->assertSee('x-data="planBuilder"', false)
            ->assertSee('control-check', false)
            ->assertSee('Website, ads, social', false)
            ->assertDontSee('this.advanceTimer = window.setTimeout', false);
    }

    public function test_generating_a_plan_never_invents_pricing(): void
    {
        $service = Service::query()->where('slug', 'website-development')->firstOrFail();

        $response = $this->post(route('plan.store'), [
            'goal' => BusinessGoal::MoreLeads->value,
            'business_stage' => BusinessStage::OnlineNotGrowing->value,
            'budget_range' => BudgetRange::Growth->value,
            'timeline' => '90_days',
            'digital_presence' => 'Brochure site, no ads.',
            'services' => [$service->id],
        ]);

        $plan = GrowthPlan::query()->latest('id')->first();
        $this->assertNotNull($plan);
        $response->assertRedirect(route('plan.show', $plan));

        $show = $this->get(route('plan.show', $plan));
        $show->assertOk();
        $show->assertSee('Your plan requires a custom strategy.', false);
        $show->assertSee('Pricing is not published as a package.', false);
        $show->assertSee('Website Development', false);
        $show->assertSee(GrowthPlanPhase::Foundation->headline(), false);
        $show->assertSee(GrowthPlanPhase::Acquisition->headline(), false);
        $show->assertSee('90 days', false);
        $show->assertDontSee('$99', false);
        $show->assertDontSee('USD', false);
        $show->assertDontSee('/month', false);

        $this->assertTrue($plan->custom_strategy_required);
        $this->assertNull($plan->items()->whereNotNull('title')->where('title', 'like', '%$%')->first());
    }

    public function test_digital_presence_near_the_validation_maximum_is_stored(): void
    {
        $presence = str_repeat('a', 2000);

        $response = $this->post(route('plan.store'), [
            'goal' => BusinessGoal::MoreLeads->value,
            'business_stage' => BusinessStage::OnlineNotGrowing->value,
            'budget_range' => BudgetRange::Growth->value,
            'timeline' => '90_days',
            'digital_presence' => $presence,
        ]);

        $plan = GrowthPlan::query()->latest('id')->first();

        $this->assertNotNull($plan);
        $response->assertRedirect(route('plan.show', $plan));
        $this->assertSame(2000, mb_strlen((string) $plan->digital_presence));
        $this->assertSame($presence, $plan->digital_presence);
    }

    public function test_a_completed_session_audit_is_offered_on_the_plan_builder(): void
    {
        $audit = Audit::factory()->create([
            'status' => AuditStatus::Completed,
            'overall_score' => 62,
        ]);

        $this->withAuditSession($audit)
            ->get(route('plan.create'))
            ->assertOk()
            ->assertSee('62/100', false);

        $this->withAuditSession($audit)->post(route('plan.store'), [
            'goal' => BusinessGoal::MoreLeads->value,
            'business_stage' => BusinessStage::OnlineNotGrowing->value,
            'budget_range' => BudgetRange::Growth->value,
            'timeline' => '90_days',
        ]);

        $plan = GrowthPlan::query()->latest('id')->first();

        $this->assertNotNull($plan);
        $this->assertSame($audit->id, $plan->audit_id);
    }

    public function test_an_incomplete_session_audit_is_ignored_by_the_plan_builder(): void
    {
        $audit = Audit::factory()->create();

        $this->withAuditSession($audit)
            ->get(route('plan.create'))
            ->assertOk()
            ->assertDontSee('latest audit score', false);
    }
}
