<?php

namespace Database\Factories;

use App\Models\AuditCategory;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<AuditCategory>
 */
class AuditCategoryFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $name = fake()->unique()->words(2, true);

        return [
            'name' => Str::headline($name),
            'slug' => Str::slug($name),
            'description' => fake()->sentence(),
            'weight' => 10,
            'is_active' => true,
            'sort_order' => 0,
        ];
    }
}
