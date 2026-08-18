<?php

namespace Tests\Feature;

use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Models\Audit;
use App\Services\Growth\GrowthAuditService;
use Database\Seeders\AuditCategorySeeder;
use Database\Seeders\AuditQuestionSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\RecommendationSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class SecurityAccessTest extends TestCase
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

    public function test_public_responses_include_security_headers(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
    }

    public function test_audit_results_require_matching_session(): void
    {
        $audit = app(GrowthAuditService::class)->complete(
            $this->seedCompletedAudit(app(GrowthAuditService::class)),
        );

        $this->get(route('audit.results', $audit))->assertNotFound();

        $this->withAuditSession($audit)
            ->get(route('audit.results', $audit))
            ->assertOk();
    }

    public function test_foreign_audit_session_cannot_view_results(): void
    {
        $audit = app(GrowthAuditService::class)->complete(
            $this->seedCompletedAudit(app(GrowthAuditService::class)),
        );
        $other = Audit::factory()->create();

        $this->withAuditSession($other)
            ->get(route('audit.results', $audit))
            ->assertNotFound();
    }

    private function seedCompletedAudit(GrowthAuditService $audits): Audit
    {
        $audit = $audits->start();
        $audits->saveProfile($audit, 'industry', 'professional-services');
        $audits->saveProfile($audit, 'business_stage', BusinessStage::OnlineNotGrowing->value);
        $audits->saveProfile($audit, 'goal', BusinessGoal::MoreLeads->value);

        while ($question = $audits->nextQuestion($audit)) {
            $option = $question->options()->orderBy('score')->firstOrFail();
            $audit = $audits->answer($audit, $question, $option);
        }

        return $audit;
    }
}
