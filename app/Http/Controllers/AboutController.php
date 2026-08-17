<?php

namespace App\Http\Controllers;

use App\Support\Brand;
use Illuminate\View\View;

class AboutController extends Controller
{
    public function __invoke(Brand $brand): View
    {
        return view('pages.about', [
            'brand' => $brand,
            'about' => config('about'),
        ]);
    }
}
