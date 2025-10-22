<?php

use Illuminate\Support\Facades\Route;
use Modules\Users\Http\Controllers\UsersController;

// Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {
Route::prefix('admin')->group(function () {
    Route::get('users/trashed', [UsersController::class, 'trashed']);
    Route::post('users/{id}/restore', [UsersController::class, 'restore']);
    Route::delete('users/{id}/force', [UsersController::class, 'forceDelete']);
    Route::apiResource('users', UsersController::class);
});
