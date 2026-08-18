<?php

namespace App\Http\Controllers;

use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.about', [
            'brand' => $brand,
            'seo' => $seo->about($brand),
            'about' => config('about'),
        ]);
    }
}
