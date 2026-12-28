<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Delivery;
use App\Models\FoodClaim;
use App\Models\FoodListing;
use App\Models\ImpactLog;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use App\Models\UserVerification;

class AdminAnalyticsService
{
    public function __construct(
        protected ImpactAnalyticsService $impactService
    ) {}

    /**
     * Comprehensive platform analytics dataset for Admin Analytics (Feature 15).
     *
     * @return array<string, mixed>
     */
    public function getOverview(): array
    {
        $roles = Role::withCount('users')->orderBy('id')->get();
        $userStatus = [
            'active' => User::where('status', 'active')->count(),
            'suspended' => User::where('status', 'suspended')->count(),
        ];

        $listingStats = [
            'available' => FoodListing::where('status', 'available')->count(),
            'claimed' => FoodListing::where('status', 'claimed')->count(),
            'completed' => FoodListing::where('status', 'completed')->count(),
            'expired' => FoodListing::where('status', 'expired')->count(),
            'cancelled' => FoodListing::where('status', 'cancelled')->count(),
        ];
        $resolvedListings = $listingStats['completed'] + $listingStats['expired'] + $listingStats['cancelled'];
        $rescueRate = $resolvedListings > 0
            ? round(($listingStats['completed'] / $resolvedListings) * 100, 1)
            : 0.0;

        $claimStats = [
            'pending' => FoodClaim::where('status', 'pending')->count(),
            'accepted' => FoodClaim::where('status', 'accepted')->count(),
            'completed' => FoodClaim::where('status', 'completed')->count(),
            'rejected' => FoodClaim::where('status', 'rejected')->count(),
            'cancelled' => FoodClaim::where('status', 'cancelled')->count(),
        ];

        $deliveryStats = [
            'unassigned' => Delivery::where('status', 'unassigned')->count(),
            'assigned' => Delivery::where('status', 'assigned')->count(),
            'picked_up' => Delivery::where('status', 'picked_up')->count(),
            'delivered' => Delivery::where('status', 'delivered')->count(),
            'failed' => Delivery::where('status', 'failed')->count(),
        ];

        $verificationStats = [
            'pending' => UserVerification::where('status', 'pending')->count(),
            'approved' => UserVerification::where('status', 'approved')->count(),
            'rejected' => UserVerification::where('status', 'rejected')->count(),
        ];

        $reportStats = [
            'pending' => Report::where('status', 'pending')->count(),
            'under_review' => Report::where('status', 'under_review')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
        ];

        $kpis = [
            'total_users' => User::count(),
            'total_listings' => array_sum($listingStats),
            'total_deliveries' => array_sum($deliveryStats),
            'total_kg_saved' => (float) ImpactLog::sum('weight_kg'),
            'total_meals' => (int) ImpactLog::sum('estimated_meals'),
            'total_co2_kg' => (float) ImpactLog::sum('co2_saved_kg'),
            'rescue_rate' => $rescueRate,
            'audit_events' => ActivityLog::count(),
        ];

        $impactTrend = $this->impactService->getMonthlyTrend(6);
        $recentLogs = ActivityLog::with('user')->latest('created_at')->take(10)->get();

        return compact(
            'roles',
            'userStatus',
            'listingStats',
            'claimStats',
            'deliveryStats',
            'verificationStats',
            'reportStats',
            'kpis',
            'impactTrend',
            'recentLogs'
        );
    }
}
