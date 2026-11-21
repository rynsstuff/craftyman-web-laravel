<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/', [PageController::class, 'home'])->name('home');

Route::redirect('/home', '/');

Route::get('/design-studio', function () {
    return view('pages.designbuilder');
})->name('design-studio');

Route::get('/design-preview', function () {
    return view('pages.designpreview');
})->name('design-preview');

Route::get('/vendors', function () {
    return view('pages.vendors');
})->name('vendors');

Route::get('/price-comparison', function () {
    return view('pages.price');
})->name('price-comparison');

Route::get('/vendor-details', function () {
    return view('pages.vendordetails');
})->name('vendor-details');