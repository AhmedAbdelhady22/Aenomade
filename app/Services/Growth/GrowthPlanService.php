<?php

namespace App\Services\Growth;

use App\Models\Audit;
use App\Models\GrowthPlan;
use App\Models\Lead;

class GrowthPlanService
{
    /**
     * Personalized plan generation is implemented in Phase 6.
     * Pricing is never invented; custom strategy remains the default.
     */
    public function draft(?Audit $audit = null, ?Lead $lead = null): GrowthPlan
    {
        return GrowthPlan::query()->create([
            'audit_id' => $audit?->id,
            'lead_id' => $lead?->id,
            'title' => 'Growth plan',
            'summary' => 'Your plan requires a custom strategy.',
            'custom_strategy_required' => true,
        ]);
    }
}
