<?php

namespace App\Http\Controllers\Volunteer;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Services\DeliveryService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class JobBoardController extends Controller
{
    public function __construct(
        protected DeliveryService $deliveryService
    ) {}

    /**
     * Feature 9: Volunteer delivery job board & personal assignments.
     */
    public function index(Request $request): View
    {
        $volunteer = Auth::user();
        $tab = $request->query('tab', 'available');

        $query = Delivery::with([
            'listing.donor',
            'listing.category',
            'listing.primaryImage',
            'listing.images',
            'claim.ngo',
            'impactLog',
        ]);

        switch ($tab) {
            case 'active':
                $query->where('volunteer_id', $volunteer->id)
                    ->whereIn('status', ['assigned', 'picked_up'])
                    ->latest('assigned_at');
                break;
            case 'completed':
                $query->where('volunteer_id', $volunteer->id)
                    ->where('status', 'delivered')
                    ->latest('delivered_at');
                break;
            case 'failed':
                $query->where('volunteer_id', $volunteer->id)
                    ->where('status', 'failed')
                    ->latest();
                break;
            case 'available':
            default:
                $tab = 'available';
                $query->where('status', 'unassigned')->latest();
                break;
        }

        $deliveries = $query->paginate(10)->withQueryString();

        $counts = [
            'available' => Delivery::where('status', 'unassigned')->count(),
            'active' => Delivery::where('volunteer_id', $volunteer->id)->whereIn('status', ['assigned', 'picked_up'])->count(),
            'completed' => Delivery::where('volunteer_id', $volunteer->id)->where('status', 'delivered')->count(),
            'failed' => Delivery::where('volunteer_id', $volunteer->id)->where('status', 'failed')->count(),
        ];

        return view('volunteer.deliveries.index', compact('deliveries', 'counts', 'tab'));
    }

    /**
     * Self-claim an unassigned delivery job atomically.
     */
    public function claim(Delivery $delivery): RedirectResponse
    {
        try {
            $claimed = $this->deliveryService->claimJob($delivery->id, Auth::user());

            return redirect()->route('deliveries.show', $claimed)
                ->with('success', "Delivery #{$claimed->id} assigned to you! Head to the donor location and scan their Pickup QR code.");
        } catch (ValidationException $e) {
            return back()->with('error', collect($e->errors())->flatten()->first());
        }
    }
}
