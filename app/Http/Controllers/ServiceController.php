<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\Content\ServicesPageService;
use App\Services\Seo\SeoBuilder;
use App\Support\Brand;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(ServicesPageService $services, SeoBuilder $seo, Brand $brand): View
    {
        return view('pages.services.index', [
            'brand' => $brand,
            'seo' => $seo->servicesIndex($brand),
            'categories' => $services->index(),
        ]);
    }

    public function show(Service $service, ServicesPageService $services, SeoBuilder $seo, Brand $brand): View
    {
        $service = $services->show($service);

        return view('pages.services.show', [
            'brand' => $brand,
            'seo' => $seo->service($service, $brand),
            'service' => $service,
        ]);
    }
}
