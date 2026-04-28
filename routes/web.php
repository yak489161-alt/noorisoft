<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use App\Http\Controllers\PortfolioController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('portfolio/{slug}', [PortfolioController::class, 'show'])
    ->whereIn('slug', ['hawala-hub', 'business-website', 'mobile-service-app'])
    ->name('portfolio.show');

Route::get('lang/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', ['en', 'fa', 'ps'])
    ->name('locale.switch');
