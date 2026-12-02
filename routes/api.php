<?php

use App\Http\Controllers\Api\AuthApiController;
use App\Http\Controllers\Api\ProjectApiController;
use App\Http\Controllers\Api\UserApiController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

// Tanpa token
Route::post('/register', [AuthApiController::class, 'register']);
Route::post('/login', [AuthApiController::class, 'login']);
Route::get('/projects', [ProjectApiController::class, 'index']);
Route::get('/projects/{project}', [ProjectApiController::class, 'show']);

// Wajib token
Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthApiController::class, 'me']);
    Route::post('/logout', [AuthApiController::class, 'logout']);

    Route::post('/projects', [ProjectApiController::class, 'store']);
    Route::put('/projects/{project}', [ProjectApiController::class, 'update']);
    Route::delete('/projects/{project}', [ProjectApiController::class, 'destroy']);

    // CRUD users: token + role admin
    Route::middleware(AdminOnly::class)->group(function () {
        Route::get('/users', [UserApiController::class, 'index']);
        Route::get('/users/{user}', [UserApiController::class, 'show']);
        Route::post('/users', [UserApiController::class, 'store']);
        Route::put('/users/{user}', [UserApiController::class, 'update']);
        Route::delete('/users/{user}', [UserApiController::class, 'destroy']);
    });
});