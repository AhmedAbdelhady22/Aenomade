<?php

namespace Database\Seeders;

use App\Models\AuditCategory;
use App\Models\Recommendation;
use App\Models\Service;
use Illuminate\Database\Seeder;

class RecommendationSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            [
                'category' => 'digital-foundation',
                'service' => 'website-development',
                'title' => 'Strengthen the digital foundation',
                'summary' => 'The business needs a site and measurement layer that can convert attention.',
                'body' => 'Without a reliable foundation, acquisition spend leaks. Build the website, infrastructure, and analytics before scaling traffic.',
                'max_score' => 55,
                'impact' => 9,
                'urgency' => 9,
                'effort' => 6,
                'sort_order' => 1,
            ],
            [
                'category' => 'discoverability',
                'service' => 'seo',
                'title' => 'Make the business findable',
                'summary' => 'People cannot choose you if they cannot find you.',
                'body' => 'Search, local presence, and useful content should compound instead of resetting every month.',
                'max_score' => 55,
                'impact' => 8,
                'urgency' => 7,
                'effort' => 5,
                'sort_order' => 2,
            ],
            [
                'category' => 'brand-trust',
                'service' => 'branding',
                'title' => 'Make the offer unmistakable',
                'summary' => 'If the positioning is vague, paid attention will not convert.',
                'body' => 'Clarify what you do, who it is for, and publish proof that is actually true.',
                'max_score' => 55,
                'impact' => 7,
                'urgency' => 6,
                'effort' => 5,
                'sort_order' => 3,
            ],
            [
                'category' => 'acquisition',
                'service' => 'paid-media',
                'title' => 'Build a measurable acquisition system',
                'summary' => 'Traffic without a system is a burst, not a channel.',
                'body' => 'Choose one acquisition path you can measure, pause, and improve. Do not stack disconnected campaigns.',
                'max_score' => 50,
                'impact' => 8,
                'urgency' => 8,
                'effort' => 6,
                'sort_order' => 4,
            ],
            [
                'category' => 'conversion',
                'service' => 'cro',
                'title' => 'Improve the journey between attention and inquiry',
                'summary' => 'Interest is leaking before it becomes a lead.',
                'body' => 'Tighten the CTA, landing path, and follow-up so attention has one clear next step.',
                'max_score' => 50,
                'impact' => 9,
                'urgency' => 8,
                'effort' => 4,
                'sort_order' => 5,
            ],
            [
                'category' => 'retention-optimization',
                'service' => 'analytics',
                'title' => 'Measure before you scale',
                'summary' => 'Spend without a readable system is guessing with a larger budget.',
                'body' => 'Instrument the path, keep a CRM or follow-up record, and iterate the system that already works.',
                'max_score' => 55,
                'impact' => 7,
                'urgency' => 6,
                'effort' => 4,
                'sort_order' => 6,
            ],
        ];

        foreach ($items as $item) {
            $category = AuditCategory::query()->where('slug', $item['category'])->firstOrFail();
            $service = Service::query()->where('slug', $item['service'])->first();

            Recommendation::query()->updateOrCreate(
                ['title' => $item['title']],
                [
                    'audit_category_id' => $category->id,
                    'service_id' => $service?->id,
                    'summary' => $item['summary'],
                    'body' => $item['body'],
                    'min_score' => 0,
                    'max_score' => $item['max_score'],
                    'impact' => $item['impact'],
                    'urgency' => $item['urgency'],
                    'effort' => $item['effort'],
                    'is_active' => true,
                    'sort_order' => $item['sort_order'],
                ],
            );
        }
    }
}
