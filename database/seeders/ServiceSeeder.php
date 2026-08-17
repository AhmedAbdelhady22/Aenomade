<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'BUILD',
                'slug' => 'build',
                'tagline' => 'Brand, website, and digital infrastructure.',
                'sort_order' => 1,
                'services' => [
                    [
                        'name' => 'Website Development',
                        'slug' => 'website-development',
                        'short_description' => 'A website designed to convert attention into customers.',
                    ],
                    [
                        'name' => 'Branding',
                        'slug' => 'branding',
                        'short_description' => 'Positioning and identity that make the business unmistakable.',
                    ],
                    [
                        'name' => 'Digital Infrastructure',
                        'slug' => 'digital-infrastructure',
                        'short_description' => 'The systems behind a site that can actually grow.',
                    ],
                ],
            ],
            [
                'name' => 'ATTRACT',
                'slug' => 'attract',
                'tagline' => 'SEO, paid media, social, and content.',
                'sort_order' => 2,
                'services' => [
                    [
                        'name' => 'SEO',
                        'slug' => 'seo',
                        'short_description' => 'Discoverability that compounds instead of resetting every month.',
                    ],
                    [
                        'name' => 'Paid Media',
                        'slug' => 'paid-media',
                        'short_description' => 'Acquisition you can measure, pause, and improve.',
                    ],
                    [
                        'name' => 'Social Media',
                        'slug' => 'social-media',
                        'short_description' => 'Presence with a job: attention that leads somewhere.',
                    ],
                    [
                        'name' => 'Content',
                        'slug' => 'content',
                        'short_description' => 'Useful content that supports search, sales, and trust.',
                    ],
                ],
            ],
            [
                'name' => 'CONVERT',
                'slug' => 'convert',
                'tagline' => 'Landing pages, funnels, lead systems, and CRO.',
                'sort_order' => 3,
                'services' => [
                    [
                        'name' => 'Landing Pages',
                        'slug' => 'landing-pages',
                        'short_description' => 'Pages built around one offer and one next step.',
                    ],
                    [
                        'name' => 'CRO',
                        'slug' => 'cro',
                        'short_description' => 'Remove friction between interest and inquiry.',
                    ],
                    [
                        'name' => 'Lead Generation',
                        'slug' => 'lead-generation',
                        'short_description' => 'Capture, qualify, and follow up without losing the thread.',
                    ],
                    [
                        'name' => 'Funnels',
                        'slug' => 'funnels',
                        'short_description' => 'A path from first visit to a decision the business can close.',
                    ],
                ],
            ],
            [
                'name' => 'GROW',
                'slug' => 'grow',
                'tagline' => 'Analytics, automation, and optimization.',
                'sort_order' => 4,
                'services' => [
                    [
                        'name' => 'Analytics',
                        'slug' => 'analytics',
                        'short_description' => 'Know what is working before you spend more on it.',
                    ],
                    [
                        'name' => 'Automation',
                        'slug' => 'automation',
                        'short_description' => 'Follow-up and operations that do not depend on memory.',
                    ],
                    [
                        'name' => 'Optimization',
                        'slug' => 'optimization',
                        'short_description' => 'Iterate the system instead of restarting the marketing.',
                    ],
                ],
            ],
        ];

        foreach ($categories as $categoryData) {
            $services = $categoryData['services'];
            unset($categoryData['services']);

            $category = ServiceCategory::query()->updateOrCreate(
                ['slug' => $categoryData['slug']],
                [
                    'name' => $categoryData['name'],
                    'tagline' => $categoryData['tagline'],
                    'description' => $categoryData['tagline'],
                    'is_active' => true,
                    'sort_order' => $categoryData['sort_order'],
                ],
            );

            foreach ($services as $index => $service) {
                Service::query()->updateOrCreate(
                    ['slug' => $service['slug']],
                    [
                        'service_category_id' => $category->id,
                        'name' => $service['name'],
                        'short_description' => $service['short_description'],
                        'description' => $service['short_description'],
                        'problem' => 'The business is missing a reliable system in this area.',
                        'solution' => 'Design, build, and measure a system that can be improved.',
                        'deliverables' => ['Strategy', 'Implementation', 'Measurement'],
                        'process' => ['Discover', 'Build', 'Launch', 'Optimize'],
                        'featured' => $index === 0,
                        'is_active' => true,
                        'sort_order' => $index + 1,
                    ],
                );
            }
        }
    }
}
