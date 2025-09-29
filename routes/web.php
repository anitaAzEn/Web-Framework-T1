<?php

use Illuminate\Support\Facades\Route;

Route::redirect('/home', '/'); 

Route::prefix('pages')->group(function () {
    Route::get('/about', function () {
        return view('about');
    });

    Route::get('/program', function () {
        return view('program');
    });

    Route::get('/team', function () {
        return view('team');
    });

    Route::get('/contact', function () {
        return view('contact');
    });
});

Route::get('/', function () {
    return view('home');
});

Route::get('/program/{id}', function ($id) {
    return "Detail Program dengan ID: " . $id;
});

Route::get('/team/{name}', function ($name) {
    return "Ini halaman untuk anggota tim bernama: " . ucfirst($name);
});

Route::fallback(function () {
    return "Halaman yang kamu cari tidak ditemukan!";
});
