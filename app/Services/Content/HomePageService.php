<?php

namespace App\Services\Content;

use App\Models\CaseStudy;
use App\Models\ServiceCategory;
use Illuminate\Support\Collection;

class HomePageService
{
    /**
     * @return Collection<int, ServiceCategory>
     */
    public function categories(): Collection
    {
        return ServiceCategory::query()
            ->active()
            ->ordered()
            ->with(['services' => fn ($query) => $query->active()->ordered()])
            ->get();
    }

    /**
     * @return list<array<string, mixed>>
     */
    public function explorer(): array
    {
        return $this->categories()
            ->map(fn (ServiceCategory $category): array => [
                'slug' => $category->slug,
                'name' => $category->name,
                'tagline' => $category->tagline,
                'description' => $category->description,
                'services' => $category->services
                    ->map(fn ($service): array => [
                        'name' => $service->name,
                        'slug' => $service->slug,
                        'short_description' => $service->short_description,
                        'problem' => $service->problem,
                        'solution' => $service->solution,
                        'deliverables' => $service->deliverables ?? [],
                    ])
                    ->values()
                    ->all(),
            ])
            ->values()
            ->all();
    }

    /**
     * @return Collection<int, CaseStudy>
     */
    public function featuredWork(): Collection
    {
        return CaseStudy::query()
            ->published()
            ->featured()
            ->ordered()
            ->with('industry')
            ->get();
    }
}
