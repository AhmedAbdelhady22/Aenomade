<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\User;
use Illuminate\Database\Seeder;

class BlogPostSeeder extends Seeder
{
    public function run(): void
    {
        $author = User::query()->where('email', config('app.admin_email'))->first();

        $posts = [
            [
                'slug' => 'growth-is-a-system',
                'title' => 'Growth is a system, not a channel',
                'excerpt' => 'Why disconnected tactics fail when the foundation, acquisition, and conversion layers do not connect.',
                'body' => "Most businesses treat marketing like a playlist: a website refresh here, a campaign there, social posts when someone remembers.\n\nA growth system is different. BUILD creates the foundation that can convert. ATTRACT brings measurable attention. CONVERT turns interest into inquiry. GROW compounds what already works.\n\nWhen one layer is missing, the rest overcompensates — and the business feels like it is always restarting.",
                'meta_title' => 'Growth is a system',
                'meta_description' => 'Why disconnected tactics fail when foundation, acquisition, and conversion are not connected.',
            ],
            [
                'slug' => 'measure-before-you-scale',
                'title' => 'Measure before you scale',
                'excerpt' => 'Scaling spend without a measurement layer is guessing with a bigger budget.',
                'body' => "Before increasing ad spend or adding channels, the business needs a readable path from visit to inquiry.\n\nThat means clear events, a CRM or follow-up process, and a way to see which layer is leaking — not vanity metrics on a dashboard nobody opens.\n\nMeasurement is not a Phase 8 afterthought. It is part of the system from the first build.",
                'meta_title' => 'Measure before you scale',
                'meta_description' => 'Why scaling spend without measurement is guessing with a bigger budget.',
            ],
        ];

        foreach ($posts as $index => $post) {
            BlogPost::query()->updateOrCreate(
                ['slug' => $post['slug']],
                [
                    'user_id' => $author?->id,
                    'title' => $post['title'],
                    'excerpt' => $post['excerpt'],
                    'body' => $post['body'],
                    'is_published' => true,
                    'published_at' => now()->subDays(7 - $index),
                    'meta_title' => $post['meta_title'],
                    'meta_description' => $post['meta_description'],
                ],
            );
        }
    }
}
