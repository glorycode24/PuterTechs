<?php

use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

// 1. Landing Page
Route::get('/', function () {
    return Inertia::render('Home');
});

// 2. Products Page
Route::get('/products', function () {
    return Inertia::render('Products');
});

// 3. About Us
Route::get('/about', function () {
    return Inertia::render('About');
});

// 4. Contact Us
Route::get('/contact', function () {
    return Inertia::render('Contact');
});