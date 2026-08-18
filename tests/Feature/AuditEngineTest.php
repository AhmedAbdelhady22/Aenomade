<?php

namespace Tests\Feature;

use App\Enums\AuditStatus;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Enums\ScoreLabel;
use App\Models\Audit;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use App\Models\AuditResponse;
use App\Models\ScoringRule;
use App\Services\Growth\GrowthAuditService;
use App\Services\Growth\QuestionFlowService;
use App\Services\Growth\RecommendationService;
use Database\Seeders\AuditCategorySeeder;
use Database\Seeders\AuditQuestionSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\RecommendationSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class AuditEngineTest extends TestCase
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

    public function test_question_catalog_is_loaded_once_per_request(): void
    {
        $flow = app(QuestionFlowService::class);

        DB::enableQueryLog();
        DB::flushQueryLog();

        $first = $flow->catalog();
        $afterFirst = count(DB::getQueryLog());
        $second = $flow->catalog();
        $afterSecond = count(DB::getQueryLog());

        $this->assertTrue($first->isNotEmpty());
        $this->assertSame($first, $second);
        $this->assertGreaterThan(0, $afterFirst);
        $this->assertSame($afterFirst, $afterSecond);
    }

    public function test_website_quality_is_skipped_when_there_is_no_website(): void
    {
        $audits = app(GrowthAuditService::class);
        $audit = $this->profiledAudit($audits);

        $this->answer($audits, $audit, 'has-website', 'no');
        $audit->refresh();

        $visibleKeys = app(QuestionFlowService::class)
            ->visibleQuestions($audit)
            ->pluck('key');

        $this->assertFalse($visibleKeys->contains('website-quality'));
        $this->assertTrue($visibleKeys->contains('analytics'));
        $this->assertSame('analytics', $audits->nextQuestion($audit)?->key);
    }

    public function test_scoring_is_deterministic_and_labeled(): void
    {
        $audits = app(GrowthAuditService::class);
        $first = $this->completeWithLowFoundation($audits);
        $second = $this->completeWithLowFoundation($audits);

        $this->assertSame($first->overall_score, $second->overall_score);
        $this->assertSame($first->category_scores, $second->category_scores);
        $this->assertSame(ScoreLabel::fromScore((float) $first->overall_score), $first->score_label);
        $this->assertSame(AuditStatus::Completed, $first->status);
        $this->assertNotNull($first->confidence_score);
    }

    public function test_scoring_rules_do_not_change_live_scores(): void
    {
        $audits = app(GrowthAuditService::class);
        $baseline = $this->completeWithLowFoundation($audits);

        ScoringRule::factory()->create([
            'score_impact' => 99,
            'is_active' => true,
        ]);

        $withRules = $this->completeWithLowFoundation($audits);

        $this->assertSame($baseline->overall_score, $withRules->overall_score);
        $this->assertSame($baseline->category_scores, $withRules->category_scores);
    }

    public function test_skip_category_does_not_hide_questions(): void
    {
        $audits = app(GrowthAuditService::class);
        $audit = $this->profiledAudit($audits);

        AuditOption::query()
            ->whereHas('question', fn ($query) => $query->where('key', 'has-website'))
            ->where('value', 'yes')
            ->update(['skip_category' => true]);

        $this->answer($audits, $audit, 'has-website', 'yes');

        $visibleKeys = app(QuestionFlowService::class)
            ->visibleQuestions($audit)
            ->pluck('key');

        $this->assertTrue($visibleKeys->contains('website-quality'));
    }

    public function test_contradiction_requires_clarification(): void
    {
        $audits = app(GrowthAuditService::class);
        $audit = $this->profiledAudit($audits);

        $this->answer($audits, $audit, 'has-website', 'no');

        $quality = AuditQuestion::query()->where('key', 'website-quality')->firstOrFail();
        $strong = $quality->options()->where('value', 'strong')->firstOrFail();

        AuditResponse::query()->create([
            'audit_id' => $audit->id,
            'audit_question_id' => $quality->id,
            'audit_option_id' => $strong->id,
            'value_text' => 'strong',
        ]);

        $audit->refresh();
        $conflict = $audits->contradiction($audit);

        $this->assertNotNull($conflict);
        $this->assertSame('has-website', $conflict['when_key']);

        $audits->resolveContradiction($audit, 'has-website');
        $audit->refresh();

        $this->assertNull($audits->contradiction($audit));
        $this->assertFalse(
            AuditResponse::query()
                ->where('audit_id', $audit->id)
                ->where('audit_question_id', $quality->id)
                ->exists()
        );
    }

    public function test_recommendations_prioritize_leaking_categories(): void
    {
        $audits = app(GrowthAuditService::class);
        $audit = $this->completeWithLowFoundation($audits);

        $items = app(RecommendationService::class)->forAudit($audit);

        $this->assertLessThanOrEqual(3, $items->count());
        $this->assertTrue($items->isNotEmpty());
        $this->assertTrue($items->pluck('recommendation.title')->contains('Strengthen the digital foundation'));
    }

    private function profiledAudit(GrowthAuditService $audits): Audit
    {
        $audit = $audits->start();
        $audits->saveProfile($audit, 'industry', 'professional-services');
        $audits->saveProfile($audit, 'business_stage', BusinessStage::OnlineNotGrowing->value);
        $audits->saveProfile($audit, 'goal', BusinessGoal::MoreLeads->value);

        return $audit->refresh();
    }

    private function completeWithLowFoundation(GrowthAuditService $audits): Audit
    {
        $audit = $this->profiledAudit($audits);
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
