<?php

use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\FoodDiscoveryController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes - SurplusBite Platform (Sprint 2: Features 6 - 10)
|--------------------------------------------------------------------------
*/

Route::get('/', [HomeController::class, 'index'])->name('home');

// Feature 6: Map-Based Food Discovery
Route::prefix('discover')->name('discover.')->group(function () {
    Route::get('/', [FoodDiscoveryController::class, 'index'])->name('index');
    Route::get('/map', [FoodDiscoveryController::class, 'map'])->name('map');
    Route::get('/markers', [FoodDiscoveryController::class, 'markers'])->name('markers');
    Route::get('/{listing}', [FoodDiscoveryController::class, 'show'])->name('show');
});

Route::middleware('auth')->group(function () {
    // Feature 9: Admin Delivery Operations & Volunteer Dispatch
    Route::middleware('role:admin')->prefix('admin')->name('admin.')->group(function () {
        Route::get('/deliveries', [\App\Http\Controllers\Admin\DeliveryManagementController::class, 'index'])->name('deliveries.index');
    });

    // Feature 8: Donor Concurrency-Safe Claim Decisions
    Route::middleware('role:donor')->prefix('donor')->name('donor.')->group(function () {
        Route::middleware('verified.partner')->group(function () {
            Route::get('/claims', [\App\Http\Controllers\Donor\ClaimDecisionController::class, 'index'])->name('claims.index');
            Route::post('/claims/{claim}/accept', [\App\Http\Controllers\Donor\ClaimDecisionController::class, 'accept'])->name('claims.accept');
            Route::post('/claims/{claim}/reject', [\App\Http\Controllers\Donor\ClaimDecisionController::class, 'reject'])->name('claims.reject');
        });
    });

    // Feature 7: NGO Food Claim Requests
    Route::middleware('role:ngo')->prefix('ngo')->name('ngo.')->group(function () {
        Route::get('/claims', [\App\Http\Controllers\Ngo\FoodClaimController::class, 'index'])->name('claims.index');
        Route::middleware('verified.partner')->group(function () {
            Route::post('/listings/{listing}/claim', [\App\Http\Controllers\Ngo\FoodClaimController::class, 'store'])->name('claims.store');
            Route::post('/claims/{claim}/cancel', [\App\Http\Controllers\Ngo\FoodClaimController::class, 'cancel'])->name('claims.cancel');
        });
    });

    // Feature 9: Volunteer Delivery Job Board & Self-Claim
    Route::middleware('role:volunteer')->prefix('volunteer')->name('volunteer.')->group(function () {
        Route::get('/deliveries', [\App\Http\Controllers\Volunteer\JobBoardController::class, 'index'])->name('deliveries.index');
        Route::post('/deliveries/{delivery}/claim', [\App\Http\Controllers\Volunteer\JobBoardController::class, 'claim'])->name('deliveries.claim');
    });

    // Features 9 & 10: Delivery Tracking & Assignment
    Route::prefix('deliveries')->name('deliveries.')->group(function () {
        Route::get('/{delivery}', [DeliveryController::class, 'show'])->name('show');
        Route::post('/{delivery}/assign', [DeliveryController::class, 'assign'])->name('assign');
        Route::post('/{delivery}/report-failure', [DeliveryController::class, 'reportFailure'])->name('report-failure');
    });
});
