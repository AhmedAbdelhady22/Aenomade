<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAuditLeadRequest;
use App\Models\Audit;
use App\Services\Growth\AuditDiagnosisService;
use App\Services\Growth\GrowthAuditService;
use App\Services\Growth\GrowthPlanService;
use App\Services\Growth\RecommendationService;
use App\Services\Leads\ContactLeadService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use App\Support\GrowthSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AuditController extends Controller
{
    public function create(SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.audit.create', [
            'brand' => $brand,
            'seo' => $seo->auditCreate($brand),
        ]);
    }

    public function store(Request $request, GrowthAuditService $audits): RedirectResponse
    {
        $audit = $audits->start([
            'ip_hash' => $audits->hashIp($request->ip()),
            'user_agent' => mb_substr((string) $request->userAgent(), 0, 255),
        ]);

        GrowthSession::bindAudit($request, $audit);

        return redirect()
            ->route('audit.show', $audit)
            ->with('analytics_events', [
                ['event' => 'audit_started'],
            ]);
    }

    public function show(Request $request, Audit $audit, SeoBuilder $seo, Brand $brand): View|RedirectResponse
    {
        abort_unless(GrowthSession::ownsAudit($request, $audit), 404);

        if ($audit->isComplete()) {
            return redirect()->route('audit.results', $audit);
        }

        return view('pages.audit.show', [
            'brand' => $brand,
            'seo' => $seo->auditShow($brand),
            'audit' => $audit,
        ]);
    }

    public function results(
        Request $request,
        Audit $audit,
        SeoBuilder $seo,
        Brand $brand,
        AuditDiagnosisService $diagnosis,
        RecommendationService $recommendations,
    ): View {
        abort_unless(GrowthSession::ownsAudit($request, $audit), 404);
        abort_unless($audit->isComplete(), 404);

        $audit->load(['industry', 'lead', 'growthPlans.items.service']);
        $unlocked = $audit->hasFullReport();

        return view('pages.audit.results', [
            'brand' => $brand,
            'seo' => $seo->auditResults($brand),
            'audit' => $audit,
            'diagnosis' => $diagnosis->for($audit),
            'recommendations' => $unlocked ? $recommendations->forAudit($audit) : collect(),
            'plan' => $unlocked ? $audit->growthPlans->first() : null,
            'unlocked' => $unlocked,
        ]);
    }

    public function capture(
        StoreAuditLeadRequest $request,
        Audit $audit,
        ContactLeadService $leads,
        GrowthPlanService $plans,
    ): RedirectResponse {
        abort_unless(GrowthSession::ownsAudit($request, $audit), 404);
        abort_unless($audit->isComplete(), 404);

        $lead = $leads->captureFromAudit($audit->load('lead'), $request->validated());
        $plans->fromAudit($audit->fresh(), $lead);

        return redirect()
            ->route('audit.results', $audit)
            ->with('status', 'Full growth plan unlocked.');
    }
}
