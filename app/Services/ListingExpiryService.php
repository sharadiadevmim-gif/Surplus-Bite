<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\FoodClaim;
use App\Models\FoodListing;
use App\Models\User;
use App\Notifications\SurplusBiteNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;

class ListingExpiryService
{
    /**
     * Scan and transition all available food listings that have passed their expiry deadline.
     *
     * @return array{expired_count: int, rejected_claims_count: int, expired_ids: array<int>}
     */
    public function expireOverdueListings(): array
    {
        return DB::transaction(function () {
            // Find all listings where status is available and expiry_date <= now()
            $overdueListings = FoodListing::expiredPendingUpdate()
                ->lockForUpdate()
                ->get();

            $expiredIds = [];
            $totalRejectedClaims = 0;

            foreach ($overdueListings as $listing) {
                // 1. Transition listing status to expired
                $listing->update([
                    'status' => 'expired',
                ]);
                $expiredIds[] = $listing->id;

                // 2. Reject any lingering pending claims for this expired food
                $pendingClaims = FoodClaim::with('ngo')
                    ->where('food_listing_id', $listing->id)
                    ->where('status', 'pending')
                    ->lockForUpdate()
                    ->get();

                foreach ($pendingClaims as $claim) {
                    $claim->update([
                        'status' => 'rejected',
                        'rejection_reason' => 'Food donation passed its safe consumption / pickup deadline before claim confirmation.',
                        'decision_at' => now(),
                    ]);
                    $totalRejectedClaims++;

                    SurplusBiteNotification::sendSafe($claim->ngo, new SurplusBiteNotification(
                        title: 'Claim Expired',
                        message: "'{$listing->title}' passed its safe expiry deadline before confirmation.",
                        actionUrl: route('discover.index', ['availability' => 'expired']),
                        icon: 'bi-clock-history',
                        color: 'secondary',
                        category: 'expiry'
                    ));
                }

                // 3. Record audit trail in activity_logs (Feature 15)
                ActivityLog::create([
                    'user_id' => $listing->donor_id,
                    'action' => 'listing_expired',
                    'entity_type' => 'food_listing',
                    'entity_id' => $listing->id,
                    'description' => "Surplus food listing '{$listing->title}' automatically marked as 'expired' (unavailable) by the scheduler.",
                    'ip_address' => '127.0.0.1',
                ]);

                SurplusBiteNotification::sendSafe($listing->donor, new SurplusBiteNotification(
                    title: 'Listing Expired (Unavailable)',
                    message: "Your food listing '{$listing->title}' passed its expiry deadline and is now marked unavailable until removed by an administrator.",
                    actionUrl: route('donor.listings.index', ['status' => 'expired']),
                    icon: 'bi-hourglass-bottom',
                    color: 'warning',
                    category: 'expiry'
                ));

                Log::info("ListingExpiryService: Listing #{$listing->id} ('{$listing->title}') marked as expired. Rejected {$pendingClaims->count()} pending claims.");
            }

            return [
                'expired_count' => count($expiredIds),
                'rejected_claims_count' => $totalRejectedClaims,
                'expired_ids' => $expiredIds,
            ];
        });
    }

    /**
     * Allow an administrator to remove an expired, overdue, or unavailable food listing.
     * Uses soft-delete so historical FK references (claims/reports/logs) stay intact
     * while the food disappears from all public and user views.
     *
     * @throws ValidationException
     */
    public function removeListingByAdmin(FoodListing $listing, User $admin): void
    {
        if (!$admin->isAdmin()) {
            throw ValidationException::withMessages([
                'authorization' => ['Only administrators can remove expired listings.'],
            ]);
        }

        if ($listing->status === 'claimed') {
            throw ValidationException::withMessages([
                'status' => ['This listing is currently claimed with an active delivery. Resolve or cancel the delivery first.'],
            ]);
        }

        DB::transaction(function () use ($listing, $admin) {
            $locked = FoodListing::with('donor')
                ->where('id', $listing->id)
                ->lockForUpdate()
                ->firstOrFail();

            $title = $locked->title;
            $previousStatus = $locked->displayStatus();

            // Cancel any lingering pending claims if it was still overdue-available
            FoodClaim::where('food_listing_id', $locked->id)
                ->where('status', 'pending')
                ->update([
                    'status' => 'rejected',
                    'rejection_reason' => 'Listing expired and was removed by an administrator.',
                    'decision_at' => now(),
                ]);

            $locked->update(['status' => 'expired']);
            $locked->delete();

            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'expired_listing_removed',
                'entity_type' => 'food_listing',
                'entity_id' => $locked->id,
                'description' => "Administrator '{$admin->name}' removed {$previousStatus} food listing '{$title}' (#{$locked->id}).",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($locked->donor, new SurplusBiteNotification(
                title: 'Expired Listing Removed',
                message: "An administrator removed your expired listing '{$title}' from SurplusBite.",
                actionUrl: route('donor.listings.index'),
                icon: 'bi-trash3-fill',
                color: 'secondary',
                category: 'expiry'
            ));
        });
    }

    /**
     * Bulk remove all expired or overdue food listings as an administrator.
     */
    public function removeAllExpired(User $admin): int
    {
        if (!$admin->isAdmin()) {
            throw ValidationException::withMessages([
                'authorization' => ['Only administrators can remove expired listings.'],
            ]);
        }

        $expiredListings = FoodListing::expiredOrOverdue()->get();
        $removed = 0;

        foreach ($expiredListings as $listing) {
            $this->removeListingByAdmin($listing, $admin);
            $removed++;
        }

        return $removed;
    }
}
