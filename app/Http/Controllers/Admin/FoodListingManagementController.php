<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FoodListing;
use App\Services\ListingExpiryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class FoodListingManagementController extends Controller
{
    public function __construct(
        protected ListingExpiryService $expiryService
    ) {}

    /**
     * Admin console to review all food listings (especially Expired / Unavailable)
     * and remove them individually or in bulk.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'expired');
        $search = trim((string) $request->query('search', ''));

        $query = FoodListing::with(['donor', 'category', 'primaryImage', 'images'])
            ->latest('expiry_date');

        switch ($status) {
            case 'expired':
                $query->expiredOrOverdue();
                break;
            case 'available':
                $query->available();
                break;
            case 'claimed':
            case 'completed':
            case 'cancelled':
                $query->where('status', $status);
                break;
            case 'all':
            default:
                $status = 'all';
                break;
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('city', 'like', "%{$search}%")
                  ->orWhereHas('donor', fn ($dq) => $dq->where('name', 'like', "%{$search}%"));
            });
        }

        $listings = $query->paginate(12)->withQueryString();

        $counts = [
            'all' => FoodListing::count(),
            'expired' => FoodListing::expiredOrOverdue()->count(),
            'overdue_pending' => FoodListing::expiredPendingUpdate()->count(),
            'available' => FoodListing::available()->count(),
            'claimed' => FoodListing::where('status', 'claimed')->count(),
            'completed' => FoodListing::where('status', 'completed')->count(),
            'cancelled' => FoodListing::where('status', 'cancelled')->count(),
        ];

        return view('admin.listings.index', compact('listings', 'counts', 'status', 'search'));
    }

    /**
     * Remove a single expired or unavailable food listing.
     */
    public function destroy(FoodListing $listing): RedirectResponse
    {
        try {
            $title = $listing->title;
            $this->expiryService->removeListingByAdmin($listing, Auth::user());

            return back()->with('success', "Expired / unavailable listing '{$title}' has been removed from SurplusBite.");
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }

    /**
     * Bulk remove all expired / overdue listings in one click.
     */
    public function purgeExpired(): RedirectResponse
    {
        try {
            $removed = $this->expiryService->removeAllExpired(Auth::user());

            if ($removed === 0) {
                return back()->with('info', 'No expired or overdue food listings to remove.');
            }

            return back()->with('success', "Removed {$removed} expired / unavailable food listing(s) from the platform.");
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }
}
