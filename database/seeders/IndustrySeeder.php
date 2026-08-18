<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            [
                'name' => 'Restaurant',
                'slug' => 'restaurant',
                'sort_order' => 1,
                'weight_overrides' => [
                    'digital-foundation' => 15,
                    'discoverability' => 22,
                    'brand-trust' => 15,
                    'acquisition' => 18,
                    'conversion' => 20,
                    'retention-optimization' => 10,
                ],
            ],
            ['name' => 'E-commerce', 'slug' => 'e-commerce', 'sort_order' => 2],
            ['name' => 'Real Estate', 'slug' => 'real-estate', 'sort_order' => 3],
            ['name' => 'Tourism', 'slug' => 'tourism', 'sort_order' => 4],
            ['name' => 'Professional Services', 'slug' => 'professional-services', 'sort_order' => 5],
            ['name' => 'Local Business', 'slug' => 'local-business', 'sort_order' => 6],
        ];

        foreach ($industries as $industry) {
            Industry::query()->updateOrCreate(
                ['slug' => $industry['slug']],
                [
                    'name' => $industry['name'],
                    'description' => 'Industry profile for scoring and recommendations.',
                    'weight_overrides' => $industry['weight_overrides'] ?? null,
                    'is_active' => true,
                    'sort_order' => $industry['sort_order'],
                ],
            );
        }
    }
}
