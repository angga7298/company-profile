<?php

use App\Http\Controllers\Api\PageController;
use App\Http\Controllers\Api\PortfolioController;
use App\Http\Controllers\Api\ServiceController;
use App\Http\Controllers\Api\ContactController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\Admin\AdminPageController;
use App\Http\Controllers\Api\Admin\AdminPortfolioController;
use App\Http\Controllers\Api\Admin\AdminServiceController;
use App\Http\Controllers\Api\Admin\AdminContactController;

// ─── Public ───────────────────────────────────────────
Route::get('/pages',           [PageController::class, 'index']);
Route::get('/pages/{slug}',    [PageController::class, 'show']);

Route::get('/portfolios',      [PortfolioController::class, 'index']);
Route::get('/portfolios/{id}', [PortfolioController::class, 'show']);

Route::get('/services',        [ServiceController::class, 'index']);
Route::get('/services/{id}',   [ServiceController::class, 'show']);

Route::post('/contact',        [ContactController::class, 'store']);

// ─── Admin (Protected) ────────────────────────────────
Route::middleware('auth:sanctum')->prefix('admin')->group(function () {

    // Content management
    Route::apiResource('pages',      AdminPageController::class);
    Route::apiResource('portfolios', AdminPortfolioController::class);
    Route::apiResource('services',   AdminServiceController::class);

    // Contact messages
    Route::get('contacts',         [AdminContactController::class, 'index']);
    Route::get('contacts/{id}',    [AdminContactController::class, 'show']);
    Route::delete('contacts/{id}', [AdminContactController::class, 'destroy']);

    // User / Admin management
    Route::get('users/me',      [UserController::class, 'me']);
    Route::get('users',         [UserController::class, 'index']);
    Route::post('users',        [UserController::class, 'store']);
    Route::get('users/{id}',    [UserController::class, 'show']);
    Route::put('users/{id}',    [UserController::class, 'update']);
    Route::delete('users/{id}', [UserController::class, 'destroy']);
});