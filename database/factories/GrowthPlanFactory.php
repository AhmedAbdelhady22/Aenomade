<?php

namespace Database\Factories;

use App\Enums\GrowthPlanStatus;
use App\Models\GrowthPlan;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<GrowthPlan>
 */
class GrowthPlanFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'title' => 'Growth plan',
            'summary' => 'Your plan requires a custom strategy.',
            'status' => GrowthPlanStatus::Draft,
            'custom_strategy_required' => true,
        ];
    }
}
