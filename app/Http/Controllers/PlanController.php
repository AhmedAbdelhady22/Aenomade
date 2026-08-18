<?php

namespace App\Http\Controllers;

use App\Enums\BudgetRange;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Http\Requests\StorePlanRequest;
use App\Models\Audit;
use App\Models\GrowthPlan;
use App\Models\ServiceCategory;
use App\Services\Growth\GrowthPlanService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use App\Support\GrowthSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function create(Request $request, SeoBuilder $seo, Brand $brand): View
    {
        $categories = ServiceCategory::query()
            ->active()
            ->ordered()
            ->with(['services' => fn ($query) => $query->active()->ordered()])
            ->get();

        return view('pages.plan.create', [
            'brand' => $brand,
            'seo' => $seo->planCreate($brand),
            'categories' => $categories,
            'goals' => BusinessGoal::cases(),
            'stages' => BusinessStage::cases(),
            'budgets' => BudgetRange::cases(),
            'timelines' => config('plan.timelines'),
            'audit' => $this->sessionAudit($request),
        ]);
    }

    public function store(StorePlanRequest $request, GrowthPlanService $plans): RedirectResponse
    {
        $plan = $plans->fromBuilder($request->validated(), $this->sessionAudit($request));

        GrowthSession::bindPlan($request, $plan);

        return redirect()->route('plan.show', $plan);
    }

    public function show(Request $request, GrowthPlan $growthPlan, SeoBuilder $seo, Brand $brand): View
    {
        abort_unless(GrowthSession::ownsPlan($request, $growthPlan), 404);

        $growthPlan->load(['items.service', 'audit']);

        return view('pages.plan.show', [
            'brand' => $brand,
            'seo' => $seo->planShow($brand, (string) $growthPlan->id),
            'plan' => $growthPlan,
        ]);
    }

    private function sessionAudit(Request $request): ?Audit
    {
        $id = $request->session()->get('current_audit_id');

        if (! is_string($id) || $id === '') {
            return null;
        }

        $audit = Audit::query()->find($id);

        return $audit?->isComplete() ? $audit : null;
    }
}
