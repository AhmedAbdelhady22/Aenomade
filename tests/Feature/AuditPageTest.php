<?php

namespace Tests\Feature;

use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Livewire\GrowthAudit;
use App\Models\Audit;
use App\Services\Growth\GrowthAuditService;
use Database\Seeders\AuditCategorySeeder;
use Database\Seeders\AuditQuestionSeeder;
use Database\Seeders\IndustrySeeder;
use Database\Seeders\RecommendationSeeder;
use Database\Seeders\ServiceSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AuditPageTest extends TestCase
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

    public function test_the_audit_landing_page_renders_without_requiring_email(): void
    {
        $this->get(route('audit.create'))
            ->assertOk()
            ->assertSee('HOW STRONG IS YOUR', false)
            ->assertSee('DIGITAL PRESENCE?', false)
            ->assertSee('Start my audit', false)
            ->assertDontSee('type="email"', false);
    }

    public function test_starting_an_audit_creates_a_record_and_opens_the_wizard(): void
    {
        $response = $this->post(route('audit.store'));

        $audit = Audit::query()->latest('id')->first();

        $this->assertNotNull($audit);
        $response->assertRedirect(route('audit.show', $audit));
        $this->assertNotNull($audit->ip_hash);

        $this->get(route('audit.show', $audit))
            ->assertOk()
            ->assertSee('What kind of business is this?', false);
    }

    public function test_the_wizard_can_complete_an_audit(): void
    {
        $audits = app(GrowthAuditService::class);
        $audit = $audits->start();
        $this->withAuditSession($audit);

        $component = Livewire::test(GrowthAudit::class, ['audit' => $audit])
            ->call('chooseIndustry', 'professional-services')
            ->call('chooseStage', BusinessStage::OnlineNotGrowing->value)
            ->call('chooseGoal', BusinessGoal::MoreLeads->value)
            ->assertSet('screen', 'question');

        while ($component->get('screen') === 'question') {
            $question = $audits->nextQuestion($audit->refresh());
            $this->assertNotNull($question);
            $option = $question->options()->where('value', 'working')->first()
                ?? $question->options()->where('value', 'yes')->firstOrFail();

            $component
                ->call('selectOption', $option->id)
                ->call('submitAnswer');
        }

        $audit->refresh();
        $component->assertRedirect(route('audit.results', $audit));
        $this->assertNotNull($audit->overall_score);

        $this->withAuditSession($audit)->get(route('audit.results', $audit))
            ->assertOk()
            ->assertSee('YOUR DIGITAL GROWTH SCORE', false);
    }
}
