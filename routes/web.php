<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'pages.home')->name('home');
Route::view('/design-system', 'pages.design-system')->name('design-system');
