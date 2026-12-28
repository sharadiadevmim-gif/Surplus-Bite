<?php

namespace App\Http\Controllers;

use App\Http\Requests\Report\StoreReportRequest;
use App\Models\Delivery;
use App\Models\FoodListing;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Feature 13: Show the authenticated user's submitted safety/incident reports.
     */
    public function index(): View
    {
        $reports = Report::with(['foodListing', 'delivery', 'resolver'])
            ->where('reporter_id', Auth::id())
            ->latest()
            ->paginate(10);

        return view('reports.index', compact('reports'));
    }

    /**
     * Show form to file a new food safety violation or delivery incident report.
     */
    public function create(Request $request): View
    {
        $listing = $request->query('listing_id')
            ? FoodListing::find($request->query('listing_id'))
            : null;
        $delivery = $request->query('delivery_id')
            ? Delivery::with('listing')->find($request->query('delivery_id'))
            : null;

        return view('reports.create', compact('listing', 'delivery'));
    }

    /**
     * Persist report with optional evidence photo and alert admins.
     */
    public function store(StoreReportRequest $request): RedirectResponse
    {
        $report = $this->reportService->submitReport(
            $request->validated(),
            $request->user(),
            $request->file('evidence_photo')
        );

        return redirect()->route('reports.index')
            ->with('success', "Report #{$report->id} submitted successfully. Our administrators have been notified and will review it shortly.");
    }
}
