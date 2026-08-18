<?php

namespace App\Observers;

use App\Models\SiteSetting;
use App\Services\Settings\SiteSettingService;

class SiteSettingObserver
{
    public function __construct(private SiteSettingService $settings) {}

    public function saved(SiteSetting $setting): void
    {
        $this->settings->forgetCache();
    }

    public function deleted(SiteSetting $setting): void
    {
        $this->settings->forgetCache();
    }
}
