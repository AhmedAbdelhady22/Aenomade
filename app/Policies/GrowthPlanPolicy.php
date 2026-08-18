<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class GrowthPlanPolicy
{
    use AdminOnlyAuthorization;
}
