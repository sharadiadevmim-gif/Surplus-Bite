<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Auth\ResetPasswordController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FoodDiscoveryController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\VerificationNoticeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SurplusBite Platform (Sprint 1: Features 1 - 5)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Feature 5: Search & Filtering of Surplus Food
Route::prefix('discover')->name('discover.')->group(function () {
    Route::get('/', [FoodDiscoveryController::class, 'index'])->name('index');
    Route::get('/{listing}', [FoodDiscoveryController::class, 'show'])->name('show');
});

// Feature 1: Guest Authentication Routes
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

Route::middleware('auth')->group(function () {
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    // Feature 2: Verification Notice
    Route::get('/verification/notice', [VerificationNoticeController::class, 'notice'])->name('verification.notice');
    Route::post('/verification/resubmit', [VerificationNoticeController::class, 'resubmit'])->name('verification.resubmit');

    // Admin Routes (Features 2 & 4)
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');

        Route::get('/verifications', [\App\Http\Controllers\Admin\VerificationController::class, 'index'])->name('verifications.index');
        Route::get('/verifications/{verification}', [\App\Http\Controllers\Admin\VerificationController::class, 'show'])->name('verifications.show');
        Route::post('/verifications/{verification}/approve', [\App\Http\Controllers\Admin\VerificationController::class, 'approve'])->name('verifications.approve');
        Route::post('/verifications/{verification}/reject', [\App\Http\Controllers\Admin\VerificationController::class, 'reject'])->name('verifications.reject');

        Route::post('/expire-listings/sweep', [\App\Http\Controllers\Admin\ListingExpiryController::class, 'trigger'])->name('expire-listings.sweep');
        Route::get('/listings', [\App\Http\Controllers\Admin\FoodListingManagementController::class, 'index'])->name('listings.index');
        Route::delete('/listings/{listing}', [\App\Http\Controllers\Admin\FoodListingManagementController::class, 'destroy'])->name('listings.destroy');
        Route::delete('/listings-expired/purge', [\App\Http\Controllers\Admin\FoodListingManagementController::class, 'purgeExpired'])->name('listings.purge-expired');
    });

    // Donor Routes (Feature 3)
    Route::middleware('role:donor')->prefix('donor')->name('donor.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'donor'])->name('dashboard');

        Route::middleware('verified.partner')->group(function () {
            Route::resource('listings', \App\Http\Controllers\Donor\FoodListingController::class);
        });
    });

    // NGO & Volunteer Dashboards (Feature 1)
    Route::middleware('role:ngo')->prefix('ngo')->name('ngo.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'ngo'])->name('dashboard');
    });

    Route::middleware('role:volunteer')->prefix('volunteer')->name('volunteer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'volunteer'])->name('dashboard');
    });
});
