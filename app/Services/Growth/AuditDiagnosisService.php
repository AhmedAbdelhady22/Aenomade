<?php

namespace App\Services\Growth;

use App\Models\Audit;

class AuditDiagnosisService
{
    /**
     * Deterministic diagnosis from stored category scores. Never invents results.
     *
     * @return array{
     *     categories: list<array{slug: string, name: string, score: float}>,
     *     strongest: array{slug: string, name: string, score: float},
     *     opportunity: array{slug: string, name: string, score: float},
     *     risk: array{slug: string, name: string, score: float}
     * }
     */
    public function for(Audit $audit): array
    {
        $scores = $audit->category_scores ?? [];

        $categories = collect(config('scoring.categories'))
            ->map(fn (array $meta, string $slug): array => [
                'slug' => $slug,
                'name' => $meta['name'],
                'score' => round((float) ($scores[$slug] ?? 0), 2),
            ])
            ->values();

        $strongest = $categories->sortByDesc('score')->values()->first();
        $opportunity = $categories->sortBy('score')->values()->first();

        $risk = $categories
            ->filter(fn (array $category): bool => in_array($category['slug'], [
                'conversion',
                'digital-foundation',
                'brand-trust',
            ], true))
            ->sortBy('score')
            ->values()
            ->first() ?? $opportunity;

        return [
            'categories' => $categories->all(),
            'strongest' => $strongest,
            'opportunity' => $opportunity,
            'risk' => $risk,
        ];
    }
}
