<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\AuthController;
use Modules\Users\Http\Controllers\UsersController;

Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {
// Route::prefix('admin')->group(function () {
    Route::get('users/trashed', [UsersController::class, 'trashed']);
    Route::post('users/{id}/restore', [UsersController::class, 'restore']);
    Route::delete('users/{id}/force', [UsersController::class, 'forceDelete']);
    Route::apiResource('users', UsersController::class);
});


Route::prefix('auth')->group(function () {
    Route::post('login', [AuthController::class, 'login']);
    Route::middleware('auth:api')->group(function () {
        Route::get('me', [AuthController::class, 'me']);
        Route::post('logout', [AuthController::class, 'logout']);
        Route::post('refresh', [AuthController::class, 'refresh']);
    });
});
