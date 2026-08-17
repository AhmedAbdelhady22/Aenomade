<?php

namespace App\Services\Content;

use App\Models\CaseStudy;
use Illuminate\Support\Collection;

class WorkPageService
{
    /**
     * @return Collection<int, CaseStudy>
     */
    public function index(): Collection
    {
        return CaseStudy::query()
            ->published()
            ->ordered()
            ->with(['industry', 'services.category'])
            ->get();
    }

    public function show(CaseStudy $caseStudy): CaseStudy
    {
        return $caseStudy->load(['industry', 'services.category']);
    }
}
