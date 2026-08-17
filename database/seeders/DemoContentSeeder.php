<?php

namespace Database\Seeders;

use App\Models\CaseStudy;
use App\Models\Faq;
use App\Models\Industry;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class DemoContentSeeder extends Seeder
{
    public function run(): void
    {
        $industry = Industry::query()->where('slug', 'professional-services')->first();

        $caseStudy = CaseStudy::query()->updateOrCreate(
            ['slug' => 'demo-growth-system'],
            [
                'industry_id' => $industry?->id,
                'title' => 'Demo: a growth system for a service business',
                'client_name' => 'Demo client',
                'challenge' => 'The business had a website, but no system connecting attention to inquiries.',
                'diagnosis' => 'Foundation, acquisition, and conversion were treated as separate projects.',
                'strategy' => 'Rebuild the digital presence as one growth system.',
                'execution' => 'Concept work covering brand, site, and measurement — not a live client engagement.',
                'results' => 'Demo / concept content. No real client results are claimed.',
                'lessons' => 'Systems outperform disconnected tactics.',
                'is_featured' => true,
                'is_demo' => true,
                'is_published' => true,
                'published_at' => now(),
                'sort_order' => 1,
                'meta_title' => 'Demo case study',
                'meta_description' => 'Placeholder case study clearly marked as demo content.',
            ],
        );

        $serviceIds = Service::query()
            ->whereIn('slug', ['website-development', 'seo', 'cro'])
            ->pluck('id');

        $caseStudy->services()->sync($serviceIds);

        Testimonial::query()->updateOrCreate(
            ['name' => 'Demo reviewer'],
            [
                'role' => 'Placeholder',
                'company' => 'Demo company',
                'quote' => 'This is placeholder social proof. It is not a real client testimonial.',
                'is_demo' => true,
                'is_published' => true,
                'sort_order' => 1,
            ],
        );

        Faq::query()->updateOrCreate(
            ['question' => 'Do you only build websites?'],
            [
                'answer' => 'No. A website is one part of a growth system: build, attract, convert, and grow.',
                'group' => 'general',
                'is_published' => true,
                'sort_order' => 1,
            ],
        );
    }
}
