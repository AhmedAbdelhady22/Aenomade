<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class AuditQuestionPolicy
{
    use AdminOnlyAuthorization;
}
