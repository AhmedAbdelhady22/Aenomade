<?php

namespace App\Services\Growth;

use App\Models\Audit;
use Illuminate\Support\Collection;

class RecommendationService
{
    /**
     * Priority-ranked recommendations are generated in Phase 5 / Phase 6
     * from audit scores, industry, stage, and goals.
     *
     * @return Collection<int, mixed>
     */
    public function forAudit(Audit $audit): Collection
    {
        return collect();
    }
}
