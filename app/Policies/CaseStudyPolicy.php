<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class CaseStudyPolicy
{
    use AdminOnlyAuthorization;
}
