<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\AdminAnalyticsService;
use Illuminate\View\View;

class AnalyticsController extends Controller
{
    public function __construct(
        protected AdminAnalyticsService $analyticsService
    ) {}

    /**
     * Feature 15: Comprehensive platform analytics & KPI charts for administrators.
     */
    public function index(): View
    {
        $data = $this->analyticsService->getOverview();

        return view('admin.analytics.index', $data);
    }
}
