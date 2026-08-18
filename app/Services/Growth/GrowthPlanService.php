<?php

namespace App\Services\Growth;

use App\Enums\GrowthPlanPhase;
use App\Enums\GrowthPlanStatus;
use App\Enums\LeadActivityType;
use App\Models\Audit;
use App\Models\GrowthPlan;
use App\Models\GrowthPlanItem;
use App\Models\Lead;
use App\Models\LeadActivity;
use App\Models\Recommendation;
use App\Models\Service;
use Illuminate\Support\Facades\DB;

class GrowthPlanService
{
    public function __construct(
        private RecommendationService $recommendations,
        private AuditDiagnosisService $diagnosis,
    ) {}

    /**
     * Personalized plan from a completed audit. Pricing is never invented.
     */
    public function fromAudit(Audit $audit, Lead $lead): GrowthPlan
    {
        $existing = GrowthPlan::query()
            ->where('audit_id', $audit->id)
            ->where('lead_id', $lead->id)
            ->with(['items.service'])
            ->first();

        if ($existing !== null) {
            return $existing;
        }

        return DB::transaction(function () use ($audit, $lead): GrowthPlan {
            $ranked = $this->recommendations->forAudit($audit);
            $diagnosis = $this->diagnosis->for($audit);

            $plan = GrowthPlan::query()->create([
                'audit_id' => $audit->id,
                'lead_id' => $lead->id,
                'title' => 'Growth plan',
                'summary' => $this->summaryFromAudit($diagnosis),
                'status' => GrowthPlanStatus::Generated,
                'budget_range' => $lead->budget_range,
                'custom_strategy_required' => true,
            ]);

            $order = 1;

            foreach ($ranked as $item) {
                /** @var Recommendation $recommendation */
                $recommendation = $item['recommendation'];

                GrowthPlanItem::query()->create([
                    'growth_plan_id' => $plan->id,
                    'service_id' => $recommendation->service_id,
                    'recommendation_id' => $recommendation->id,
                    'phase' => $this->phaseForCategory($recommendation->category?->slug),
                    'title' => $recommendation->title,
                    'description' => $recommendation->summary,
                    'sort_order' => $order++,
                ]);
            }

            $this->fillMissingPhases($plan, $order);

            LeadActivity::query()->create([
                'lead_id' => $lead->id,
                'type' => LeadActivityType::PlanCreated,
                'body' => 'Growth plan generated from the audit.',
            ]);

            return $plan->load(['items.service']);
        });
    }

    /**
     * Plan from the public builder. Never invents pricing.
     *
     * @param  array<string, mixed>  $data
     */
    public function fromBuilder(array $data, ?Audit $audit = null): GrowthPlan
    {
        return DB::transaction(function () use ($data, $audit): GrowthPlan {
            $timelines = config('plan.timelines');
            $timelineKey = $data['timeline'] ?? null;

            $plan = GrowthPlan::query()->create([
                'audit_id' => $audit?->id,
                'title' => 'Growth plan',
                'summary' => config('plan.custom_strategy'),
                'status' => GrowthPlanStatus::Generated,
                'budget_range' => $data['budget_range'] ?? null,
                'timeline' => is_string($timelineKey) ? ($timelines[$timelineKey] ?? $timelineKey) : null,
                'digital_presence' => $data['digital_presence'] ?? null,
                'custom_strategy_required' => true,
            ]);

            $serviceIds = collect($data['services'] ?? [])->filter()->map(fn ($id): int => (int) $id);
            $services = Service::query()
                ->active()
                ->with('category')
                ->whereIn('id', $serviceIds)
                ->ordered()
                ->get();

            $order = 1;

            foreach ($services as $service) {
                GrowthPlanItem::query()->create([
                    'growth_plan_id' => $plan->id,
                    'service_id' => $service->id,
                    'phase' => $this->phaseForServiceCategory($service->category?->slug),
                    'title' => $service->name,
                    'description' => $service->short_description,
                    'sort_order' => $order++,
                ]);
            }

            $this->fillMissingPhases($plan, $order);

            return $plan->load(['items.service']);
        });
    }

    /**
     * @deprecated Use fromAudit() or fromBuilder(). Kept for callers that still draft a stub.
     */
    public function draft(?Audit $audit = null, ?Lead $lead = null): GrowthPlan
    {
        return GrowthPlan::query()->create([
            'audit_id' => $audit?->id,
            'lead_id' => $lead?->id,
            'title' => 'Growth plan',
            'summary' => config('plan.custom_strategy'),
            'custom_strategy_required' => true,
        ]);
    }

    /**
     * @param  array{opportunity: array{name: string}}  $diagnosis
     */
    private function summaryFromAudit(array $diagnosis): string
    {
        $opportunity = $diagnosis['opportunity']['name'] ?? 'the largest gap';

        return 'Based on this audit, the highest-impact path starts with '.$opportunity.'. '.config('plan.custom_strategy');
    }

    private function fillMissingPhases(GrowthPlan $plan, int $order): void
    {
        $plan->load('items');
        $present = $plan->items->pluck('phase')->filter();

        foreach (GrowthPlanPhase::cases() as $phase) {
            if ($present->contains($phase)) {
                continue;
            }

            $copy = config('plan.phase_copy.'.$phase->value);

            GrowthPlanItem::query()->create([
                'growth_plan_id' => $plan->id,
                'phase' => $phase,
                'title' => $copy['title'] ?? $phase->label(),
                'description' => $copy['description'] ?? '',
                'sort_order' => $order++,
            ]);
        }
    }

    private function phaseForCategory(?string $slug): GrowthPlanPhase
    {
        return match ($slug) {
            'digital-foundation', 'brand-trust' => GrowthPlanPhase::Foundation,
            'discoverability', 'acquisition' => GrowthPlanPhase::Acquisition,
            'conversion' => GrowthPlanPhase::Conversion,
            'retention-optimization' => GrowthPlanPhase::Optimization,
            default => GrowthPlanPhase::Foundation,
        };
    }

    private function phaseForServiceCategory(?string $slug): GrowthPlanPhase
    {
        return match ($slug) {
            'build' => GrowthPlanPhase::Foundation,
            'attract' => GrowthPlanPhase::Acquisition,
            'convert' => GrowthPlanPhase::Conversion,
            'grow' => GrowthPlanPhase::Optimization,
            default => GrowthPlanPhase::Foundation,
        };
    }
}
