<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Services\Content\InsightsPageService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class InsightController extends Controller
{
    public function index(InsightsPageService $insights, SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.insights.index', [
            'brand' => $brand,
            'seo' => $seo->insightsIndex($brand),
            'posts' => $insights->index(),
        ]);
    }

    public function show(BlogPost $insight, InsightsPageService $insights, SeoBuilder $seo, Brand $brand): View
    {
        $post = $insights->show($insight);

        return view('pages.insights.show', [
            'brand' => $brand,
            'seo' => $seo->insight($post, $brand),
            'post' => $post,
        ]);
    }
}
