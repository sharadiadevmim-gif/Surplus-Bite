<?php

use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\FoodSafetyController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ReportController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SurplusBite Platform (Sprint 3: Features 11 - 15)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Feature 13: Public Food Safety Guidelines & Hygiene Standards
Route::get('/food-safety', [FoodSafetyController::class, 'guidelines'])->name('food-safety.guidelines');

// Feature 14: Public Food Waste Reduction & Environmental Impact Dashboard
Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');

Route::middleware('auth')->group(function () {
    // Feature 14: Authenticated Impact CSV Export
    Route::get('/impact/export', [ImpactController::class, 'exportCsv'])->name('impact.export');

    // Feature 12: In-App Notifications System
    Route::prefix('notifications')->name('notifications.')->group(function () {
        Route::get('/', [NotificationController::class, 'index'])->name('index');
        Route::post('/read-all', [NotificationController::class, 'markAllRead'])->name('read-all');
        Route::post('/{id}/read', [NotificationController::class, 'markRead'])->name('read');
        Route::delete('/{id}', [NotificationController::class, 'destroy'])->name('destroy');
    });

    // Feature 13: Safety Violation & Incident Reporting
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportController::class, 'index'])->name('index');
        Route::get('/create', [ReportController::class, 'create'])->name('create');
        Route::post('/', [ReportController::class, 'store'])->name('store');
    });

    // Feature 11: Two-Stage QR Handover Verification
    Route::prefix('deliveries')->name('deliveries.')->group(function () {
        Route::post('/{delivery}/verify-pickup', [DeliveryController::class, 'verifyPickup'])->name('verify-pickup');
        Route::post('/{delivery}/verify-dropoff', [DeliveryController::class, 'verifyDropoff'])->name('verify-dropoff');
    });

    // Features 13 & 15: Admin Safety Reports, Analytics, Users & Audit Logs
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportManagementController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [\App\Http\Controllers\Admin\ReportManagementController::class, 'show'])->name('reports.show');
        Route::post('/reports/{report}/resolve', [\App\Http\Controllers\Admin\ReportManagementController::class, 'resolve'])->name('reports.resolve');

        Route::get('/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/users', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::get('/audit-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/export', [\App\Http\Controllers\Admin\ActivityLogController::class, 'exportCsv'])->name('audit-logs.export');
    });
});
