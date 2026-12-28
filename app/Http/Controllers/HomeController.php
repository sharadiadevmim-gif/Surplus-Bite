<?php

namespace App\Http\Controllers;

use App\Models\FoodListing;
use App\Models\ImpactLog;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Display the SurplusBite landing page with impact metrics.
     */
    public function index(): View
    {
        $stats = [
            'total_kg_saved' => 0.0,
            'total_meals' => 0,
            'completed_donations' => 0,
            'available_listings' => 0,
        ];

        $recentListings = collect();

        // Safely retrieve metrics if tables are migrated
        try {
            if (Schema::hasTable('impact_logs')) {
                $stats['total_kg_saved'] = (float) ImpactLog::sum('weight_kg');
                $stats['total_meals'] = (int) ImpactLog::sum('estimated_meals');
                $stats['completed_donations'] = (int) ImpactLog::count();
            }

            if (Schema::hasTable('food_listings')) {
                $stats['available_listings'] = (int) FoodListing::available()->count();
                $recentListings = FoodListing::available()
                    ->with(['category', 'donor'])
                    ->latest()
                    ->take(6)
                    ->get();
            }
        } catch (\Throwable $e) {
            // Fallback gracefully if database is still being configured
        }

        return view('welcome', compact('stats', 'recentListings'));
    }
}
