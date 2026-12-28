<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\User;
use App\Models\UserVerification;
use App\Notifications\SurplusBiteNotification;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class VerificationService
{
    /**
     * Approve a donor or NGO verification request.
     */
    public function approve(UserVerification $verification, User $admin): UserVerification
    {
        return DB::transaction(function () use ($verification, $admin) {
            // Lock row for concurrency safety
            $record = UserVerification::where('id', $verification->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($record->status === 'approved') {
                throw ValidationException::withMessages([
                    'status' => ['This organization account has already been verified.']
                ]);
            }

            $record->update([
                'status' => 'approved',
                'verified_by' => $admin->id,
                'verified_at' => now(),
                'rejection_reason' => null,
            ]);

            // Audit log the admin action (Feature 15)
            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'verification_approved',
                'entity_type' => 'user_verification',
                'entity_id' => $record->id,
                'description' => "Administrator approved verification for {$record->organization_name} (User #{$record->user_id}).",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($record->user, new SurplusBiteNotification(
                title: 'Account Verified!',
                message: "Your organization '{$record->organization_name}' has been approved by an administrator. Full platform features are now unlocked.",
                actionUrl: route('dashboard'),
                icon: 'bi-patch-check-fill',
                color: 'success',
                category: 'verification'
            ));

            return $record->fresh();
        });
    }

    /**
     * Reject a donor or NGO verification request with an audit trail.
     */
    public function reject(UserVerification $verification, User $admin, string $reason): UserVerification
    {
        return DB::transaction(function () use ($verification, $admin, $reason) {
            $record = UserVerification::where('id', $verification->id)
                ->lockForUpdate()
                ->firstOrFail();

            $record->update([
                'status' => 'rejected',
                'rejection_reason' => $reason,
                'verified_by' => $admin->id,
                'verified_at' => now(),
            ]);

            // Audit log the rejection (Feature 15)
            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'verification_rejected',
                'entity_type' => 'user_verification',
                'entity_id' => $record->id,
                'description' => "Administrator rejected verification for {$record->organization_name}. Reason: {$reason}",
                'ip_address' => request()->ip(),
            ]);

            SurplusBiteNotification::sendSafe($record->user, new SurplusBiteNotification(
                title: 'Verification Needs Attention',
                message: "Your application for '{$record->organization_name}' was rejected. Reason: {$reason}",
                actionUrl: route('verification.notice'),
                icon: 'bi-x-circle-fill',
                color: 'danger',
                category: 'verification'
            ));

            return $record->fresh();
        });
    }
}
