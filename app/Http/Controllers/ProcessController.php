<?php

namespace App\Http\Controllers;

use App\Support\Brand;
use Illuminate\View\View;

class ProcessController extends Controller
{
    public function __invoke(Brand $brand): View
    {
        return view('pages.process', [
            'brand' => $brand,
            'stages' => config('process.stages'),
        ]);
    }
}
