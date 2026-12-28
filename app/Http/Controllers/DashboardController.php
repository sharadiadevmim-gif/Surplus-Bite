<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\LoginController;
use App\Models\Delivery;
use App\Models\FoodClaim;
use App\Models\FoodListing;
use App\Models\ImpactLog;
use App\Models\Report;
use App\Models\User;
use App\Models\UserVerification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Entry router to appropriate role dashboard.
     */
    public function index(): RedirectResponse
    {
        return LoginController::redirectBasedOnRole(Auth::user());
    }

    /**
     * Admin Dashboard.
     */
    public function admin(): View
    {
        $stats = [
            'total_users' => User::count(),
            'pending_verifications' => UserVerification::where('status', 'pending')->count(),
            'total_listings' => FoodListing::count(),
            'active_deliveries' => Delivery::whereIn('status', ['assigned', 'picked_up'])->count(),
            'total_kg_saved' => ImpactLog::sum('weight_kg'),
            'total_meals' => ImpactLog::sum('estimated_meals'),
            'pending_reports' => Report::where('status', 'pending')->count(),
            'expired_listings' => FoodListing::expiredOrOverdue()->count(),
            'overdue_to_expire' => FoodListing::expiredPendingUpdate()->count(),
        ];

        $recentVerifications = UserVerification::with(['user.role'])
            ->where('status', 'pending')
            ->latest()
            ->take(5)
            ->get();

        $recentListings = FoodListing::with(['donor', 'category'])
            ->latest()
            ->take(8)
            ->get();

        return view('dashboards.admin', compact('stats', 'recentVerifications', 'recentListings'));
    }

    /**
     * Food Donor Dashboard.
     */
    public function donor(): View
    {
        $donor = Auth::user();

        $stats = [
            'active_listings' => FoodListing::where('donor_id', $donor->id)->available()->count(),
            'pending_claims' => FoodClaim::whereHas('listing', fn($q) => $q->where('donor_id', $donor->id))->where('status', 'pending')->count(),
            'completed_donations' => FoodListing::where('donor_id', $donor->id)->where('status', 'completed')->count(),
            'total_kg_donated' => ImpactLog::where('donor_id', $donor->id)->sum('weight_kg'),
            'total_meals_provided' => ImpactLog::where('donor_id', $donor->id)->sum('estimated_meals'),
        ];

        $myListings = FoodListing::with(['category', 'claims.ngo'])
            ->where('donor_id', $donor->id)
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.donor', compact('stats', 'myListings'));
    }

    /**
     * NGO / Charity Dashboard.
     */
    public function ngo(): View
    {
        $ngo = Auth::user();

        $stats = [
            'available_surplus' => FoodListing::available()->count(),
            'active_claims' => FoodClaim::where('ngo_id', $ngo->id)->whereIn('status', ['pending', 'accepted'])->count(),
            'completed_claims' => FoodClaim::where('ngo_id', $ngo->id)->where('status', 'completed')->count(),
            'total_meals_received' => ImpactLog::where('ngo_id', $ngo->id)->sum('estimated_meals'),
        ];

        $myClaims = FoodClaim::with(['listing.donor', 'delivery.volunteer'])
            ->where('ngo_id', $ngo->id)
            ->latest()
            ->take(5)
            ->get();

        $nearbyListings = FoodListing::discoverable()
            ->with(['category', 'donor', 'primaryImage', 'images', 'dietaryTags'])
            ->orderByRaw("CASE WHEN status = 'available' AND expiry_date > ? THEN 0 ELSE 1 END ASC", [now()])
            ->orderBy('expiry_date', 'asc')
            ->take(6)
            ->get();

        return view('dashboards.ngo', compact('stats', 'myClaims', 'nearbyListings'));
    }

    /**
     * Volunteer Dashboard.
     */
    public function volunteer(): View
    {
        $volunteer = Auth::user();

        $stats = [
            'active_deliveries' => Delivery::where('volunteer_id', $volunteer->id)->whereIn('status', ['assigned', 'picked_up'])->count(),
            'completed_deliveries' => Delivery::where('volunteer_id', $volunteer->id)->where('status', 'delivered')->count(),
            'available_jobs' => Delivery::where('status', 'unassigned')->count(),
        ];

        $myTasks = Delivery::with(['listing.donor', 'claim.ngo'])
            ->where('volunteer_id', $volunteer->id)
            ->latest()
            ->take(5)
            ->get();

        $availableAssignments = Delivery::with(['listing.donor', 'claim.ngo'])
            ->where('status', 'unassigned')
            ->latest()
            ->take(5)
            ->get();

        return view('dashboards.volunteer', compact('stats', 'myTasks', 'availableAssignments'));
    }
}
