<?php

namespace App\Enums;

enum ScoreLabel: string
{
    case NeedsAttention = 'needs_attention';
    case GrowthOpportunity = 'growth_opportunity';
    case StrongFoundation = 'strong_foundation';
    case GrowthReady = 'growth_ready';

    public static function fromScore(float $score): self
    {
        return match (true) {
            $score >= 85 => self::GrowthReady,
            $score >= 70 => self::StrongFoundation,
            $score >= 40 => self::GrowthOpportunity,
            default => self::NeedsAttention,
        };
    }

    public function headline(): string
    {
        return match ($this) {
            self::NeedsAttention => 'Needs Attention',
            self::GrowthOpportunity => 'Growth Opportunity',
            self::StrongFoundation => 'Strong Foundation',
            self::GrowthReady => 'Growth Ready',
        };
    }
}
