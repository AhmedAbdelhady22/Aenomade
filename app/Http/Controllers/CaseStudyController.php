<?php

namespace App\Http\Controllers;

use App\Models\CaseStudy;
use App\Services\Content\WorkPageService;
use App\Support\Brand;
use Illuminate\View\View;

class CaseStudyController extends Controller
{
    public function show(CaseStudy $caseStudy, WorkPageService $work, Brand $brand): View
    {
        return view('pages.work.show', [
            'brand' => $brand,
            'caseStudy' => $work->show($caseStudy),
        ]);
    }
}
