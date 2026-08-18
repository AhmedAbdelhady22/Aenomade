<?php

namespace App\Http\Controllers;

use App\Enums\BudgetRange;
use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Http\Requests\StorePlanRequest;
use App\Models\GrowthPlan;
use App\Services\Content\HomePageService;
use App\Services\Growth\GrowthPlanService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use App\Support\GrowthSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PlanController extends Controller
{
    public function create(Request $request, SeoBuilder $seo, Brand $brand, HomePageService $home): View
    {
        return view('pages.plan.create', [
            'brand' => $brand,
            'seo' => $seo->planCreate($brand),
            'categories' => $home->categories(),
            'goals' => BusinessGoal::cases(),
            'stages' => BusinessStage::cases(),
            'budgets' => BudgetRange::cases(),
            'timelines' => config('plan.timelines'),
            'audit' => GrowthSession::completedAudit($request),
        ]);
    }

    public function store(StorePlanRequest $request, GrowthPlanService $plans): RedirectResponse
    {
        $plan = $plans->fromBuilder($request->validated(), GrowthSession::completedAudit($request));

        GrowthSession::bindPlan($request, $plan);

        return redirect()->route('plan.show', $plan);
    }

    public function show(Request $request, GrowthPlan $growthPlan, SeoBuilder $seo, Brand $brand): View
    {
        GrowthSession::authorizePlan($request, $growthPlan);

        $growthPlan->load(['items.service', 'audit']);

        return view('pages.plan.show', [
            'brand' => $brand,
            'seo' => $seo->planShow($brand, (string) $growthPlan->id),
            'plan' => $growthPlan,
        ]);
    }
}
