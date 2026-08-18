<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class ServiceCategoryPolicy
{
    use AdminOnlyAuthorization;
}
