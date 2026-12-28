<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Services\ImpactAnalyticsService;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ActivityLogController extends Controller
{
    /**
     * Feature 15: Filterable system-wide audit trail viewer.
     */
    public function index(Request $request): View
    {
        $entityType = $request->query('entity_type', 'all');
        $action = $request->query('action', 'all');
        $search = trim((string) $request->query('search', ''));

        $query = ActivityLog::with('user.role')->latest('created_at');

        if ($entityType !== 'all') {
            $query->where('entity_type', $entityType);
        }

        if ($action !== 'all') {
            $query->where('action', $action);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('description', 'like', "%{$search}%")
                  ->orWhere('action', 'like', "%{$search}%")
                  ->orWhereHas('user', fn ($uq) => $uq->where('name', 'like', "%{$search}%")->orWhere('email', 'like', "%{$search}%"));
            });
        }

        $logs = $query->paginate(20)->withQueryString();

        $entityTypes = ActivityLog::select('entity_type')->distinct()->orderBy('entity_type')->pluck('entity_type');
        $actions = ActivityLog::select('action')->distinct()->orderBy('action')->pluck('action');

        return view('admin.audit-logs.index', compact('logs', 'entityTypes', 'actions', 'entityType', 'action', 'search'));
    }

    /**
     * Export the activity audit log as CSV.
     */
    public function exportCsv(): StreamedResponse
    {
        $filename = 'surplusbite_audit_logs_' . now()->format('Y-m-d') . '.csv';

        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Timestamp', 'Actor', 'Action', 'Entity Type', 'Entity ID', 'Description', 'IP Address']);

            ActivityLog::with('user')
                ->latest('created_at')
                ->chunk(250, function ($rows) use ($handle) {
                    foreach ($rows as $row) {
                        fputcsv($handle, [
                            $row->id,
                            $row->created_at?->toDateTimeString(),
                            ImpactAnalyticsService::safeCsvCell($row->user?->name ?? 'System'),
                            ImpactAnalyticsService::safeCsvCell($row->action),
                            ImpactAnalyticsService::safeCsvCell($row->entity_type),
                            $row->entity_id,
                            ImpactAnalyticsService::safeCsvCell($row->description),
                            $row->ip_address,
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
