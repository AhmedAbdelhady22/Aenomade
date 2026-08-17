<?php

namespace Database\Factories;

use App\Models\ScoringRule;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ScoringRule>
 */
class ScoringRuleFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->sentence(3),
            'conditions' => ['operator' => 'lt', 'score' => 40],
            'score_impact' => 0,
            'is_active' => true,
        ];
    }
}
