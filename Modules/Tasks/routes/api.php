<?php

use Illuminate\Support\Facades\Route;
use Modules\Tasks\Http\Controllers\TasksController;
use Modules\Tasks\Http\Controllers\AdminTaskController;



// Routes for authenticated users
Route::middleware(['auth:api'])->prefix('user')->group(function () {
    Route::get('tasks', [TasksController::class, 'index']);
    Route::post('tasks', [TasksController::class, 'store']);
    Route::get('tasks/{id}', [TasksController::class, 'show']);
    Route::put('tasks/{id}', [TasksController::class, 'update']);
    Route::delete('tasks/{id}', [TasksController::class, 'destroy']);
    Route::patch('tasks/{id}/done', [TasksController::class, 'done']);
});

// Routes for admin
Route::middleware(['auth:api', 'role:admin'])->prefix('admin')->group(function () {
    Route::get('tasks', [AdminTaskController::class, 'index']);
    Route::get('tasks/{id}', [AdminTaskController::class, 'show']);
    Route::delete('tasks/{id}', [AdminTaskController::class, 'destroy']);
});
