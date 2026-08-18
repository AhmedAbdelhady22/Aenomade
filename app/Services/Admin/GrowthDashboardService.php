<?php

namespace App\Services\Admin;

use App\Enums\AuditStatus;
use App\Enums\GrowthPlanStatus;
use App\Enums\LeadStatus;
use App\Models\Audit;
use App\Models\GrowthPlan;
use App\Models\Lead;

class GrowthDashboardService
{
    /**
     * @return array{
     *     new_leads: int,
     *     audits_completed: int,
     *     average_score: float|null,
     *     plans_generated: int,
     *     qualified_leads: int,
     *     won_leads: int
     * }
     */
    public function stats(): array
    {
        $completedAudits = Audit::query()
            ->whereIn('status', [AuditStatus::Completed, AuditStatus::Captured]);

        return [
            'new_leads' => Lead::query()->where('status', LeadStatus::New)->count(),
            'audits_completed' => (clone $completedAudits)->count(),
            'average_score' => (clone $completedAudits)->avg('overall_score'),
            'plans_generated' => GrowthPlan::query()
                ->whereIn('status', [GrowthPlanStatus::Generated, GrowthPlanStatus::Submitted])
                ->count(),
            'qualified_leads' => Lead::query()->where('status', LeadStatus::Qualified)->count(),
            'won_leads' => Lead::query()->where('status', LeadStatus::Won)->count(),
        ];
    }

    /**
     * Funnel counts from stored platform data. Visitors are not tracked in Phase 7.
     *
     * @return list<array{label: string, value: int|null, hint: string|null}>
     */
    public function funnel(): array
    {
        return [
            [
                'label' => 'Visitors',
                'value' => null,
                'hint' => 'Analytics ships in Phase 8',
            ],
            [
                'label' => 'Audit started',
                'value' => Audit::query()->count(),
                'hint' => null,
            ],
            [
                'label' => 'Audit completed',
                'value' => Audit::query()
                    ->whereIn('status', [AuditStatus::Completed, AuditStatus::Captured])
                    ->count(),
                'hint' => null,
            ],
            [
                'label' => 'Plan started',
                'value' => GrowthPlan::query()->count(),
                'hint' => null,
            ],
            [
                'label' => 'Lead',
                'value' => Lead::query()->count(),
                'hint' => null,
            ],
            [
                'label' => 'Qualified',
                'value' => Lead::query()->where('status', LeadStatus::Qualified)->count(),
                'hint' => null,
            ],
            [
                'label' => 'Won',
                'value' => Lead::query()->where('status', LeadStatus::Won)->count(),
                'hint' => null,
            ],
        ];
    }
}
