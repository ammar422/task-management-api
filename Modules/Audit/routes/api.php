<?php

use Illuminate\Support\Facades\Route;
use Modules\Audit\Http\Controllers\AuditController;

Route::middleware(['auth:api'])->group(function () {
    Route::get('/user/audit-logs', [AuditController::class, 'userLogs']);

    Route::middleware(['role:admin'])->prefix('admin')->group(function () {
        Route::get('/audit-logs', [AuditController::class, 'index']);
        Route::get('/audit-logs/entity/{entity}/{entityId}', [AuditController::class, 'entityLogs']);
        Route::get('/audit-logs/recent', [AuditController::class, 'recentActivity']);
    });
});
