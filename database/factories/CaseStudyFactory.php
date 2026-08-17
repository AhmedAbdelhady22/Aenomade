<?php

namespace Database\Factories;

use App\Models\CaseStudy;
use App\Models\Industry;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<CaseStudy>
 */
class CaseStudyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $title = fake()->unique()->sentence(4);

        return [
            'industry_id' => Industry::factory(),
            'title' => $title,
            'slug' => Str::slug($title),
            'client_name' => 'Demo client',
            'challenge' => fake()->paragraph(),
            'diagnosis' => fake()->paragraph(),
            'strategy' => fake()->paragraph(),
            'execution' => fake()->paragraph(),
            'results' => 'Demo / concept content — results are not real client outcomes.',
            'lessons' => fake()->sentence(),
            'is_featured' => false,
            'is_demo' => true,
            'is_published' => true,
            'published_at' => now(),
            'sort_order' => 0,
        ];
    }
}
