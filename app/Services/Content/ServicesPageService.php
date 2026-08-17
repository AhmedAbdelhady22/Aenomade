<?php

namespace App\Services\Content;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Support\Collection;

class ServicesPageService
{
    /**
     * @return Collection<int, ServiceCategory>
     */
    public function index(): Collection
    {
        return ServiceCategory::query()
            ->active()
            ->ordered()
            ->with(['services' => fn ($query) => $query->active()->ordered()])
            ->get();
    }

    public function show(Service $service): Service
    {
        return $service->load(['category', 'caseStudies' => fn ($query) => $query->published()->ordered()]);
    }
}
