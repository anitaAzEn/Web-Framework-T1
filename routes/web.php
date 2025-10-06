<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
});

Route::get('/about', function () {
    return view('about');
});

Route::get('/contact', function () {
    return view('contact');
});

Route::get('/program', function () {
    return view('program');
});

Route::get('/team', function () {
    return view('team');
});

Route::fallback(function () {
    return response()->view('errors.404', [], 404);
});



