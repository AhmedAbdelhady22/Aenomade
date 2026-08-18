<?php

namespace Database\Seeders;

use App\Models\AuditCategory;
use Illuminate\Database\Seeder;

class AuditCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = config('scoring.categories');
        $sort = 1;

        foreach ($categories as $slug => $category) {
            AuditCategory::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'description' => $category['name'].' assessment.',
                    'weight' => $category['weight'],
                    'is_active' => true,
                    'sort_order' => $sort,
                ],
            );

            $sort++;
        }
    }
}
