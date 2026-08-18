<?php

namespace Tests\Feature;

use App\Enums\QuestionType;
use App\Filament\Resources\AuditQuestions\Pages\CreateAuditQuestion;
use App\Filament\Resources\AuditQuestions\Pages\EditAuditQuestion;
use App\Filament\Resources\Faqs\FaqResource;
use App\Filament\Resources\ScoringRules\ScoringRuleResource;
use App\Filament\Resources\Services\Pages\EditService;
use App\Filament\Resources\Testimonials\TestimonialResource;
use App\Models\AuditCategory;
use App\Models\AuditQuestion;
use App\Models\Service;
use App\Models\User;
use Database\Seeders\ServiceSeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AdminConfigurationTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_scoring_rules_are_not_exposed_in_admin(): void
    {
        $admin = User::factory()->admin()->create();

        Filament::auth()->login($admin);
        $this->actingAs($admin);

        $this->assertFalse(ScoringRuleResource::shouldRegisterNavigation());
        $this->assertFalse(ScoringRuleResource::canViewAny());
    }

    public function test_reserved_content_resources_are_hidden_from_navigation(): void
    {
        $this->loginAdmin();

        $this->assertFalse(FaqResource::shouldRegisterNavigation());
        $this->assertFalse(TestimonialResource::shouldRegisterNavigation());
        $this->assertTrue(FaqResource::canViewAny());
        $this->assertTrue(TestimonialResource::canViewAny());
    }

    public function test_audit_question_key_is_required(): void
    {
        $admin = $this->loginAdmin();
        $category = AuditCategory::factory()->create();

        Livewire::test(CreateAuditQuestion::class)
            ->fillForm($this->questionForm($category, key: null))
            ->call('create')
            ->assertHasFormErrors(['key']);

        $this->assertSame(0, AuditQuestion::query()->count());
        $this->assertNotNull($admin);
    }

    public function test_audit_question_duplicate_key_is_rejected(): void
    {
        $this->loginAdmin();
        $category = AuditCategory::factory()->create();
        AuditQuestion::factory()->create([
            'audit_category_id' => $category->id,
            'key' => 'has-website',
        ]);

        Livewire::test(CreateAuditQuestion::class)
            ->fillForm($this->questionForm($category, key: 'has-website'))
            ->call('create')
            ->assertHasFormErrors(['key']);

        $this->assertSame(1, AuditQuestion::query()->where('key', 'has-website')->count());
    }

    public function test_audit_question_unique_key_is_accepted(): void
    {
        $this->loginAdmin();
        $category = AuditCategory::factory()->create();

        Livewire::test(CreateAuditQuestion::class)
            ->fillForm($this->questionForm($category, key: 'brand-new-key'))
            ->call('create')
            ->assertHasNoFormErrors();

        $this->assertTrue(AuditQuestion::query()->where('key', 'brand-new-key')->exists());
    }

    public function test_editing_an_audit_question_can_keep_its_own_key(): void
    {
        $this->loginAdmin();
        $question = AuditQuestion::factory()->create(['key' => 'analytics']);

        Livewire::test(EditAuditQuestion::class, ['record' => $question->getKey()])
            ->fillForm([
                'key' => 'analytics',
                'question' => $question->question,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $this->assertSame('analytics', $question->fresh()->key);
    }

    public function test_service_array_fields_save_as_lists_and_render_publicly(): void
    {
        $this->seed(ServiceSeeder::class);
        $this->loginAdmin();

        $service = Service::query()->where('slug', 'website-development')->firstOrFail();

        Livewire::test(EditService::class, ['record' => $service->getRouteKey()])
            ->fillForm([
                'name' => $service->name,
                'slug' => $service->slug,
                'short_description' => $service->short_description,
                'description' => $service->description,
                'service_category_id' => $service->service_category_id,
                'deliverables' => ['Strategy', 'Measurement'],
                'process' => ['Discover', 'Build', 'Launch'],
                'featured' => $service->featured,
                'is_active' => true,
                'sort_order' => $service->sort_order,
            ])
            ->call('save')
            ->assertHasNoFormErrors();

        $service->refresh();

        $this->assertSame(['Strategy', 'Measurement'], $service->deliverables);
        $this->assertSame(['Discover', 'Build', 'Launch'], $service->process);

        $this->get(route('services.show', $service))
            ->assertOk()
            ->assertSee('Strategy', false)
            ->assertSee('Measurement', false)
            ->assertSee('Discover', false)
            ->assertSee('Launch', false);
    }

    private function loginAdmin(): User
    {
        $admin = User::factory()->admin()->create();

        Filament::auth()->login($admin);
        $this->actingAs($admin);

        return $admin;
    }

    /**
     * @return array<string, mixed>
     */
    private function questionForm(AuditCategory $category, ?string $key): array
    {
        return [
            'audit_category_id' => $category->id,
            'key' => $key,
            'question' => 'How strong is this channel?',
            'type' => QuestionType::SingleChoice->value,
            'is_required' => true,
            'weight' => 1,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
