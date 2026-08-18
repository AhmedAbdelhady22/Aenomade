<?php

namespace App\Policies;

use App\Policies\Concerns\AdminOnlyAuthorization;

class SiteSettingPolicy
{
    use AdminOnlyAuthorization;
}
