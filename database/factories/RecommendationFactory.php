<?php

namespace Database\Factories;

use App\Models\Recommendation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Recommendation>
 */
class RecommendationFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => fake()->sentence(6),
            'summary' => fake()->sentence(),
            'body' => fake()->paragraph(),
            'min_score' => 0,
            'max_score' => 40,
            'impact' => 8,
            'urgency' => 7,
            'effort' => 5,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
