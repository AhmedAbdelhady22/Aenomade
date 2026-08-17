<?php

namespace Tests\Unit;

use App\Enums\ScoreLabel;
use PHPUnit\Framework\TestCase;

class ScoreLabelTest extends TestCase
{
    public function test_it_maps_score_bands_deterministically(): void
    {
        $this->assertSame(ScoreLabel::NeedsAttention, ScoreLabel::fromScore(0));
        $this->assertSame(ScoreLabel::NeedsAttention, ScoreLabel::fromScore(39));
        $this->assertSame(ScoreLabel::GrowthOpportunity, ScoreLabel::fromScore(40));
        $this->assertSame(ScoreLabel::StrongFoundation, ScoreLabel::fromScore(70));
        $this->assertSame(ScoreLabel::GrowthReady, ScoreLabel::fromScore(85));
        $this->assertSame(ScoreLabel::GrowthReady, ScoreLabel::fromScore(100));
    }
}
