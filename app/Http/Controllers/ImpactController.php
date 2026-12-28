<?php

namespace App\Http\Controllers;

use App\Models\ImpactLog;
use App\Services\ImpactAnalyticsService;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ImpactController extends Controller
{
    public function __construct(
        protected ImpactAnalyticsService $impactService
    ) {}

    /**
     * Feature 14: Public & personalized food waste reduction and CO2 impact dashboard.
     */
    public function index(): View
    {
        $data = $this->impactService->getDashboardData(Auth::user(), 6);

        return view('impact.index', $data);
    }

    /**
     * Stream an RFC-4180 CSV export of impact records (formula-injection protected).
     */
    public function exportCsv(): StreamedResponse
    {
        $filename = 'surplusbite_impact_report_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Log ID',
                'Food Listing',
                'Category',
                'Donor',
                'Receiving NGO',
                'Weight (kg)',
                'Estimated Meals',
                'CO2 Saved (kg)',
                'Completed At',
            ]);

            ImpactLog::with(['listing.category', 'donor', 'ngo'])
                ->latest('completed_at')
                ->chunk(200, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            ImpactAnalyticsService::safeCsvCell($row->listing?->title),
                            ImpactAnalyticsService::safeCsvCell($row->listing?->category?->name),
                            ImpactAnalyticsService::safeCsvCell($row->donor?->name),
                            ImpactAnalyticsService::safeCsvCell($row->ngo?->name),
                            number_format((float) $row->weight_kg, 2, '.', ''),
                            (int) $row->estimated_meals,
                            number_format((float) $row->co2_saved_kg, 2, '.', ''),
                            $row->completed_at?->toDateTimeString(),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
