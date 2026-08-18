<?php

namespace App\Services\Growth;

use App\Enums\AuditStatus;
use App\Enums\ScoreLabel;
use App\Models\Audit;
use App\Models\AuditCategory;
use App\Models\AuditQuestion;
use App\Models\AuditResponse;
use Illuminate\Support\Collection;

class GrowthScoreService
{
    public function __construct(private QuestionFlowService $flow) {}

    public function labelForScore(float $score): ScoreLabel
    {
        return ScoreLabel::fromScore($score);
    }

    public function applyLabel(Audit $audit): Audit
    {
        if ($audit->overall_score === null) {
            return $audit;
        }

        $audit->score_label = $this->labelForScore((float) $audit->overall_score);
        $audit->save();

        return $audit;
    }

    public function complete(Audit $audit): Audit
    {
        $result = $this->calculate($audit);

        $audit->forceFill([
            'category_scores' => $result['categories'],
            'overall_score' => $result['overall'],
            'confidence_score' => $result['confidence'],
            'score_label' => $this->labelForScore($result['overall']),
            'status' => AuditStatus::Completed,
            'completed_at' => now(),
        ])->save();

        return $audit->refresh();
    }

    /**
     * @return array{overall: float, confidence: float, categories: array<string, float>}
     */
    public function calculate(Audit $audit): array
    {
        $audit->loadMissing(['responses.option', 'responses.question.category', 'industry']);

        $weights = $this->categoryWeights($audit);
        $visible = $this->flow->visibleQuestions($audit);
        $responses = $this->flow->responsesByQuestionId($audit);

        $categoryTotals = [];

        foreach ($visible as $question) {
            $response = $responses->get($question->id);
            $slug = $question->category?->slug;

            if ($slug === null || $response?->option === null) {
                continue;
            }

            $weight = (float) $question->weight;
            $categoryTotals[$slug]['score'] = ($categoryTotals[$slug]['score'] ?? 0) + ((float) $response->option->score * $weight);
            $categoryTotals[$slug]['weight'] = ($categoryTotals[$slug]['weight'] ?? 0) + $weight;
        }

        $categoryScores = [];
        $overall = 0.0;
        $usedWeight = 0.0;

        foreach ($weights as $slug => $categoryWeight) {
            if (! isset($categoryTotals[$slug]) || $categoryTotals[$slug]['weight'] <= 0) {
                continue;
            }

            $score = round($categoryTotals[$slug]['score'] / $categoryTotals[$slug]['weight'], 2);
            $categoryScores[$slug] = $score;
            $overall += $score * $categoryWeight;
            $usedWeight += $categoryWeight;
        }

        $overallScore = $usedWeight > 0 ? round($overall / $usedWeight, 2) : 0.0;

        return [
            'overall' => $overallScore,
            'confidence' => $this->confidence($audit, $visible, $responses),
            'categories' => $categoryScores,
        ];
    }

    /**
     * @return array<string, float>
     */
    public function categoryWeights(Audit $audit): array
    {
        $weights = AuditCategory::query()
            ->active()
            ->ordered()
            ->get()
            ->mapWithKeys(fn (AuditCategory $category): array => [
                $category->slug => (float) $category->weight,
            ])
            ->all();

        foreach ($audit->industry?->weight_overrides ?? [] as $slug => $weight) {
            if (array_key_exists($slug, $weights)) {
                $weights[$slug] = (float) $weight;
            }
        }

        $sum = array_sum($weights);

        if ($sum <= 0) {
            return $weights;
        }

        return collect($weights)
            ->map(fn (float $weight): float => round(($weight / $sum) * 100, 2))
            ->all();
    }

    /**
     * @param  Collection<int, AuditQuestion>  $visible
     * @param  Collection<int, AuditResponse>  $responses
     */
    private function confidence(Audit $audit, Collection $visible, Collection $responses): float
    {
        $config = config('audit.confidence');
        $score = (float) $config['base'];
        $answered = 0;
        $uncertain = 0;

        foreach ($visible as $question) {
            $response = $responses->get($question->id);

            if ($response?->option === null) {
                $score -= (float) $config['skipped_penalty'];

                continue;
            }

            $answered++;
            $score += (float) $config['per_answered_question'];
            $score += (float) $response->option->confidence_modifier;

            if (in_array($response->option->value, ['unsure', 'partial'], true)) {
                $uncertain++;
            }
        }

        $score -= $uncertain * (float) $config['uncertain_penalty'];

        if ($answered === $visible->count() && $audit->industry_id && $audit->business_stage && $audit->goal) {
            $score += (float) $config['complete_bonus'];
        }

        return round(max((float) $config['min'], min((float) $config['max'], $score)), 2);
    }
}
