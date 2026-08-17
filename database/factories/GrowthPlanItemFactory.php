<?php

namespace Database\Factories;

use App\Enums\GrowthPlanPhase;
use App\Models\GrowthPlan;
use App\Models\GrowthPlanItem;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GrowthPlanItem>
 */
class GrowthPlanItemFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'growth_plan_id' => GrowthPlan::factory(),
            'phase' => GrowthPlanPhase::Foundation,
            'title' => fake()->sentence(4),
            'description' => fake()->sentence(),
            'sort_order' => 0,
        ];
    }
}
