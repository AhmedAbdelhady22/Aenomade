<?php

namespace Database\Factories;

use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Testimonial>
 */
class TestimonialFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->name(),
            'role' => 'Founder',
            'company' => 'Demo company',
            'quote' => fake()->sentence(12),
            'is_demo' => true,
            'is_published' => true,
            'sort_order' => 0,
        ];
    }
}
