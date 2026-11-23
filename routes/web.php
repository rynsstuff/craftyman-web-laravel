<?php

use App\Http\Controllers\DesignBuilderController;
use App\Http\Controllers\DesignPreviewController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PriceComparisonController;
use App\Http\Controllers\VendorController;
use App\Http\Controllers\VendorDetailController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'home'])->name('home');

Route::redirect('/home', '/');

Route::get('/design-studio', [DesignBuilderController::class, 'index'])->name('design-studio');
Route::post('/design-studio/draft', [DesignBuilderController::class, 'saveDraft'])->name('design.draft');

Route::get('/design-preview', [DesignPreviewController::class, 'index'])->name('design-preview');

Route::get('/vendors', [VendorController::class, 'index'])->name('vendors');

Route::get('/price-comparison', [PriceComparisonController::class, 'index'])->name('price-comparison');

Route::get('/vendors/{id}', [VendorDetailController::class, 'show'])
    ->whereNumber('id')
    ->name('vendor-details');