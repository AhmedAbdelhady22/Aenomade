<?php

namespace App\Support;

use App\Models\Audit;
use App\Models\GrowthPlan;
use Illuminate\Http\Request;

final class GrowthSession
{
    public static function bindAudit(Request $request, Audit $audit): void
    {
        $request->session()->put('current_audit_id', $audit->id);
    }

    public static function bindPlan(Request $request, GrowthPlan $plan): void
    {
        $request->session()->put('current_plan_id', $plan->id);
    }

    public static function ownsAudit(Request $request, Audit $audit): bool
    {
        return $request->session()->get('current_audit_id') === $audit->id;
    }

    public static function ownsPlan(Request $request, GrowthPlan $plan): bool
    {
        return $request->session()->get('current_plan_id') === $plan->id;
    }
}
