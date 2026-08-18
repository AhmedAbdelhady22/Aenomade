<?php

namespace App\Http\Controllers;

use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class ProcessController extends Controller
{
    public function __invoke(SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.process', [
            'brand' => $brand,
            'seo' => $seo->process($brand),
            'stages' => config('process.stages'),
        ]);
    }
}
