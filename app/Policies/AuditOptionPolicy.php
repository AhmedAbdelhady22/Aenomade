<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class AuditOptionPolicy
{
    use AdminOnlyAuthorization;
}
