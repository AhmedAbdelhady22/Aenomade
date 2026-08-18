<?php

namespace Database\Seeders;

use App\Enums\QuestionType;
use App\Models\AuditCategory;
use App\Models\AuditOption;
use App\Models\AuditQuestion;
use Illuminate\Database\Seeder;

class AuditQuestionSeeder extends Seeder
{
    public function run(): void
    {
        AuditQuestion::query()
            ->where('question', 'How would you rate this area of your digital presence today?')
            ->delete();

        $questions = $this->questions();

        foreach ($questions as $item) {
            $category = AuditCategory::query()->where('slug', $item['category'])->firstOrFail();

            $question = AuditQuestion::query()->updateOrCreate(
                ['key' => $item['key']],
                [
                    'audit_category_id' => $category->id,
                    'question' => $item['question'],
                    'help_text' => $item['help_text'],
                    'type' => QuestionType::SingleChoice,
                    'is_required' => true,
                    'weight' => $item['weight'] ?? 1,
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                    'depends_on_operator' => $item['depends_on']['operator'] ?? null,
                    'depends_on_value' => $item['depends_on']['values'] ?? null,
                ],
            );

            foreach ($item['options'] as $option) {
                AuditOption::query()->updateOrCreate(
                    [
                        'audit_question_id' => $question->id,
                        'value' => $option['value'],
                    ],
                    [
                        'label' => $option['label'],
                        'score' => $option['score'],
                        'confidence_modifier' => $option['confidence_modifier'] ?? 0,
                        'skip_category' => $option['skip_category'] ?? false,
                        'sort_order' => $option['sort_order'],
                    ],
                );
            }
        }

        $this->wireDependencies($questions);
    }

    /**
     * @param  list<array<string, mixed>>  $questions
     */
    private function wireDependencies(array $questions): void
    {
        foreach ($questions as $item) {
            if (! isset($item['depends_on'])) {
                continue;
            }

            $question = AuditQuestion::query()->where('key', $item['key'])->firstOrFail();
            $parent = AuditQuestion::query()->where('key', $item['depends_on']['question'])->firstOrFail();
            $option = AuditOption::query()
                ->where('audit_question_id', $parent->id)
                ->where('value', $item['depends_on']['option'])
                ->first();

            $question->forceFill([
                'depends_on_question_id' => $parent->id,
                'depends_on_option_id' => $option?->id,
                'depends_on_operator' => $item['depends_on']['operator'],
                'depends_on_value' => $item['depends_on']['values'] ?? [$item['depends_on']['option']],
            ])->save();
        }
    }

    /**
     * @return list<array<string, mixed>>
     */
    private function questions(): array
    {
        $scale = [
            ['label' => 'Not in place', 'value' => 'none', 'score' => 12, 'confidence_modifier' => 0, 'sort_order' => 1],
            ['label' => 'Started, but inconsistent', 'value' => 'partial', 'score' => 42, 'confidence_modifier' => -6, 'sort_order' => 2],
            ['label' => 'Working, with gaps', 'value' => 'working', 'score' => 68, 'confidence_modifier' => 0, 'sort_order' => 3],
            ['label' => 'Strong and measured', 'value' => 'strong', 'score' => 90, 'confidence_modifier' => 4, 'sort_order' => 4],
            ['label' => 'Not sure', 'value' => 'unsure', 'score' => 35, 'confidence_modifier' => -12, 'sort_order' => 5],
        ];

        return [
            [
                'key' => 'has-website',
                'category' => 'digital-foundation',
                'sort_order' => 1,
                'weight' => 1.4,
                'question' => 'Do you have a live website for the business?',
                'help_text' => 'A page on social media is not a website.',
                'options' => [
                    ['label' => 'Yes', 'value' => 'yes', 'score' => 78, 'sort_order' => 1],
                    ['label' => 'No', 'value' => 'no', 'score' => 14, 'sort_order' => 2],
                    ['label' => 'In progress', 'value' => 'partial', 'score' => 40, 'confidence_modifier' => -4, 'sort_order' => 3],
                ],
            ],
            [
                'key' => 'website-quality',
                'category' => 'digital-foundation',
                'sort_order' => 2,
                'weight' => 1.2,
                'question' => 'How strong is the website as a conversion tool?',
                'help_text' => 'Think mobile, speed, clear next step, and SSL — not just how it looks.',
                'depends_on' => [
                    'question' => 'has-website',
                    'operator' => 'not_equals',
                    'option' => 'no',
                    'values' => ['no'],
                ],
                'options' => $scale,
            ],
            [
                'key' => 'analytics',
                'category' => 'digital-foundation',
                'sort_order' => 3,
                'question' => 'Can you see what happens after someone finds you?',
                'help_text' => 'Analytics, events, and a way to tell attention from inquiry.',
                'options' => $scale,
            ],
            [
                'key' => 'seo-presence',
                'category' => 'discoverability',
                'sort_order' => 4,
                'question' => 'Can people find the business in search without already knowing the name?',
                'help_text' => 'SEO, Google presence, and useful content — not paid ads.',
                'options' => $scale,
            ],
            [
                'key' => 'local-presence',
                'category' => 'discoverability',
                'sort_order' => 5,
                'question' => 'How complete is your local or marketplace presence?',
                'help_text' => 'Google Business Profile, maps, directories, or the listing your customers actually use.',
                'options' => $scale,
            ],
            [
                'key' => 'positioning',
                'category' => 'brand-trust',
                'sort_order' => 6,
                'question' => 'Is it obvious what you do and why someone should choose you?',
                'help_text' => 'Positioning, consistency, and differentiation — not a logo.',
                'options' => $scale,
            ],
            [
                'key' => 'reviews-trust',
                'category' => 'brand-trust',
                'sort_order' => 7,
                'question' => 'Can a new customer find real proof that you deliver?',
                'help_text' => 'Reviews, testimonials, and trust signals that are actually published.',
                'options' => $scale,
            ],
            [
                'key' => 'acquisition',
                'category' => 'acquisition',
                'sort_order' => 8,
                'question' => 'Do you have a measurable way to get new customers?',
                'help_text' => 'Paid media, organic social, SEO, or partnerships — as long as you can see what it produces.',
                'options' => $scale,
            ],
            [
                'key' => 'conversion-path',
                'category' => 'conversion',
                'sort_order' => 9,
                'question' => 'When someone is interested, how clear is the path to inquire?',
                'help_text' => 'CTA, form, booking, WhatsApp, or call — and whether it actually gets used.',
                'options' => $scale,
            ],
            [
                'key' => 'follow-up',
                'category' => 'conversion',
                'sort_order' => 10,
                'question' => 'What happens after an inquiry arrives?',
                'help_text' => 'Follow-up, sales process, and whether leads leak.',
                'options' => $scale,
            ],
            [
                'key' => 'retention',
                'category' => 'retention-optimization',
                'sort_order' => 11,
                'question' => 'Do you keep improving what already works?',
                'help_text' => 'CRM, email, retargeting, automation, or a habit of reading the numbers.',
                'options' => $scale,
            ],
        ];
    }
}
