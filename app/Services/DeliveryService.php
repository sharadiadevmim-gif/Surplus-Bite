<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Delivery;
use App\Models\ImpactLog;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SurplusBiteNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class DeliveryService
{
    /**
     * Feature 9: Volunteer self-claims an unassigned delivery job.
     * Uses pessimistic row-locking so two volunteers cannot claim the same delivery.
     *
     * @throws ValidationException
     */
    public function claimJob(int $deliveryId, User $volunteer): Delivery
    {
        if (!$volunteer->isVolunteer()) {
            throw ValidationException::withMessages([
                'authorization' => ['Only registered volunteer accounts can accept delivery jobs.'],
            ]);
        }

        return DB::transaction(function () use ($deliveryId, $volunteer) {
            $delivery = Delivery::with(['listing', 'claim'])
                ->where('id', $deliveryId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($delivery->status !== 'unassigned') {
                throw ValidationException::withMessages([
                    'status' => ['This delivery job is no longer available — it has already been assigned.'],
                ]);
            }

            if ($delivery->listing && $delivery->listing->status === 'cancelled') {
                throw ValidationException::withMessages([
                    'status' => ['The underlying food listing has been cancelled.'],
                ]);
            }

            $delivery->update([
                'volunteer_id' => $volunteer->id,
                'assigned_by' => $volunteer->id,
                'assigned_at' => now(),
                'status' => 'assigned',
            ]);

            ActivityLog::create([
                'user_id' => $volunteer->id,
                'action' => 'delivery_claimed',
                'entity_type' => 'delivery',
                'entity_id' => $delivery->id,
                'description' => "Volunteer '{$volunteer->name}' accepted Delivery #{$delivery->id} for '{$delivery->listing?->title}'.",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($delivery->listing?->donor, new SurplusBiteNotification(
                title: 'Volunteer Assigned',
                message: "{$volunteer->name} accepted Delivery #{$delivery->id} and will pick up '{$delivery->listing?->title}'.",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-bicycle',
                color: 'info',
                category: 'delivery'
            ));
            SurplusBiteNotification::sendSafe($delivery->claim?->ngo, new SurplusBiteNotification(
                title: 'Volunteer Assigned',
                message: "{$volunteer->name} is heading to pick up '{$delivery->listing?->title}' (Delivery #{$delivery->id}).",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-bicycle',
                color: 'info',
                category: 'delivery'
            ));

            return $delivery->fresh(['listing', 'claim', 'volunteer']);
        });
    }

    /**
     * Feature 9: Admin or owning NGO assigns (or reassigns) a volunteer to a delivery.
     *
     * @throws ValidationException
     */
    public function assignVolunteer(int $deliveryId, int $volunteerId, User $actor): Delivery
    {
        return DB::transaction(function () use ($deliveryId, $volunteerId, $actor) {
            $delivery = Delivery::with(['listing', 'claim'])
                ->where('id', $deliveryId)
                ->lockForUpdate()
                ->firstOrFail();

            $isOwningNgo = $actor->isNgo() && $delivery->claim?->ngo_id === $actor->id;
            if (!$actor->isAdmin() && !$isOwningNgo) {
                throw ValidationException::withMessages([
                    'authorization' => ['Only an administrator or the receiving NGO can assign a volunteer to this delivery.'],
                ]);
            }

            if (!in_array($delivery->status, ['unassigned', 'assigned'], true)) {
                throw ValidationException::withMessages([
                    'status' => ["Cannot assign volunteer while delivery is '{$delivery->status}'."],
                ]);
            }

            $volunteer = User::with('role')->findOrFail($volunteerId);
            if ($volunteer->role?->slug !== Role::VOLUNTEER || $volunteer->status !== 'active') {
                throw ValidationException::withMessages([
                    'volunteer_id' => ['Selected user must be an active volunteer account.'],
                ]);
            }

            $delivery->update([
                'volunteer_id' => $volunteer->id,
                'assigned_by' => $actor->id,
                'assigned_at' => now(),
                'status' => 'assigned',
            ]);

            ActivityLog::create([
                'user_id' => $actor->id,
                'action' => 'volunteer_assigned',
                'entity_type' => 'delivery',
                'entity_id' => $delivery->id,
                'description' => "User '{$actor->name}' assigned Volunteer '{$volunteer->name}' to Delivery #{$delivery->id}.",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($volunteer, new SurplusBiteNotification(
                title: 'New Delivery Assigned!',
                message: "You were assigned Delivery #{$delivery->id} for '{$delivery->listing?->title}'. Open route & QR details.",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-truck',
                color: 'primary',
                category: 'delivery'
            ));
            SurplusBiteNotification::sendSafe($delivery->listing?->donor, new SurplusBiteNotification(
                title: 'Volunteer Dispatched',
                message: "{$volunteer->name} has been assigned to pick up '{$delivery->listing?->title}'.",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-bicycle',
                color: 'info',
                category: 'delivery'
            ));

            return $delivery->fresh(['listing', 'claim', 'volunteer', 'assignedByUser']);
        });
    }

    /**
     * Feature 10 & 11: Verify single-use Pickup QR Token at the Donor's location.
     * Transitions delivery status from 'assigned' -> 'picked_up'.
     *
     * @throws ValidationException
     */
    public function verifyPickupQr(int $deliveryId, string $submittedToken, User $actor): Delivery
    {
        return DB::transaction(function () use ($deliveryId, $submittedToken, $actor) {
            $delivery = Delivery::with(['listing', 'claim'])
                ->where('id', $deliveryId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($delivery->volunteer_id !== $actor->id && !$actor->isAdmin()) {
                throw ValidationException::withMessages([
                    'authorization' => ['Only the assigned volunteer or an administrator can verify pickup.'],
                ]);
            }

            if ($delivery->pickup_verified_at !== null || $delivery->status !== 'assigned') {
                throw ValidationException::withMessages([
                    'status' => ["Pickup cannot be verified while delivery status is '{$delivery->status}'."],
                ]);
            }

            $cleanToken = trim($submittedToken);
            if (!hash_equals($delivery->pickup_qr_token, $cleanToken)) {
                throw ValidationException::withMessages([
                    'qr_token' => ['Invalid pickup QR code token. Please scan the Donor\'s pickup QR code again.'],
                ]);
            }

            $delivery->update([
                'status' => 'picked_up',
                'pickup_verified_at' => now(),
                'pickup_verified_by' => $actor->id,
                'picked_up_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $actor->id,
                'action' => 'pickup_verified',
                'entity_type' => 'delivery',
                'entity_id' => $delivery->id,
                'description' => "Pickup QR verified for Delivery #{$delivery->id} ('{$delivery->listing?->title}') by '{$actor->name}'. Food is now in transit.",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($delivery->claim?->ngo, new SurplusBiteNotification(
                title: 'Food In Transit!',
                message: "Pickup QR verified for '{$delivery->listing?->title}'. Keep your Dropoff QR code ready.",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-truck',
                color: 'primary',
                category: 'delivery'
            ));

            return $delivery->fresh(['listing', 'claim', 'volunteer']);
        });
    }

    /**
     * Feature 10 & 11: Verify single-use Dropoff QR Token at the NGO's location,
     * then atomically invoke completeDelivery().
     *
     * @throws ValidationException
     */
    public function verifyDropoffQr(int $deliveryId, string $submittedToken, User $actor, ?string $proofPhoto = null): Delivery
    {
        $delivery = Delivery::where('id', $deliveryId)->firstOrFail();

        if ($delivery->volunteer_id !== $actor->id && !$actor->isAdmin()) {
            throw ValidationException::withMessages([
                'authorization' => ['Only the assigned volunteer or an administrator can verify dropoff.'],
            ]);
        }

        if ($delivery->delivery_verified_at !== null || $delivery->status !== 'picked_up') {
            throw ValidationException::withMessages([
                'status' => ["Dropoff cannot be verified while delivery status is '{$delivery->status}'. Complete pickup first."],
            ]);
        }

        $cleanToken = trim($submittedToken);
        if (!hash_equals($delivery->delivery_qr_token, $cleanToken)) {
            throw ValidationException::withMessages([
                'qr_token' => ['Invalid dropoff QR code token. Please scan the NGO\'s delivery QR code again.'],
            ]);
        }

        return $this->completeDelivery($deliveryId, $actor, $proofPhoto);
    }

    /**
     * Atomically complete a delivery upon dropoff confirmation:
     * 1. Updates delivery status to 'delivered'
     * 2. Updates food listing status to 'completed'
     * 3. Updates food claim status to 'completed'
     * 4. Creates impact log entry (UNIQUE delivery_id ensures idempotency)
     * 5. Records audit log
     *
     * @throws ValidationException
     */
    public function completeDelivery(int $deliveryId, User $volunteer, ?string $proofPhoto = null): Delivery
    {
        return DB::transaction(function () use ($deliveryId, $volunteer, $proofPhoto) {
            $delivery = Delivery::with(['listing', 'claim'])
                ->where('id', $deliveryId)
                ->lockForUpdate()
                ->firstOrFail();

            if ($delivery->volunteer_id !== $volunteer->id && !$volunteer->isAdmin()) {
                throw ValidationException::withMessages([
                    'authorization' => ['Only the assigned volunteer or an administrator can confirm dropoff.'],
                ]);
            }

            if ($delivery->status !== 'picked_up') {
                throw ValidationException::withMessages([
                    'status' => ["Delivery cannot be completed while in '{$delivery->status}' status. It must be 'picked_up' first."],
                ]);
            }

            $listing = $delivery->listing;
            $claim = $delivery->claim;

            $delivery->update([
                'status' => 'delivered',
                'delivery_verified_at' => now(),
                'delivery_verified_by' => $volunteer->id,
                'delivered_at' => now(),
                'proof_photo' => $proofPhoto ?? $delivery->proof_photo,
            ]);

            $listing->update(['status' => 'completed']);
            $claim->update(['status' => 'completed']);

            $co2Factor = (float) config('surplusbite.impact.co2_factor_per_kg', 2.5);
            $co2Saved = round(((float) $listing->weight_kg) * $co2Factor, 2);

            ImpactLog::create([
                'food_listing_id' => $listing->id,
                'delivery_id' => $delivery->id,
                'donor_id' => $listing->donor_id,
                'ngo_id' => $claim->ngo_id,
                'weight_kg' => $listing->weight_kg,
                'estimated_meals' => $listing->estimated_servings,
                'co2_saved_kg' => $co2Saved,
                'completed_at' => now(),
            ]);

            ActivityLog::create([
                'user_id' => $volunteer->id,
                'action' => 'delivery_completed',
                'entity_type' => 'delivery',
                'entity_id' => $delivery->id,
                'description' => "Delivery #{$delivery->id} completed by '{$volunteer->name}'. Saved {$listing->weight_kg} kg ({$listing->estimated_servings} meals, {$co2Saved} kg CO₂).",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($listing->donor, new SurplusBiteNotification(
                title: 'Donation Delivered!',
                message: "'{$listing->title}' arrived safely! You prevented {$co2Saved} kg of CO₂ emissions.",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-trophy-fill',
                color: 'success',
                category: 'impact'
            ));
            SurplusBiteNotification::sendSafe($claim->ngo, new SurplusBiteNotification(
                title: 'Delivery Completed!',
                message: "Handover confirmed for '{$listing->title}' (~{$listing->estimated_servings} meals received).",
                actionUrl: route('deliveries.show', $delivery),
                icon: 'bi-check2-all',
                color: 'success',
                category: 'impact'
            ));

            return $delivery->fresh(['listing', 'claim', 'impactLog']);
        });
    }

    /**
     * Handle delivery failure gracefully to avoid stuck records due to UNIQUE(food_listing_id):
     * - If recoverable (e.g., volunteer flat tire before pickup): reopens existing delivery to 'unassigned'
     * - If terminal (e.g., food spoiled or donor no-show): cancels delivery, listing, and claim
     *
     * @throws ValidationException
     */
    public function handleDeliveryFailure(int $deliveryId, string $reason, bool $isRecoverable = true, ?User $actor = null): Delivery
    {
        return DB::transaction(function () use ($deliveryId, $reason, $isRecoverable, $actor) {
            $delivery = Delivery::with(['listing', 'claim'])
                ->where('id', $deliveryId)
                ->lockForUpdate()
                ->firstOrFail();

            if (in_array($delivery->status, ['delivered', 'failed'], true)) {
                throw ValidationException::withMessages([
                    'status' => ["Delivery is already '{$delivery->status}' and cannot be modified."],
                ]);
            }

            if ($isRecoverable && $delivery->status !== 'picked_up') {
                // Reset existing row to allow reassignment to a new volunteer
                $delivery->update([
                    'status' => 'unassigned',
                    'volunteer_id' => null,
                    'assigned_by' => null,
                    'assigned_at' => null,
                    'delivery_notes' => trim(($delivery->delivery_notes ? $delivery->delivery_notes . "\n" : '') . '[Reassigned]: ' . $reason),
                ]);

                $action = 'delivery_reopened';
                $desc = "Delivery #{$delivery->id} reopened to 'unassigned' for reassignment. Reason: {$reason}";
            } else {
                // Terminal failure (food is spoiled, destroyed, or expired)
                $delivery->update([
                    'status' => 'failed',
                    'delivery_notes' => trim(($delivery->delivery_notes ? $delivery->delivery_notes . "\n" : '') . '[Failed]: ' . $reason),
                ]);

                $delivery->listing->update(['status' => 'cancelled']);
                $delivery->claim->update(['status' => 'cancelled']);

                $action = 'delivery_failed';
                $desc = "Delivery #{$delivery->id} marked as 'failed' (listing & claim cancelled). Reason: {$reason}";
            }

            ActivityLog::create([
                'user_id' => $actor?->id ?? $delivery->volunteer_id,
                'action' => $action,
                'entity_type' => 'delivery',
                'entity_id' => $delivery->id,
                'description' => $desc,
                'ip_address' => request()->ip(),
            ]);

            return $delivery->fresh();
        });
    }
}
