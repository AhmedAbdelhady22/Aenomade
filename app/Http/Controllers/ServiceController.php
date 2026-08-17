<?php

namespace App\Http\Controllers;

use App\Models\Service;
use App\Services\Content\ServicesPageService;
use App\Support\Brand;
use Illuminate\View\View;

class ServiceController extends Controller
{
    public function index(ServicesPageService $services, Brand $brand): View
    {
        return view('pages.services.index', [
            'brand' => $brand,
            'categories' => $services->index(),
        ]);
    }

    public function show(Service $service, ServicesPageService $services, Brand $brand): View
    {
        return view('pages.services.show', [
            'brand' => $brand,
            'service' => $services->show($service),
        ]);
    }
}
