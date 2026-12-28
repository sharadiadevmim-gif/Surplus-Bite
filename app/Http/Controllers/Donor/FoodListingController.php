<?php

namespace App\Http\Controllers\Donor;

use App\Http\Controllers\Controller;
use App\Http\Requests\FoodListing\StoreFoodListingRequest;
use App\Http\Requests\FoodListing\UpdateFoodListingRequest;
use App\Models\DietaryTag;
use App\Models\FoodCategory;
use App\Models\FoodListing;
use App\Services\FoodListingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FoodListingController extends Controller
{
    public function __construct(
        protected FoodListingService $listingService
    ) {}

    /**
     * Display a listing of the donor's surplus food donations.
     */
    public function index(Request $request): View
    {
        $donor = Auth::user();
        $status = $request->query('status', 'all');
        $search = $request->query('search');

        $query = FoodListing::with(['category', 'primaryImage', 'claims'])
            ->where('donor_id', $donor->id)
            ->latest();

        if (in_array($status, ['available', 'claimed', 'completed', 'expired', 'cancelled'], true)) {
            $query->where('status', $status);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhere('pickup_address', 'like', "%{$search}%");
            });
        }

        $listings = $query->paginate(9)->withQueryString();

        $counts = [
            'all' => FoodListing::where('donor_id', $donor->id)->count(),
            'available' => FoodListing::where('donor_id', $donor->id)->where('status', 'available')->count(),
            'claimed' => FoodListing::where('donor_id', $donor->id)->where('status', 'claimed')->count(),
            'completed' => FoodListing::where('donor_id', $donor->id)->where('status', 'completed')->count(),
            'expired' => FoodListing::where('donor_id', $donor->id)->where('status', 'expired')->count(),
            'cancelled' => FoodListing::where('donor_id', $donor->id)->where('status', 'cancelled')->count(),
        ];

        return view('donor.listings.index', compact('listings', 'counts', 'status', 'search'));
    }

    /**
     * Show the form for creating a new surplus food listing.
     */
    public function create(): View
    {
        $categories = FoodCategory::where('is_active', true)->orderBy('name')->get();
        $dietaryTags = DietaryTag::orderBy('name')->get();
        $donor = Auth::user();

        // Default map coordinates: donor profile location or Metropolis default
        $defaultLat = $donor->latitude ?? 40.7128;
        $defaultLng = $donor->longitude ?? -74.0060;
        $defaultAddress = $donor->address ?? '';
        $defaultCity = $donor->city ?? 'Metropolis';

        return view('donor.listings.create', compact(
            'categories', 
            'dietaryTags', 
            'defaultLat', 
            'defaultLng', 
            'defaultAddress', 
            'defaultCity'
        ));
    }

    /**
     * Store a newly created surplus food listing in storage.
     */
    public function store(StoreFoodListingRequest $request): RedirectResponse
    {
        $listing = $this->listingService->createListing(
            $request->validated(),
            $request->user(),
            $request->file('photos', [])
        );

        return redirect()->route('donor.listings.show', $listing)
            ->with('success', "Food donation listing '{$listing->title}' published successfully!");
    }

    /**
     * Display the specified food listing.
     */
    public function show(FoodListing $listing): View
    {
        $this->authorizeListingAccess($listing);

        $listing->load([
            'category', 
            'dietaryTags', 
            'images', 
            'claims.ngo', 
            'delivery.volunteer'
        ]);

        return view('donor.listings.show', compact('listing'));
    }

    /**
     * Show the form for editing the specified food listing.
     */
    public function edit(FoodListing $listing): View|RedirectResponse
    {
        $this->authorizeListingAccess($listing);

        if ($listing->status !== 'available') {
            return redirect()->route('donor.listings.show', $listing)
                ->with('warning', "This listing cannot be edited because its current status is '{$listing->status}'.");
        }

        $categories = FoodCategory::where('is_active', true)->orderBy('name')->get();
        $dietaryTags = DietaryTag::orderBy('name')->get();
        $selectedTags = $listing->dietaryTags->pluck('id')->toArray();

        return view('donor.listings.edit', compact('listing', 'categories', 'dietaryTags', 'selectedTags'));
    }

    /**
     * Update the specified food listing in storage.
     */
    public function update(UpdateFoodListingRequest $request, FoodListing $listing): RedirectResponse
    {
        $updated = $this->listingService->updateListing(
            $listing,
            $request->validated(),
            $request->file('photos', []),
            $request->input('deleted_photos', [])
        );

        return redirect()->route('donor.listings.show', $updated)
            ->with('success', "Listing '{$updated->title}' has been successfully updated.");
    }

    /**
     * Cancel an available food listing.
     */
    public function destroy(FoodListing $listing): RedirectResponse
    {
        $this->authorizeListingAccess($listing);

        $this->listingService->cancelListing($listing, Auth::user());

        return redirect()->route('donor.listings.index')
            ->with('success', "Food donation listing '{$listing->title}' has been cancelled.");
    }

    /**
     * Ensure the authenticated user owns this listing.
     */
    protected function authorizeListingAccess(FoodListing $listing): void
    {
        if ($listing->donor_id !== Auth::id()) {
            abort(403, 'Unauthorized access to this food donation listing.');
        }
    }
}
