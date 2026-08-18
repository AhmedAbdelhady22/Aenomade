<?php

namespace App\Http\Controllers;

use App\Services\Content\HomePageService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(HomePageService $home, SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.home', [
            'brand' => $brand,
            'seo' => $seo->home($brand),
            'explorer' => $home->explorer(),
            'caseStudies' => $home->featuredWork(),
            'needs' => config('needs.options'),
            'process' => config('process.stages'),
        ]);
    }
}
