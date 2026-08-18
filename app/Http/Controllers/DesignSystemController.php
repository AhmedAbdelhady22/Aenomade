<?php

namespace App\Http\Controllers;

use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class DesignSystemController extends Controller
{
    public function __invoke(SeoBuilder $seo, Brand $brand): View
    {
        abort_unless(app()->environment(['local', 'testing']), 404);

        return view('pages.design-system', [
            'brand' => $brand,
            'seo' => $seo->designSystem($brand),
        ]);
    }
}
