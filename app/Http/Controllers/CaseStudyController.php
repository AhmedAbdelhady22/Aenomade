<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Services\Content\WorkPageService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function show(CaseStudy $caseStudy, WorkPageService $work, SeoBuilder $seo, Brand $brand): View
    {
        $caseStudy = $work->show($caseStudy);

        return view('pages.work.show', [
            'brand' => $brand,
            'seo' => $seo->caseStudy($caseStudy, $brand),
            'caseStudy' => $caseStudy,
        ]);
    }
}
