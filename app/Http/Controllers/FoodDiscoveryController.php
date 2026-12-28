<?php

namespace App\Http\Controllers;

use App\Http\Requests\Discovery\DiscoverFoodRequest;
use App\Models\FoodListing;
use App\Services\FoodDiscoveryService;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class FoodDiscoveryController extends Controller
{
    public function __construct(
        protected FoodDiscoveryService $discoveryService
    ) {}

    /**
     * Feature 5: Search & filter surplus food listings (with toggleable inline map preview).
     */
    public function index(DiscoverFoodRequest $request): View
    {
        $filters = $request->filters();
        $listings = $this->discoveryService->search($filters, 9);
        $markers = $this->discoveryService->getMapMarkers($filters, 150);
        $options = $this->discoveryService->getFilterOptions();
        $mapCenter = $this->discoveryService->resolveMapCenter($filters, $markers, Auth::user());

        return view('discover.index', [
            'listings' => $listings,
            'markers' => $markers,
            'filters' => $filters,
            'mapCenter' => $mapCenter,
            ...$options,
        ]);
    }

    /**
     * Feature 6: Full-width interactive Leaflet.js map-based food discovery.
     */
    public function map(DiscoverFoodRequest $request): View
    {
        $filters = $request->filters();
        $markers = $this->discoveryService->getMapMarkers($filters, 200);
        $options = $this->discoveryService->getFilterOptions();
        $mapCenter = $this->discoveryService->resolveMapCenter($filters, $markers, Auth::user());

        return view('discover.map', [
            'markers' => $markers,
            'filters' => $filters,
            'mapCenter' => $mapCenter,
            ...$options,
        ]);
    }

    /**
     * JSON endpoint returning filtered Leaflet map markers dynamically.
     */
    public function markers(DiscoverFoodRequest $request): JsonResponse
    {
        $filters = $request->filters();
        $markers = $this->discoveryService->getMapMarkers($filters, 200);

        return response()->json([
            'count' => $markers->count(),
            'filters' => $filters,
            'markers' => $markers->values(),
        ]);
    }

    /**
     * Public detail view for a surplus food listing.
     */
    public function show(FoodListing $listing): View
    {
        $listing->load([
            'category',
            'dietaryTags',
            'images',
            'primaryImage',
            'donor.verification',
        ]);

        // Allow public viewing of available AND expired/unavailable listings (claiming is disabled).
        // Restrict cancelled/completed/claimed items to owner or admin.
        if (!in_array($listing->status, ['available', 'expired'], true)) {
            $user = Auth::user();
            $canInspect = $user && ($user->isAdmin() || $user->id === $listing->donor_id);
            if (!$canInspect) {
                abort(404, 'This food listing is no longer available.');
            }
        }

        // Load up to 3 other nearby available listings
        $relatedListings = FoodListing::available()
            ->where('id', '!=', $listing->id)
            ->with(['category', 'primaryImage', 'images'])
            ->nearby((float) $listing->latitude, (float) $listing->longitude, 25)
            ->orderBy('distance', 'asc')
            ->limit(3)
            ->get();

        // Check if logged-in NGO already has a claim record on this listing
        $existingClaim = null;
        if (Auth::check() && Auth::user()->isNgo()) {
            $existingClaim = $listing->claims()->where('ngo_id', Auth::id())->first();
        }

        $pendingClaimsCount = $listing->claims()->where('status', 'pending')->count();

        return view('discover.show', compact('listing', 'relatedListings', 'existingClaim', 'pendingClaimsCount'));
    }
}
