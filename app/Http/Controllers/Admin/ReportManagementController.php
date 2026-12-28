<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Report\ResolveReportRequest;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportManagementController extends Controller
{
    public function __construct(
        protected ReportService $reportService
    ) {}

    /**
     * Admin queue of food safety violations & delivery disputes.
     */
    public function index(Request $request): View
    {
        $status = $request->query('status', 'pending');

        $query = Report::with(['reporter.role', 'reportedUser', 'foodListing', 'delivery'])
            ->latest();

        if (in_array($status, ['pending', 'under_review', 'resolved', 'dismissed'], true)) {
            $query->where('status', $status);
        }

        $reports = $query->paginate(12)->withQueryString();

        $counts = [
            'pending' => Report::where('status', 'pending')->count(),
            'under_review' => Report::where('status', 'under_review')->count(),
            'resolved' => Report::where('status', 'resolved')->count(),
            'dismissed' => Report::where('status', 'dismissed')->count(),
            'all' => Report::count(),
        ];

        return view('admin.reports.index', compact('reports', 'counts', 'status'));
    }

    /**
     * Inspect a single report dossier with evidence photo & resolution controls.
     */
    public function show(Report $report): View
    {
        $report->load(['reporter.role', 'reportedUser.role', 'foodListing.donor', 'delivery.volunteer', 'resolver']);

        return view('admin.reports.show', compact('report'));
    }

    /**
     * Record admin investigation outcome and notify reporter.
     */
    public function resolve(ResolveReportRequest $request, Report $report): RedirectResponse
    {
        $this->reportService->resolveReport(
            $report,
            $request->user(),
            $request->validated('status'),
            $request->validated('resolution_notes')
        );

        return back()->with('success', "Report #{$report->id} updated and the reporter has been notified.");
    }
}
