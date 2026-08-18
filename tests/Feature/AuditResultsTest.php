<?php

namespace Tests\Feature;

use App\Enums\AuditStatus;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Models\Audit;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use App\Models\GrowthPlan;
use App\Models\Lead;
use App\Services\Growth\GrowthAuditService;
use Database\Seeders\AuditCategorySeeder;
use Database\Seeders\AuditQuestionSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\RecommendationSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class AuditResultsTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed([
            IndustrySeeder::class,
            ServiceSeeder::class,
            AuditCategorySeeder::class,
            AuditQuestionSeeder::class,
            RecommendationSeeder::class,
        ]);
    }

    public function test_in_progress_audits_cannot_view_results(): void
    {
        $audit = Audit::factory()->create();

        $this->withAuditSession($audit)
            ->get(route('audit.results', $audit))
            ->assertNotFound();
    }

    public function test_completed_audit_shows_the_basic_score_without_email(): void
    {
        $audit = $this->completeWithLowFoundation(app(GrowthAuditService::class));

        $response = $this->withAuditSession($audit)->get(route('audit.results', $audit));

        $response->assertOk();
        $response->assertSee('YOUR DIGITAL GROWTH SCORE', false);
        $response->assertSee((string) (int) $audit->overall_score, false);
        $response->assertSee($audit->score_label?->headline(), false);
        $response->assertSee('GET YOUR FULL GROWTH PLAN', false);
        $response->assertSee('Foundation', false);
        $response->assertDontSee('Strengthen the digital foundation', false);
        $response->assertDontSee('Biggest opportunity', false);
    }

    public function test_lead_capture_unlocks_the_full_report_and_creates_a_plan(): void
    {
        $audit = $this->completeWithLowFoundation(app(GrowthAuditService::class));

        $response = $this->withAuditSession($audit)->post(route('audit.lead', $audit), [
            'name' => 'Alex Rivera',
            'email' => 'alex@example.com',
            'whatsapp' => '+201000000000',
            'company' => 'Rivera Studio',
        ]);

        $response->assertRedirect(route('audit.results', $audit));

        $audit->refresh();
        $this->assertSame(AuditStatus::Captured, $audit->status);

        $lead = Lead::query()->where('audit_id', $audit->id)->first();
        $this->assertNotNull($lead);
        $this->assertSame('audit', $lead->source);
        $this->assertSame('alex@example.com', $lead->email);

        $plan = GrowthPlan::query()->where('audit_id', $audit->id)->first();
        $this->assertNotNull($plan);
        $this->assertTrue($plan->custom_strategy_required);
        $this->assertStringContainsString('custom strategy', $plan->summary);

        $unlocked = $this->withAuditSession($audit)->get(route('audit.results', $audit));
        $unlocked->assertOk();
        $unlocked->assertSee('Biggest opportunity', false);
        $unlocked->assertSee('Strengthen the digital foundation', false);
        $unlocked->assertSee('FOUNDATION', false);
        $unlocked->assertSee('Your plan requires a custom strategy.', false);
        $unlocked->assertDontSee('GET YOUR FULL GROWTH PLAN', false);
    }

    public function test_completed_wizard_redirects_to_results(): void
    {
        $audit = $this->completeWithLowFoundation(app(GrowthAuditService::class));

        $this->withAuditSession($audit)
            ->get(route('audit.show', $audit))
            ->assertRedirect(route('audit.results', $audit));
    }

    private function completeWithLowFoundation(GrowthAuditService $audits): Audit
    {
        $audit = $audits->start();
        $audits->saveProfile($audit, 'industry', 'professional-services');
        $audits->saveProfile($audit, 'business_stage', BusinessStage::OnlineNotGrowing->value);
        $audits->saveProfile($audit, 'goal', BusinessGoal::MoreLeads->value);

        $this->answer($audits, $audit, 'has-website', 'no');

        while ($question = $audits->nextQuestion($audit)) {
            $option = $question->options()->where('value', 'none')->first()
                ?? $question->options()->orderBy('score')->firstOrFail();
            $audit = $audits->answer($audit, $question, $option);
        }

        return $audits->complete($audit);
    }

    private function answer(GrowthAuditService $audits, Audit $audit, string $key, string $value): void
    {
        $question = AuditQuestion::query()->where('key', $key)->firstOrFail();
        $option = AuditOption::query()
            ->where('audit_question_id', $question->id)
            ->where('value', $value)
            ->firstOrFail();

        $audits->answer($audit, $question, $option);
    }
}
