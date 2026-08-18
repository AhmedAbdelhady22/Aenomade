<?php

namespace App\Http\Controllers;

use App\Services\Content\WorkPageService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class WorkController extends Controller
{
    public function index(WorkPageService $work, SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.work.index', [
            'brand' => $brand,
            'seo' => $seo->workIndex($brand),
            'caseStudies' => $work->index(),
        ]);
    }
}
