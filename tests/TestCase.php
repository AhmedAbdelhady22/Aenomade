<?php

namespace Tests;

use App\Models\Audit;
use App\Models\GrowthPlan;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    protected function withAuditSession(Audit $audit): static
    {
        return $this->withSession(['current_audit_id' => $audit->id]);
    }

    protected function withPlanSession(GrowthPlan $plan): static
    {
        return $this->withSession(['current_plan_id' => $plan->id]);
    }
}
