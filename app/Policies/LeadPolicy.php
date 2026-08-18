<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class LeadPolicy
{
    use AdminOnlyAuthorization;
}
