<?php

namespace Database\Factories;

use App\Enums\QuestionType;
use App\Models\AuditCategory;
use App\Models\AuditQuestion;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<AuditQuestion>
 */
class AuditQuestionFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'key' => fake()->unique()->slug(2),
            'audit_category_id' => AuditCategory::factory(),
            'question' => fake()->sentence().'?',
            'help_text' => fake()->sentence(),
            'type' => QuestionType::SingleChoice,
            'is_required' => true,
            'weight' => 1,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
