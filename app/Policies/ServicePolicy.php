<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class ServicePolicy
{
    use AdminOnlyAuthorization;
}
