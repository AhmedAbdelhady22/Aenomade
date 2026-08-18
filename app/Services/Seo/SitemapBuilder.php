<?php

namespace App\Services\Seo;

use App\Models\BlogPost;
use App\Models\CaseStudy;
use App\Models\Service;
use Illuminate\Support\Collection;

class SitemapBuilder
{
    /**
     * @return Collection<int, array{loc: string, lastmod: ?string}>
     */
    public function urls(): Collection
    {
        $static = collect([
            ['loc' => route('home'), 'lastmod' => null],
            ['loc' => route('work.index'), 'lastmod' => null],
            ['loc' => route('services.index'), 'lastmod' => null],
            ['loc' => route('process'), 'lastmod' => null],
            ['loc' => route('about'), 'lastmod' => null],
            ['loc' => route('insights.index'), 'lastmod' => null],
            ['loc' => route('contact.create'), 'lastmod' => null],
        ]);

        $caseStudies = CaseStudy::query()
            ->published()
            ->ordered()
            ->get(['slug', 'updated_at'])
            ->map(fn (CaseStudy $caseStudy): array => [
                'loc' => route('work.show', $caseStudy),
                'lastmod' => $caseStudy->updated_at?->toAtomString(),
            ]);

        $services = Service::query()
            ->active()
            ->ordered()
            ->get(['slug', 'updated_at'])
            ->map(fn (Service $service): array => [
                'loc' => route('services.show', $service),
                'lastmod' => $service->updated_at?->toAtomString(),
            ]);

        $posts = BlogPost::query()
            ->published()
            ->ordered()
            ->get(['slug', 'updated_at', 'published_at'])
            ->map(fn (BlogPost $post): array => [
                'loc' => route('insights.show', $post),
                'lastmod' => ($post->published_at ?? $post->updated_at)?->toAtomString(),
            ]);

        return $static
            ->merge($caseStudies)
            ->merge($services)
            ->merge($posts)
            ->values();
    }
}
