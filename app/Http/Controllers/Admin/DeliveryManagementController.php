<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Delivery;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DeliveryManagementController extends Controller
{
    /**
     * Admin delivery operations panel: monitor statuses and assign/reassign volunteers.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'all');

        $query = Delivery::with([
            'listing.donor',
            'claim.ngo',
            'volunteer',
            'impactLog',
        ])->latest();

        if (in_array($status, ['unassigned', 'assigned', 'picked_up', 'delivered', 'failed'], true)) {
            $query->where('status', $status);
        }

        $deliveries = $query->paginate(12)->withQueryString();

        $counts = [
            'all' => Delivery::count(),
            'unassigned' => Delivery::where('status', 'unassigned')->count(),
            'assigned' => Delivery::where('status', 'assigned')->count(),
            'picked_up' => Delivery::where('status', 'picked_up')->count(),
            'delivered' => Delivery::where('status', 'delivered')->count(),
            'failed' => Delivery::where('status', 'failed')->count(),
        ];

        $volunteers = User::whereHas('role', fn ($q) => $q->where('slug', Role::VOLUNTEER))
            ->where('status', 'active')
            ->orderBy('name')
            ->get();

        return view('admin.deliveries.index', compact('deliveries', 'counts', 'status', 'volunteers'));
    }
}
