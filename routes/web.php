<?php

use App\Http\Controllers\MahasiswaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('layout.app');
});

Route::get('/profile', function () {
    return view('layout.page.profil');
});

Route::get('/about', function () {
    return view('layout.page.about');
});

Route::get('/mahasiswa', [MahasiswaController::class, 'index']);