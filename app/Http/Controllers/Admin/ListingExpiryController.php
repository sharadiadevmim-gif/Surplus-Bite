<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\ListingExpiryService;
use Illuminate\Http\RedirectResponse;

class ListingExpiryController extends Controller
{
    /**
     * Manually trigger the food listing expiry sweep from the admin dashboard (Feature 4).
     */
    public function trigger(ListingExpiryService $service): RedirectResponse
    {
        $result = $service->expireOverdueListings();

        if ($result['expired_count'] > 0) {
            return back()->with('success', "Auto-Expiry Sweep: {$result['expired_count']} overdue listing(s) marked as expired, and {$result['rejected_claims_count']} pending claims updated.");
        }

        return back()->with('info', 'Auto-Expiry Sweep: No overdue food listings found. All active listings are within their validity deadlines.');
    }
}
