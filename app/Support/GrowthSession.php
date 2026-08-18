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
        return self::sessionValue($request, 'current_audit_id') === $audit->id;
    }

    public static function ownsPlan(Request $request, GrowthPlan $plan): bool
    {
        return self::sessionValue($request, 'current_plan_id') === $plan->id;
    }

    public static function authorizeAudit(Request $request, Audit $audit): void
    {
        abort_unless(self::ownsAudit($request, $audit), 404);
    }

    public static function authorizePlan(Request $request, GrowthPlan $plan): void
    {
        abort_unless(self::ownsPlan($request, $plan), 404);
    }

    public static function completedAudit(Request $request): ?Audit
    {
        $id = self::sessionValue($request, 'current_audit_id');

        if (! is_string($id) || $id === '') {
            return null;
        }

        $audit = Audit::query()->find($id);

        return $audit?->isComplete() ? $audit : null;
    }

    private static function sessionValue(Request $request, string $key): mixed
    {
        if ($request->hasSession()) {
            return $request->session()->get($key);
        }

        return session($key);
    }
}
