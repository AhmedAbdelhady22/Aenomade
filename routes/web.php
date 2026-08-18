<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AuditController;
use App\Http\Controllers\CaseStudyController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DesignSystemController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InsightController;
use App\Http\Controllers\PlanController;
use App\Http\Controllers\ProcessController;
use App\Http\Controllers\RobotsController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Controllers\WorkController;
use Illuminate\Support\Facades\Route;

Route::get('/robots.txt', RobotsController::class)->name('robots');
Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

Route::get('/', HomeController::class)->name('home');
Route::get('/design-system', DesignSystemController::class)->name('design-system');

Route::get('/work', [WorkController::class, 'index'])->name('work.index');
Route::get('/work/{caseStudy:slug}', [CaseStudyController::class, 'show'])->name('work.show');

Route::get('/services', [ServiceController::class, 'index'])->name('services.index');
Route::get('/services/{service:slug}', [ServiceController::class, 'show'])->name('services.show');

Route::get('/process', ProcessController::class)->name('process');
Route::get('/about', AboutController::class)->name('about');

Route::get('/insights', [InsightController::class, 'index'])->name('insights.index');
Route::get('/insights/{insight:slug}', [InsightController::class, 'show'])->name('insights.show');

Route::get('/contact', [ContactController::class, 'create'])->name('contact.create');
Route::post('/contact', [ContactController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('contact.store');

Route::get('/audit', [AuditController::class, 'create'])->name('audit.create');
Route::post('/audit', [AuditController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('audit.store');
Route::get('/audit/results/{audit}', [AuditController::class, 'results'])->name('audit.results');
Route::post('/audit/results/{audit}/lead', [AuditController::class, 'capture'])
    ->middleware('throttle:public-forms')
    ->name('audit.lead');
Route::get('/audit/{audit}', [AuditController::class, 'show'])->name('audit.show');

Route::get('/plan', [PlanController::class, 'create'])->name('plan.create');
Route::post('/plan', [PlanController::class, 'store'])
    ->middleware('throttle:public-forms')
    ->name('plan.store');
Route::get('/plan/{growthPlan}', [PlanController::class, 'show'])->name('plan.show');
