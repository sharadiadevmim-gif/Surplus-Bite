<?php

namespace App\Http\Controllers\Ngo;

use App\Http\Controllers\Controller;
use App\Http\Requests\Claim\StoreFoodClaimRequest;
use App\Models\FoodClaim;
use App\Models\FoodListing;
use App\Services\ClaimService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FoodClaimController extends Controller
{
    public function __construct(
        protected ClaimService $claimService
    ) {}

    /**
     * Display the authenticated NGO's submitted claim requests.
     */
    public function index(Request $request): View
    {
        $ngo = Auth::user();
        $status = $request->query('status', 'all');

        $query = FoodClaim::with([
            'listing.category',
            'listing.donor',
            'listing.primaryImage',
            'listing.images',
            'delivery.volunteer',
        ])
            ->where('ngo_id', $ngo->id)
            ->latest();

        if (in_array($status, ['pending', 'accepted', 'completed', 'rejected', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        $claims = $query->paginate(10)->withQueryString();

        $counts = [
            'all' => FoodClaim::where('ngo_id', $ngo->id)->count(),
            'pending' => FoodClaim::where('ngo_id', $ngo->id)->where('status', 'pending')->count(),
            'accepted' => FoodClaim::where('ngo_id', $ngo->id)->where('status', 'accepted')->count(),
            'completed' => FoodClaim::where('ngo_id', $ngo->id)->where('status', 'completed')->count(),
            'rejected' => FoodClaim::where('ngo_id', $ngo->id)->where('status', 'rejected')->count(),
            'cancelled' => FoodClaim::where('ngo_id', $ngo->id)->where('status', 'cancelled')->count(),
        ];

        return view('ngo.claims.index', compact('claims', 'counts', 'status'));
    }

    /**
     * Submit a new claim request for an available food listing (Feature 7).
     */
    public function store(StoreFoodClaimRequest $request, FoodListing $listing): RedirectResponse
    {
        try {
            $claim = $this->claimService->submitClaim(
                $listing->id,
                $request->user(),
                $request->validated('request_notes')
            );

            return redirect()->route('ngo.claims.index', ['status' => 'pending'])
                ->with('success', "Claim request submitted for '{$listing->title}'! Waiting for donor confirmation.");
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        }
    }

    /**
     * Cancel a pending claim request owned by the authenticated NGO.
     */
    public function cancel(FoodClaim $claim): RedirectResponse
    {
        try {
            $this->claimService->cancelClaim($claim, Auth::user());

            return back()->with('success', 'Your pending claim request has been cancelled.');
        } catch (ValidationException $e) {
            return back()->withErrors($e->errors());
        }
    }
}
