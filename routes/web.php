<?php

use App\Http\Controllers\AdminProjectController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProjectController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('page.home');
});

Route::get('/profile', [MahasiswaController::class, 'index']);

Route::get('/project', [ProjectController::class, 'index'])->name('project.index');
Route::get('/project/{id}', [ProjectController::class, 'show'])->name('project.show');

Route::get('/about', function () {
    return view('page.about');
});

Route::get('/contact', function () {
    return view('page.contact');
});

// Login user biasa (route bernama "login" dipakai Laravel untuk tamu)
Route::get('/login', [AuthController::class, 'showUserLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// Login admin
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');

// Register dan logout
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Halaman admin: wajib login DAN role admin
Route::prefix('admin')->name('admin.')
    ->middleware(['auth', AdminOnly::class])
    ->group(function () {
        Route::get('/', function () {
            return view('admin.dashboard');
        })->name('dashboard');

        // Data Users (AJAX): token dibuat tiap halaman dibuka
        Route::get('users', function () {
            return view('admin.users', [
                'apiToken' => auth()->user()->createToken('ajax-token')->plainTextToken,
            ]);
        })->name('users');

        // Route PDF harus di atas resource
        Route::get('projects/pdf', [AdminProjectController::class, 'pdf'])->name('projects.pdf');

        Route::resource('projects', AdminProjectController::class)->except('show');
    });