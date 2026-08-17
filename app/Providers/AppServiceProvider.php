<?php

namespace App\Providers;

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
        View::composer('components.layouts.public', function ($view): void {
            $view->with('brand', $this->app->make(Brand::class));
        });

        RateLimiter::for('public-forms', function (Request $request) {
            return Limit::perMinute(10)->by($request->ip());
        });
    }
}
