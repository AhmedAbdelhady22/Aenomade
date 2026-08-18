<?php

namespace Tests\Feature;

use App\Enums\LeadActivityType;
use App\Enums\LeadStatus;
use App\Filament\Resources\Audits\Pages\ListAudits;
use App\Filament\Resources\GrowthPlans\GrowthPlanResource;
use App\Filament\Resources\GrowthPlans\Pages\ListGrowthPlans;
use App\Filament\Resources\Leads\LeadResource;
use App\Filament\Resources\Leads\Pages\EditLead;
use App\Filament\Resources\Leads\Pages\ListLeads;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\User;
use Database\Seeders\IndustrySeeder;
use Filament\Facades\Filament;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class FilamentAdminTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admins_can_open_crm_resource_index_pages(): void
    {
        $admin = User::factory()->admin()->create();

        Filament::auth()->login($admin);
        $this->actingAs($admin);

        Livewire::test(ListLeads::class)->assertSuccessful();
        Livewire::test(ListAudits::class)->assertSuccessful();
        Livewire::test(ListGrowthPlans::class)->assertSuccessful();
    }

    public function test_non_admins_are_denied_crm_resource_access(): void
    {
        $member = User::factory()->create();

        Filament::auth()->login($member);

        $this->assertFalse(LeadResource::canViewAny());
        $this->assertFalse(GrowthPlanResource::canViewAny());
    }

    public function test_lead_policy_allows_admins_and_denies_members(): void
    {
        $admin = User::factory()->admin()->create();
        $member = User::factory()->create();
        $lead = Lead::factory()->create();

        $this->assertTrue($admin->can('viewAny', Lead::class));
        $this->assertTrue($admin->can('view', $lead));
        $this->assertTrue($admin->can('update', $lead));
        $this->assertTrue($admin->can('delete', $lead));

        $this->assertFalse($member->can('viewAny', Lead::class));
        $this->assertFalse($member->can('view', $lead));
        $this->assertFalse($member->can('update', $lead));
        $this->assertFalse($member->can('delete', $lead));
    }

    public function test_updating_lead_status_logs_an_activity(): void
    {
        $this->seed(IndustrySeeder::class);

        $admin = User::factory()->admin()->create();
        $lead = Lead::factory()->create(['status' => LeadStatus::New]);

        Filament::auth()->login($admin);
        $this->actingAs($admin);

        Livewire::test(EditLead::class, ['record' => $lead->getKey()])
            ->fillForm([
                'name' => $lead->name,
                'email' => $lead->email,
                'status' => LeadStatus::Qualified->value,
            ])
            ->call('save')
            ->assertNotified();

        $activity = LeadActivity::query()
            ->where('lead_id', $lead->id)
            ->where('type', LeadActivityType::StatusChanged)
            ->latest('id')
            ->first();

        $this->assertNotNull($activity);
        $this->assertSame($admin->id, $activity->user_id);
        $this->assertStringContainsString('Qualified', $activity->body);
    }
}
