<?php

namespace App\Services\Growth;

use App\Enums\ScoreLabel;
use App\Models\Audit;

class GrowthScoreService
{
    /**
     * Deterministic scoring is implemented in Phase 5.
     * This method only maps an already-calculated score to a label.
     */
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
}
