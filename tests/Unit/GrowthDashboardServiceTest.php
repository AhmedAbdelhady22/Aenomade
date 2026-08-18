<?php

namespace Tests\Unit;

use App\Enums\AuditStatus;
use App\Enums\GrowthPlanStatus;
use App\Enums\LeadStatus;
use App\Models\Audit;
use App\Models\GrowthPlan;
use App\Models\Lead;
use App\Services\Admin\GrowthDashboardService;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class GrowthDashboardServiceTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_it_returns_dashboard_stats_and_funnel_counts(): void
    {
        Lead::factory()->create(['status' => LeadStatus::New]);
        Lead::factory()->create(['status' => LeadStatus::Qualified]);
        Lead::factory()->create(['status' => LeadStatus::Won]);

        Audit::factory()->create([
            'status' => AuditStatus::Completed,
            'overall_score' => 60,
            'completed_at' => now(),
        ]);

        GrowthPlan::factory()->create(['status' => GrowthPlanStatus::Generated]);

        $service = app(GrowthDashboardService::class);
        $stats = $service->stats();
        $funnel = $service->funnel();

        $this->assertSame(1, $stats['new_leads']);
        $this->assertSame(1, $stats['audits_completed']);
        $this->assertSame(60.0, (float) $stats['average_score']);
        $this->assertSame(1, $stats['plans_generated']);
        $this->assertSame(1, $stats['qualified_leads']);
        $this->assertSame(1, $stats['won_leads']);

        $this->assertSame('Visitors', $funnel[0]['label']);
        $this->assertNull($funnel[0]['value']);
        $this->assertSame(1, $funnel[2]['value']);
        $this->assertSame(3, $funnel[4]['value']);
    }
}
