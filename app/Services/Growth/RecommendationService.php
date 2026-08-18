<?php

namespace App\Services\Growth;

use App\Enums\BusinessGoal;
use App\Enums\BusinessStage;
use App\Models\Audit;
use App\Models\Recommendation;
use Illuminate\Support\Collection;

class RecommendationService
{
    public function __construct(private GrowthScoreService $scores) {}

    /**
     * Highest-impact opportunities for this audit. Never dumps the full catalog.
     *
     * @return Collection<int, array<string, mixed>>
     */
    public function forAudit(Audit $audit): Collection
    {
        $scores = $audit->category_scores ?? $this->scores->calculate($audit)['categories'];

        return Recommendation::query()
            ->active()
            ->with(['category', 'service'])
            ->ordered()
            ->get()
            ->map(function (Recommendation $recommendation) use ($audit, $scores): ?array {
                $slug = $recommendation->category?->slug;

                if ($slug === null || ! array_key_exists($slug, $scores)) {
                    return null;
                }

                $categoryScore = (float) $scores[$slug];

                if ($categoryScore < (float) $recommendation->min_score || $categoryScore > (float) $recommendation->max_score) {
                    return null;
                }

                return [
                    'recommendation' => $recommendation,
                    'category_score' => $categoryScore,
                    'priority' => $this->priority($recommendation, $categoryScore, $audit),
                ];
            })
            ->filter()
            ->sortByDesc('priority')
            ->take(3)
            ->values();
    }

    private function priority(Recommendation $recommendation, float $categoryScore, Audit $audit): float
    {
        $gap = max(0, 100 - $categoryScore) / 100;
        $impact = $recommendation->impact / 10;
        $urgency = $recommendation->urgency / 10;
        $ease = (10 - $recommendation->effort) / 10;

        $priority = ($impact * 40) + ($urgency * 25) + ($ease * 10) + ($gap * 20);
        $priority += $this->stageBoost($audit->business_stage, $recommendation);
        $priority += $this->goalBoost($audit->goal, $recommendation);

        return round($priority, 2);
    }

    private function stageBoost(?BusinessStage $stage, Recommendation $recommendation): float
    {
        $slug = $recommendation->category?->slug;

        return match ($stage) {
            BusinessStage::JustStarting, BusinessStage::ExistingOffline => $slug === 'digital-foundation' ? 8 : 0,
            BusinessStage::OnlineNotGrowing => in_array($slug, ['acquisition', 'conversion'], true) ? 6 : 0,
            BusinessStage::Scaling => $slug === 'retention-optimization' ? 5 : 0,
            default => 0,
        };
    }

    private function goalBoost(?BusinessGoal $goal, Recommendation $recommendation): float
    {
        $slug = $recommendation->category?->slug;

        return match ($goal) {
            BusinessGoal::FirstCustomers, BusinessGoal::LaunchBusiness => $slug === 'digital-foundation' ? 6 : 0,
            BusinessGoal::MoreLeads => $slug === 'conversion' ? 6 : 0,
            BusinessGoal::IncreaseSales => $slug === 'acquisition' ? 5 : 0,
            BusinessGoal::BuildPresence => $slug === 'discoverability' ? 5 : 0,
            BusinessGoal::Scale => $slug === 'retention-optimization' ? 5 : 0,
            default => 0,
        };
    }
}
