<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Services\Content\InsightsPageService;
use App\Support\Brand;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(InsightsPageService $insights, Brand $brand): View
    {
        return view('pages.insights.index', [
            'brand' => $brand,
            'posts' => $insights->index(),
        ]);
    }

    public function show(BlogPost $insight, InsightsPageService $insights, Brand $brand): View
    {
        return view('pages.insights.show', [
            'brand' => $brand,
            'post' => $insights->show($insight),
        ]);
    }
}
