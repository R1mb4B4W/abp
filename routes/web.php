<?php

use Illuminate\Support\Facades\Route;

// Tambahkan ini agar saat buka 127.0.0.1:8000 langsung muncul dashboard
Route::get('/', function () {
    return view('dashboard'); 
});

// Atau jika ingin lewat alamat 127.0.0.1:8000/dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
});