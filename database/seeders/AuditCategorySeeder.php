<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Models\AuditCategory;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use Illuminate\Database\Seeder;

class AuditCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = config('scoring.categories');
        $sort = 1;

        foreach ($categories as $slug => $category) {
            $model = AuditCategory::query()->updateOrCreate(
                ['slug' => $slug],
                [
                    'name' => $category['name'],
                    'description' => $category['name'].' assessment.',
                    'weight' => $category['weight'],
                    'is_active' => true,
                    'sort_order' => $sort,
                ],
            );

            $this->seedSampleQuestion($model, $sort);
            $sort++;
        }
    }

    private function seedSampleQuestion(AuditCategory $category, int $sort): void
    {
        $question = AuditQuestion::query()->updateOrCreate(
            [
                'audit_category_id' => $category->id,
                'question' => 'How would you rate this area of your digital presence today?',
            ],
            [
                'help_text' => 'Answer based on what is true now, not what you plan to do.',
                'type' => QuestionType::SingleChoice,
                'is_required' => true,
                'weight' => 1,
                'is_active' => true,
                'sort_order' => $sort,
            ],
        );

        $options = [
            ['label' => 'Not in place', 'value' => 'none', 'score' => 10, 'sort_order' => 1],
            ['label' => 'Started, but inconsistent', 'value' => 'partial', 'score' => 45, 'sort_order' => 2],
            ['label' => 'Working, with gaps', 'value' => 'working', 'score' => 70, 'sort_order' => 3],
            ['label' => 'Strong and measured', 'value' => 'strong', 'score' => 90, 'sort_order' => 4],
        ];

        foreach ($options as $option) {
            AuditOption::query()->updateOrCreate(
                [
                    'audit_question_id' => $question->id,
                    'value' => $option['value'],
                ],
                [
                    'label' => $option['label'],
                    'score' => $option['score'],
                    'confidence_modifier' => 0,
                    'skip_category' => false,
                    'sort_order' => $option['sort_order'],
                ],
            );
        }
    }
}
