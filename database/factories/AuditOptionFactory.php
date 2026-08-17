<?php

namespace Database\Factories;

use App\Models\AuditOption;
use App\Models\AuditQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AuditOption>
 */
class AuditOptionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $label = fake()->words(3, true);

        return [
            'audit_question_id' => AuditQuestion::factory(),
            'label' => Str::headline($label),
            'value' => Str::slug($label),
            'score' => fake()->numberBetween(0, 100),
            'confidence_modifier' => 0,
            'skip_category' => false,
            'sort_order' => 0,
        ];
    }
}
