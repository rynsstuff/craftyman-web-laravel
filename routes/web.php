<?php

use Illuminate\Support\Facades\Route;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/home', function () {
    return view('pages.home');
});

Route::get('/design-studio', function () {
    return view('pages.designbuilder');
});

Route::get('/design-preview', function () {
    return view('pages.designpreview');
});

Route::get('/vendors', function () {
    return view('pages.vendors');
});

Route::get('/price-comparison', function () {
    return view('pages.price');
});

Route::get('/vendor-details', function () {
    return view('pages.vendordetails');
});