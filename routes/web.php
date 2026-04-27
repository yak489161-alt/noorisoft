<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\LocaleController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

Route::get('lang/{locale}', [LocaleController::class, 'switch'])
    ->whereIn('locale', ['en', 'fa', 'ps'])
    ->name('locale.switch');
