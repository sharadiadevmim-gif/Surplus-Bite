<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\FoodDiscoveryController;
use App\Http\Controllers\FoodSafetyController;
use App\Http\Controllers\ImpactController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\VerificationNoticeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SurplusBite Platform (MVC Structured)
|--------------------------------------------------------------------------
*/

// Public Landing Page (HomeController)
Route::get('/', [HomeController::class, 'index'])->name('home');

// Features 5 & 6: Public & NGO Search and Map-Based Food Discovery
Route::prefix('discover')->name('discover.')->group(function () {
    Route::get('/', [FoodDiscoveryController::class, 'index'])->name('index');
    Route::get('/map', [FoodDiscoveryController::class, 'map'])->name('map');
    Route::get('/markers', [FoodDiscoveryController::class, 'markers'])->name('markers');
    Route::get('/{listing}', [FoodDiscoveryController::class, 'show'])->name('show');
});

// Feature 13: Public Food Safety Guidelines & Hygiene Standards
Route::get('/food-safety', [FoodSafetyController::class, 'guidelines'])->name('food-safety.guidelines');

// Feature 14: Public Food Waste Reduction & Environmental Impact Dashboard
Route::get('/impact', [ImpactController::class, 'index'])->name('impact.index');

// Guest Authentication Routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);

    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/forgot-password', [ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [ForgotPasswordController::class, 'sendResetLinkEmail'])->name('password.email');

    Route::get('/reset-password/{token}', [ResetPasswordController::class, 'showResetForm'])->name('password.reset');
    Route::post('/reset-password', [ResetPasswordController::class, 'reset'])->name('password.update');
});

// Authenticated Routes (All verified/logged-in users)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

    // Central dashboard gateway (redirects to role dashboard)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Profile & Account Management
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Verification Notice (for pending donors/NGOs)
    Route::get('/verification/notice', [VerificationNoticeController::class, 'notice'])->name('verification.notice');
    Route::post('/verification/resubmit', [VerificationNoticeController::class, 'resubmit'])->name('verification.resubmit');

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

    // ----------------------------------------------------
    // Role 1: Administrator Protected Routes
    // ----------------------------------------------------
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        // Feature 2: Donor & NGO Account Verification Management
        Route::get('/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{verification}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{verification}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{verification}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verifications.reject');

        // Feature 4: Manual Expiry Sweep Trigger & Expired Food Removal Console
        Route::post('/expire-listings/sweep', [\App\Http\Controllers\Admin\ListingExpiryController::class, 'trigger'])->name('expire-listings.sweep');
        Route::get('/listings', [\App\Http\Controllers\Admin\FoodListingManagementController::class, 'index'])->name('listings.index');
        Route::delete('/listings/{listing}', [\App\Http\Controllers\Admin\FoodListingManagementController::class, 'destroy'])->name('listings.destroy');
        Route::delete('/listings-expired/purge', [\App\Http\Controllers\Admin\FoodListingManagementController::class, 'purgeExpired'])->name('listings.purge-expired');

        // Features 9, 10 & 11: Delivery Operations & Volunteer Dispatch
        Route::get('/deliveries', [\App\Http\Controllers\Admin\DeliveryManagementController::class, 'index'])->name('deliveries.index');

        // Feature 13: Safety Reports & Dispute Resolution Queue
        Route::get('/reports', [\App\Http\Controllers\Admin\ReportManagementController::class, 'index'])->name('reports.index');
        Route::get('/reports/{report}', [\App\Http\Controllers\Admin\ReportManagementController::class, 'show'])->name('reports.show');
        Route::post('/reports/{report}/resolve', [\App\Http\Controllers\Admin\ReportManagementController::class, 'resolve'])->name('reports.resolve');

        // Feature 15: Admin Analytics, User Management & Activity Audit Logs
        Route::get('/analytics', [\App\Http\Controllers\Admin\AnalyticsController::class, 'index'])->name('analytics.index');
        Route::get('/users', [\App\Http\Controllers\Admin\UserManagementController::class, 'index'])->name('users.index');
        Route::post('/users/{user}/toggle-status', [\App\Http\Controllers\Admin\UserManagementController::class, 'toggleStatus'])->name('users.toggle-status');
        Route::get('/audit-logs', [\App\Http\Controllers\Admin\ActivityLogController::class, 'index'])->name('audit-logs.index');
        Route::get('/audit-logs/export', [\App\Http\Controllers\Admin\ActivityLogController::class, 'exportCsv'])->name('audit-logs.export');
    });

    // ----------------------------------------------------
    // Role 2: Food Donor Protected Routes
    // ----------------------------------------------------
    Route::middleware('role:donor')->prefix('donor')->name('donor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'donor'])->name('dashboard');

        // Feature 3: Surplus Food Listing Management (Requires Admin Verification)
        Route::middleware('verified.partner')->group(function () {
            Route::resource('listings', \App\Http\Controllers\Donor\FoodListingController::class);

            // Feature 8: Concurrency-Safe Claim Decisions
            Route::get('/claims', [\App\Http\Controllers\Donor\ClaimDecisionController::class, 'index'])->name('claims.index');
            Route::post('/claims/{claim}/accept', [\App\Http\Controllers\Donor\ClaimDecisionController::class, 'accept'])->name('claims.accept');
            Route::post('/claims/{claim}/reject', [\App\Http\Controllers\Donor\ClaimDecisionController::class, 'reject'])->name('claims.reject');
        });
    });

    // ----------------------------------------------------
    // Role 3: NGO / Charity Protected Routes
    // ----------------------------------------------------
    Route::middleware('role:ngo')->prefix('ngo')->name('ngo.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'ngo'])->name('dashboard');

        // Feature 7: Food Claim Requests
        Route::get('/claims', [\App\Http\Controllers\Ngo\FoodClaimController::class, 'index'])->name('claims.index');
        Route::middleware('verified.partner')->group(function () {
            Route::post('/listings/{listing}/claim', [\App\Http\Controllers\Ngo\FoodClaimController::class, 'store'])->name('claims.store');
            Route::post('/claims/{claim}/cancel', [\App\Http\Controllers\Ngo\FoodClaimController::class, 'cancel'])->name('claims.cancel');
        });
    });

    // ----------------------------------------------------
    // Role 4: Volunteer Protected Routes
    // ----------------------------------------------------
    Route::middleware('role:volunteer')->prefix('volunteer')->name('volunteer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'volunteer'])->name('dashboard');

        // Feature 9: Volunteer Delivery Job Board & Self-Claim
        Route::get('/deliveries', [\App\Http\Controllers\Volunteer\JobBoardController::class, 'index'])->name('deliveries.index');
        Route::post('/deliveries/{delivery}/claim', [\App\Http\Controllers\Volunteer\JobBoardController::class, 'claim'])->name('deliveries.claim');
    });

    // ----------------------------------------------------
    // Features 9, 10 & 11: Shared Authorized Delivery Lifecycle & QR Verification Routes
    // ----------------------------------------------------
    Route::prefix('deliveries')->name('deliveries.')->group(function () {
        Route::get('/{delivery}', [DeliveryController::class, 'show'])->name('show');
        Route::post('/{delivery}/assign', [DeliveryController::class, 'assign'])->name('assign');
        Route::post('/{delivery}/verify-pickup', [DeliveryController::class, 'verifyPickup'])->name('verify-pickup');
        Route::post('/{delivery}/verify-dropoff', [DeliveryController::class, 'verifyDropoff'])->name('verify-dropoff');
        Route::post('/{delivery}/report-failure', [DeliveryController::class, 'reportFailure'])->name('report-failure');
    });
});
