<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Delivery;
use App\Models\FoodClaim;
use App\Models\FoodListing;
use App\Models\User;
use App\Notifications\SurplusBiteNotification;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ClaimService
{
    /**
     * Feature 7: Submit a food claim request as a verified NGO.
     * Uses pessimistic locking on the listing row to guarantee only valid,
     * non-expired, available donations can receive claims.
     *
     * Respects UNIQUE(food_listing_id, ngo_id): if the NGO previously cancelled
     * a claim on this listing, the existing row is updated back to 'pending'.
     *
     * @throws ValidationException
     */
    public function submitClaim(int $listingId, User $ngo, ?string $requestNotes = null): FoodClaim
    {
        if (!$ngo->isNgo() || !$ngo->is_verified) {
            throw ValidationException::withMessages([
                'authorization' => ['Only administrator-verified NGO / Charity accounts can submit food claim requests.'],
            ]);
        }

        try {
            return DB::transaction(function () use ($listingId, $ngo, $requestNotes) {
                // 1. Lock the target listing row
                $listing = FoodListing::where('id', $listingId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // 2. Verify listing is available and not expired
                if ($listing->status !== 'available') {
                    throw ValidationException::withMessages([
                        'status' => ["This donation listing is currently {$listing->status} and can no longer be claimed."],
                    ]);
                }

                if ($listing->expiry_date <= now()) {
                    $listing->update(['status' => 'expired']);
                    throw ValidationException::withMessages([
                        'expiry' => ['This food donation has passed its expiry deadline and cannot be claimed.'],
                    ]);
                }

                // 3. Check existing claim row for this (listing, ngo) pair
                $existing = FoodClaim::where('food_listing_id', $listing->id)
                    ->where('ngo_id', $ngo->id)
                    ->lockForUpdate()
                    ->first();

                if ($existing) {
                    if ($existing->status === 'cancelled') {
                        // Reuse the existing row instead of violating UNIQUE(food_listing_id, ngo_id)
                        $existing->update([
                            'status' => 'pending',
                            'request_notes' => $requestNotes,
                            'rejection_reason' => null,
                            'decision_at' => null,
                        ]);

                        ActivityLog::create([
                            'user_id' => $ngo->id,
                            'action' => 'claim_resubmitted',
                            'entity_type' => 'food_claim',
                            'entity_id' => $existing->id,
                            'description' => "NGO '{$ngo->name}' resubmitted claim request for '{$listing->title}'.",
                            'ip_address' => request()->ip(),
                        ]);

                        return $existing->fresh(['listing', 'ngo']);
                    }

                    $message = match ($existing->status) {
                        'pending' => 'You already have a pending claim request for this donation.',
                        'accepted' => 'Your claim for this donation has already been accepted.',
                        'completed' => 'This donation claim has already been completed.',
                        'rejected' => 'Your previous claim for this donation was rejected and cannot be resubmitted.',
                        default => "You already have a claim with status '{$existing->status}'.",
                    };

                    throw ValidationException::withMessages(['claim' => [$message]]);
                }

                // 4. Create a new pending claim
                $claim = FoodClaim::create([
                    'food_listing_id' => $listing->id,
                    'ngo_id' => $ngo->id,
                    'status' => 'pending',
                    'request_notes' => $requestNotes,
                ]);

                ActivityLog::create([
                    'user_id' => $ngo->id,
                    'action' => 'claim_submitted',
                    'entity_type' => 'food_claim',
                    'entity_id' => $claim->id,
                    'description' => "NGO '{$ngo->name}' requested food donation '{$listing->title}' (#{$listing->id}).",
                    'ip_address' => request()->ip(),
                ]);

                SurplusBiteNotification::sendSafe($listing->donor, new SurplusBiteNotification(
                    title: 'New Claim Request',
                    message: "{$ngo->name} requested your donation '{$listing->title}'. Review and respond promptly.",
                    actionUrl: route('donor.claims.index'),
                    icon: 'bi-inbox-fill',
                    color: 'warning',
                    category: 'claim'
                ));

                return $claim->fresh(['listing', 'ngo']);
            });
        } catch (QueryException $e) {
            // Gracefully handle duplicate key race condition (MySQL error 1062 / SQLSTATE 23000)
            if (($e->errorInfo[0] ?? null) === '23000') {
                throw ValidationException::withMessages([
                    'claim' => ['A claim request from your organization for this listing already exists.'],
                ]);
            }
            throw $e;
        }
    }

    /**
     * Allow an NGO to cancel their own pending claim request.
     *
     * @throws ValidationException
     */
    public function cancelClaim(FoodClaim $claim, User $ngo): FoodClaim
    {
        return DB::transaction(function () use ($claim, $ngo) {
            $locked = FoodClaim::with('listing')
                ->where('id', $claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($locked->ngo_id !== $ngo->id) {
                throw ValidationException::withMessages([
                    'authorization' => ['You are not authorized to cancel this claim request.'],
                ]);
            }

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => ["Only pending claims can be cancelled. Current status: {$locked->status}."],
                ]);
            }

            $locked->update([
                'status' => 'cancelled',
                'decision_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $ngo->id,
                'action' => 'claim_cancelled',
                'entity_type' => 'food_claim',
                'entity_id' => $locked->id,
                'description' => "NGO '{$ngo->name}' cancelled their pending claim on '{$locked->listing?->title}'.",
                'ip_address' => request()->ip(),
            ]);

            return $locked->fresh();
        });
    }

    /**
     * Feature 8: Concurrency-safe claim approval with pessimistic row-locking
     * and single-transaction safety.
     *
     * Atomically:
     * 1. Locks the food listing row (serializes concurrent donor accept requests)
     * 2. Verifies donor ownership, availability, and expiry
     * 3. Locks the claim row and accepts it
     * 4. Marks the listing as 'claimed'
     * 5. Auto-rejects all competing pending claims on the listing
     * 6. Creates the single Delivery record (UNIQUE food_listing_id & food_claim_id)
     * 7. Logs the decision to activity_logs
     *
     * @throws ValidationException
     */
    public function acceptClaim(int $listingId, int $claimId, User $donor): Delivery
    {
        try {
            return DB::transaction(function () use ($listingId, $claimId, $donor) {
                // 1. Lock the food listing row for update
                $listing = FoodListing::where('id', $listingId)
                    ->lockForUpdate()
                    ->firstOrFail();

                // 2. Authorization: verify logged-in user is the donor who owns this listing
                if ($listing->donor_id !== $donor->id) {
                    throw ValidationException::withMessages([
                        'authorization' => ['You are not authorized to accept claims for this food listing.'],
                    ]);
                }

                // 3. Verification: ensure listing is available and not expired
                if ($listing->status !== 'available') {
                    throw ValidationException::withMessages([
                        'status' => ["This donation listing is currently {$listing->status} and cannot be claimed."],
                    ]);
                }

                if ($listing->expiry_date <= now()) {
                    $listing->update(['status' => 'expired']);
                    throw ValidationException::withMessages([
                        'expiry' => ['This donation listing has expired and cannot be accepted.'],
                    ]);
                }

                // 4. Lock and verify that the claim belongs to THIS listing and is pending
                $claim = FoodClaim::with('ngo')
                    ->where('id', $claimId)
                    ->where('food_listing_id', $listing->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($claim->status !== 'pending') {
                    throw ValidationException::withMessages([
                        'claim_status' => ["This claim is already {$claim->status}."],
                    ]);
                }

                // 5. Accept this claim
                $claim->update([
                    'status' => 'accepted',
                    'decision_at' => now(),
                ]);

                // 6. Transition listing status to 'claimed'
                $listing->update([
                    'status' => 'claimed',
                ]);

                // 7. Automatically reject any competing pending claims on this listing
                $competingClaims = FoodClaim::with('ngo')
                    ->where('food_listing_id', $listing->id)
                    ->where('id', '!=', $claim->id)
                    ->where('status', 'pending')
                    ->get();

                $autoRejectedCount = $competingClaims->count();
                if ($autoRejectedCount > 0) {
                    FoodClaim::whereIn('id', $competingClaims->pluck('id'))
                        ->update([
                            'status' => 'rejected',
                            'rejection_reason' => 'Listing was awarded to another organization.',
                            'decision_at' => now(),
                        ]);
                }

                // 8. Create the Delivery record inside the transaction
                // Database-level UNIQUE(food_listing_id) & UNIQUE(food_claim_id) guarantee zero duplicates
                $delivery = Delivery::create([
                    'food_claim_id' => $claim->id,
                    'food_listing_id' => $listing->id,
                    'volunteer_id' => null,
                    'assigned_by' => null,
                    'status' => 'unassigned',
                    'pickup_address' => $listing->pickup_address,
                    'dropoff_address' => $claim->ngo?->address ?? 'To be determined by NGO',
                    'dropoff_latitude' => $claim->ngo?->latitude,
                    'dropoff_longitude' => $claim->ngo?->longitude,
                ]);

                // 9. Record audit trail (Feature 15)
                ActivityLog::create([
                    'user_id' => $donor->id,
                    'action' => 'claim_accepted',
                    'entity_type' => 'food_claim',
                    'entity_id' => $claim->id,
                    'description' => "Donor '{$donor->name}' awarded '{$listing->title}' to NGO '{$claim->ngo?->name}'. Auto-rejected {$autoRejectedCount} competing claim(s). Created Delivery #{$delivery->id}.",
                    'ip_address' => request()->ip(),
                ]);

                // Feature 12: Notify winning NGO & competing NGOs
                SurplusBiteNotification::sendSafe($claim->ngo, new SurplusBiteNotification(
                    title: 'Claim Accepted!',
                    message: "{$donor->name} awarded '{$listing->title}' to your organization. Delivery #{$delivery->id} is ready for volunteer assignment.",
                    actionUrl: route('deliveries.show', $delivery),
                    icon: 'bi-check-circle-fill',
                    color: 'success',
                    category: 'claim'
                ));

                foreach ($competingClaims as $comp) {
                    SurplusBiteNotification::sendSafe($comp->ngo, new SurplusBiteNotification(
                        title: 'Claim Not Selected',
                        message: "'{$listing->title}' was awarded to another organization. Browse other available donations nearby.",
                        actionUrl: route('discover.index'),
                        icon: 'bi-info-circle-fill',
                        color: 'secondary',
                        category: 'claim'
                    ));
                }

                return $delivery;
            });
        } catch (QueryException $e) {
            // Database-level UNIQUE constraint fallback against extreme race conditions
            if (($e->errorInfo[0] ?? null) === '23000') {
                throw ValidationException::withMessages([
                    'status' => ['This food donation was already claimed by another request. Please refresh the page.'],
                ]);
            }
            throw $e;
        }
    }

    /**
     * Reject an individual pending claim with a reason.
     *
     * @throws ValidationException
     */
    public function rejectClaim(FoodClaim $claim, User $donor, string $reason): FoodClaim
    {
        return DB::transaction(function () use ($claim, $donor, $reason) {
            $locked = FoodClaim::with(['listing', 'ngo'])
                ->where('id', $claim->id)
                ->lockForUpdate()
                ->firstOrFail();

            if (!$locked->listing || $locked->listing->donor_id !== $donor->id) {
                throw ValidationException::withMessages([
                    'authorization' => ['You are not authorized to reject claims for this food listing.'],
                ]);
            }

            if ($locked->status !== 'pending') {
                throw ValidationException::withMessages([
                    'status' => ["Only pending claims can be rejected. Current status: {$locked->status}."],
                ]);
            }

            $locked->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'decision_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $donor->id,
                'action' => 'claim_rejected',
                'entity_type' => 'food_claim',
                'entity_id' => $locked->id,
                'description' => "Donor '{$donor->name}' rejected claim from '{$locked->ngo?->name}' for '{$locked->listing->title}'. Reason: {$reason}",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($locked->ngo, new SurplusBiteNotification(
                title: 'Claim Request Rejected',
                message: "Your request for '{$locked->listing->title}' was declined. Reason: {$reason}",
                actionUrl: route('ngo.claims.index'),
                icon: 'bi-x-circle-fill',
                color: 'danger',
                category: 'claim'
            ));

            return $locked->fresh();
        });
    }
}
