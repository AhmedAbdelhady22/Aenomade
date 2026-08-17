<?php

namespace App\Services\Growth;

use App\Models\Audit;

class GrowthAuditService
{
    /**
     * Create a new in-progress audit.
     *
     * Question flow, conditional logic, and contradiction checks
     * are implemented in Phase 5.
     */
    public function start(array $attributes = []): Audit
    {
        return Audit::query()->create($attributes);
    }
}
