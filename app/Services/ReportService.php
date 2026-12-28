<?php

namespace App\Services;

use App\Models\ActivityLog;
use App\Models\Delivery;
use App\Models\FoodListing;
use App\Models\Report;
use App\Models\Role;
use App\Models\User;
use App\Notifications\SurplusBiteNotification;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;

class ReportService
{
    /**
     * Submit a food safety violation or incident report and notify all administrators.
     *
     * @param array<string, mixed> $data
     */
    public function submitReport(array $data, User $reporter, ?UploadedFile $evidencePhoto = null): Report
    {
        $evidencePath = $evidencePhoto
            ? $evidencePhoto->store('report_evidence', 'public')
            : null;

        $report = DB::transaction(function () use ($data, $reporter, $evidencePath) {
            // Auto-infer reported user if linked to a listing and not explicitly provided
            $reportedUserId = $data['reported_user_id'] ?? null;
            if (!$reportedUserId && !empty($data['food_listing_id'])) {
                $listing = FoodListing::find($data['food_listing_id']);
                if ($listing && $listing->donor_id !== $reporter->id) {
                    $reportedUserId = $listing->donor_id;
                }
            }
            if (!$reportedUserId && !empty($data['delivery_id'])) {
                $delivery = Delivery::with('listing')->find($data['delivery_id']);
                if ($delivery && $delivery->volunteer_id && $delivery->volunteer_id !== $reporter->id) {
                    $reportedUserId = $delivery->volunteer_id;
                }
            }

            $report = Report::create([
                'reporter_id' => $reporter->id,
                'reported_user_id' => $reportedUserId,
                'food_listing_id' => $data['food_listing_id'] ?? null,
                'delivery_id' => $data['delivery_id'] ?? null,
                'report_type' => $data['report_type'],
                'description' => $data['description'],
                'evidence_photo' => $evidencePath,
                'status' => 'pending',
            ]);

            ActivityLog::create([
                'user_id' => $reporter->id,
                'action' => 'report_submitted',
                'entity_type' => 'report',
                'entity_id' => $report->id,
                'description' => "User '{$reporter->name}' submitted a '{$report->report_type}' report (#{$report->id}).",
                'ip_address' => request()->ip(),
            ]);

            return $report;
        });

        // Notify all active admins (Feature 12 integration)
        $admins = User::whereHas('role', fn ($q) => $q->where('slug', Role::ADMIN))
            ->where('status', 'active')
            ->get();

        $typeLabel = ucfirst(str_replace('_', ' ', $report->report_type));
        foreach ($admins as $admin) {
            SurplusBiteNotification::sendSafe($admin, new SurplusBiteNotification(
                title: "New {$typeLabel} Report",
                message: "{$reporter->name} filed Report #{$report->id}. Please review evidence and take action.",
                actionUrl: route('admin.reports.show', $report),
                icon: 'bi-shield-exclamation',
                color: 'danger',
                category: 'safety'
            ));
        }

        return $report;
    }

    /**
     * Update report status with admin investigation notes and notify the reporter.
     */
    public function resolveReport(Report $report, User $admin, string $status, string $notes): Report
    {
        $updated = DB::transaction(function () use ($report, $admin, $status, $notes) {
            $locked = Report::with('reporter')->where('id', $report->id)->lockForUpdate()->firstOrFail();

            $locked->update([
                'status' => $status,
                'resolved_by' => $admin->id,
                'resolution_notes' => $notes,
                'resolved_at' => in_array($status, ['resolved', 'dismissed'], true) ? now() : null,
            ]);

            ActivityLog::create([
                'user_id' => $admin->id,
                'action' => 'report_' . $status,
                'entity_type' => 'report',
                'entity_id' => $locked->id,
                'description' => "Admin '{$admin->name}' updated Report #{$locked->id} to '{$status}'. Notes: {$notes}",
                'ip_address' => request()->ip(),
            ]);

            return $locked->fresh(['reporter', 'resolver']);
        });

        // Notify reporter of status change (Feature 12 integration)
        $statusLabel = ucfirst(str_replace('_', ' ', $status));
        SurplusBiteNotification::sendSafe($updated->reporter, new SurplusBiteNotification(
            title: "Report #{$updated->id}: {$statusLabel}",
            message: "An administrator updated your report. Notes: {$notes}",
            actionUrl: route('reports.index'),
            icon: $status === 'resolved' ? 'bi-shield-check' : 'bi-info-circle-fill',
            color: $status === 'resolved' ? 'success' : ($status === 'dismissed' ? 'secondary' : 'warning'),
            category: 'safety'
        ));

        return $updated;
    }
}
