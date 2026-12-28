<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Claim\RejectFoodClaimRequest;
use App\Models\FoodClaim;
use App\Services\ClaimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class ClaimDecisionController extends Controller
{
    public function __construct(
        protected ClaimService $claimService
    ) {}

    /**
     * Display incoming NGO claim requests across all listings owned by this donor.
     */
    public function index(Request $request): View
    {
        $donor = Auth::user();
        $status = $request->query('status', 'pending');

        $baseQuery = FoodClaim::whereHas('listing', fn ($q) => $q->where('donor_id', $donor->id));

        $claims = (clone $baseQuery)
            ->when(
                in_array($status, ['pending', 'accepted', 'completed', 'rejected', 'cancelled'], true),
                fn ($q) => $q->where('status', $status)
            )
            ->with([
                'ngo.verification',
                'listing' => fn ($q) => $q->with(['category', 'primaryImage', 'images'])
                    ->withCount(['claims as pending_claims_count' => fn ($cq) => $cq->where('status', 'pending')]),
                'delivery.volunteer',
            ])
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $counts = [
            'pending' => (clone $baseQuery)->where('status', 'pending')->count(),
            'accepted' => (clone $baseQuery)->where('status', 'accepted')->count(),
            'completed' => (clone $baseQuery)->where('status', 'completed')->count(),
            'rejected' => (clone $baseQuery)->where('status', 'rejected')->count(),
            'all' => (clone $baseQuery)->count(),
        ];

        return view('donor.claims.index', compact('claims', 'counts', 'status'));
    }

    /**
     * Feature 8: Concurrency-safe atomic claim acceptance.
     * Locks the listing row, accepts this claim, rejects competing claims,
     * and creates the single Delivery record.
     */
    public function accept(FoodClaim $claim): RedirectResponse
    {
        try {
            $delivery = $this->claimService->acceptClaim(
                $claim->food_listing_id,
                $claim->id,
                Auth::user()
            );

            return back()->with(
                'success',
                "Claim accepted! The donation is now reserved and Delivery #{$delivery->id} has been created (pickup QR token ready). Any competing pending requests were automatically rejected."
            );
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }

    /**
     * Reject a single pending claim request with a reason.
     */
    public function reject(RejectFoodClaimRequest $request, FoodClaim $claim): RedirectResponse
    {
        try {
            $this->claimService->rejectClaim(
                $claim,
                $request->user(),
                $request->validated('rejection_reason')
            );

            return back()->with('success', 'Claim request has been rejected and the NGO has been updated.');
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }
}
