<?php

use Illuminate\Support\Facades\Route;

// ====== REDIRECT ======
Route::redirect('/home', '/'); 
// Kalau buka /home akan otomatis ke /


// ====== ROUTE GROUP ======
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


// ====== ROUTE BIASA ======
Route::get('/', function () {
    return view('home');
});


// ====== PARAMETER ======
Route::get('/program/{id}', function ($id) {
    return "Detail Program dengan ID: " . $id;
});

Route::get('/team/{name}', function ($name) {
    return "Ini halaman untuk anggota tim bernama: " . ucfirst($name);
});


// ====== FALLBACK ======
Route::fallback(function () {
    return "Halaman yang kamu cari tidak ditemukan!";
});
