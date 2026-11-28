<?php

namespace App\Providers;

use App\Models\Lead;
use App\Models\SiteSetting;
use App\Observers\LeadObserver;
use App\Observers\SiteSettingObserver;
use App\Support\Brand;
use Illuminate\Cache\RateLimiting\Limit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(Brand::class);
    }

    public function boot(): void
    {
        View::composer([
            'components.layouts.public',
            'components.navigation',
            'components.footer',
            'components.logo',
            'components.intro-screen',
            'components.seo.meta',
        ], function ($view): void {
            $view->with('brand', $this->app->make(Brand::class));
        });

        RateLimiter::for('public-forms', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });

        Lead::observe(LeadObserver::class);
        SiteSetting::observe(SiteSettingObserver::class);
    }
}
