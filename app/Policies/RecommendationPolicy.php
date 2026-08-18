<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class RecommendationPolicy
{
    use AdminOnlyAuthorization;
}
