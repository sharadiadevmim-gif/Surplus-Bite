<?php

namespace App\Http\Controllers;

use App\Http\Requests\Delivery\AssignVolunteerRequest;
use App\Http\Requests\Delivery\ReportDeliveryFailureRequest;
use App\Http\Requests\Delivery\VerifyQrTokenRequest;
use App\Models\Delivery;
use App\Models\Role;
use App\Models\User;
use App\Services\DeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class DeliveryController extends Controller
{
    public function __construct(
        protected DeliveryService $deliveryService
    ) {}

    /**
     * Features 9, 10 & 11: Unified delivery tracking, route map & QR handover page.
     * Visible to Admin, owning Donor, owning NGO, assigned Volunteer, or any Volunteer previewing an unassigned job.
     */
    public function show(Delivery $delivery): View
    {
        $delivery->load([
            'listing.donor',
            'listing.category',
            'listing.primaryImage',
            'listing.images',
            'claim.ngo',
            'volunteer',
            'assignedByUser',
            'pickupVerifier',
            'deliveryVerifier',
            'impactLog',
        ]);

        $user = Auth::user();
        $isStakeholder = $user->isAdmin()
            || $delivery->listing?->donor_id === $user->id
            || $delivery->claim?->ngo_id === $user->id
            || $delivery->volunteer_id === $user->id
            || ($user->isVolunteer() && $delivery->status === 'unassigned');

        if (!$isStakeholder) {
            abort(403, 'You are not authorized to view this delivery record.');
        }

        $canAssignVolunteer = ($user->isAdmin() || ($user->isNgo() && $delivery->claim?->ngo_id === $user->id))
            && in_array($delivery->status, ['unassigned', 'assigned'], true);

        $volunteers = $canAssignVolunteer
            ? User::whereHas('role', fn ($q) => $q->where('slug', Role::VOLUNTEER))
                ->where('status', 'active')
                ->orderBy('name')
                ->get()
            : collect();

        $canShowPickupQr = ($user->isAdmin() || $delivery->listing?->donor_id === $user->id);
        $canShowDropoffQr = ($user->isAdmin() || $delivery->claim?->ngo_id === $user->id);
        $canScanQr = ($user->isAdmin() || $delivery->volunteer_id === $user->id);
        $canReportFailure = ($user->isAdmin()
            || $delivery->volunteer_id === $user->id
            || ($user->isNgo() && $delivery->claim?->ngo_id === $user->id))
            && !in_array($delivery->status, ['delivered', 'failed'], true);

        return view('deliveries.show', compact(
            'delivery',
            'volunteers',
            'canAssignVolunteer',
            'canShowPickupQr',
            'canShowDropoffQr',
            'canScanQr',
            'canReportFailure'
        ));
    }

    /**
     * Feature 9: Admin or owning NGO assigns/reassigns a volunteer.
     */
    public function assign(AssignVolunteerRequest $request, Delivery $delivery): RedirectResponse
    {
        try {
            $updated = $this->deliveryService->assignVolunteer(
                $delivery->id,
                (int) $request->validated('volunteer_id'),
                $request->user()
            );

            return back()->with('success', "Volunteer '{$updated->volunteer?->name}' has been assigned to Delivery #{$updated->id}.");
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }

    /**
     * Feature 11: Verify single-use Pickup QR token (assigned -> picked_up).
     */
    public function verifyPickup(VerifyQrTokenRequest $request, Delivery $delivery): RedirectResponse
    {
        try {
            $this->deliveryService->verifyPickupQr(
                $delivery->id,
                $request->validated('qr_token'),
                $request->user()
            );

            return back()->with('success', 'Pickup QR verified! Food is now marked as Picked Up / In Transit.');
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }

    /**
     * Feature 11: Verify single-use Dropoff QR token and atomically complete delivery + create ImpactLog.
     */
    public function verifyDropoff(VerifyQrTokenRequest $request, Delivery $delivery): RedirectResponse
    {
        $proofPath = null;
        if ($request->hasFile('proof_photo')) {
            $proofPath = $request->file('proof_photo')->store('delivery_proofs', 'public');
        }

        try {
            $completed = $this->deliveryService->verifyDropoffQr(
                $delivery->id,
                $request->validated('qr_token'),
                $request->user(),
                $proofPath
            );

            $co2 = $completed->impactLog?->co2_saved_kg ?? 0;
            return back()->with(
                'success',
                "Delivery completed & QR verified! Listing and claim marked completed, and {$completed->impactLog?->weight_kg} kg ({$co2} kg CO₂ saved) logged to impact tracker."
            );
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }

    /**
     * Handle recoverable (reopen to unassigned) or terminal (fail + cancel listing/claim) delivery issue.
     */
    public function reportFailure(ReportDeliveryFailureRequest $request, Delivery $delivery): RedirectResponse
    {
        try {
            $isRecoverable = $request->validated('failure_type') === 'recoverable';
            $updated = $this->deliveryService->handleDeliveryFailure(
                $delivery->id,
                $request->validated('reason'),
                $isRecoverable,
                $request->user()
            );

            $msg = $updated->status === 'unassigned'
                ? "Delivery #{$updated->id} has been reopened to 'Unassigned' so another volunteer can pick it up."
                : "Delivery #{$updated->id} marked as Failed. The associated listing and claim have been cancelled.";

            return back()->with('warning', $msg);
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }
}
