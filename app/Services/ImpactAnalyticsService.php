<?php

namespace App\Services;

use App\Models\ImpactLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class ImpactAnalyticsService
{
    /**
     * Compute platform-wide totals, monthly Chart.js trends, category breakdown,
     * leaderboards, and optional personalized stats for the authenticated user.
     *
     * @return array<string, mixed>
     */
    public function getDashboardData(?User $user = null, int $months = 6): array
    {
        $totals = [
            'weight_kg' => (float) ImpactLog::sum('weight_kg'),
            'estimated_meals' => (int) ImpactLog::sum('estimated_meals'),
            'co2_saved_kg' => (float) ImpactLog::sum('co2_saved_kg'),
            'completed_deliveries' => ImpactLog::count(),
        ];

        // Relatable sustainability equivalents
        $equivalents = [
            // Avg passenger car emits ~0.192 kg CO2 per km => ~5.2 km per kg CO2
            'car_km_avoided' => round($totals['co2_saved_kg'] * 5.2, 0),
            // One mature tree absorbs ~21 kg CO2 per year
            'trees_equivalent' => round($totals['co2_saved_kg'] / 21, 1),
        ];

        $monthlyTrend = $this->getMonthlyTrend($months);
        $categoryBreakdown = $this->getCategoryBreakdown();
        $topDonors = $this->getTopDonors(5);
        $topNgos = $this->getTopNgos(5);

        $recentImpacts = ImpactLog::with(['listing.category', 'donor', 'ngo'])
            ->latest('completed_at')
            ->take(10)
            ->get();

        $personalStats = null;
        if ($user && ($user->isDonor() || $user->isNgo())) {
            $column = $user->isDonor() ? 'donor_id' : 'ngo_id';
            $personalStats = [
                'role_label' => $user->isDonor() ? 'Donated' : 'Received',
                'weight_kg' => (float) ImpactLog::where($column, $user->id)->sum('weight_kg'),
                'estimated_meals' => (int) ImpactLog::where($column, $user->id)->sum('estimated_meals'),
                'co2_saved_kg' => (float) ImpactLog::where($column, $user->id)->sum('co2_saved_kg'),
                'completed_deliveries' => ImpactLog::where($column, $user->id)->count(),
            ];
        }

        return compact(
            'totals',
            'equivalents',
            'monthlyTrend',
            'categoryBreakdown',
            'topDonors',
            'topNgos',
            'recentImpacts',
            'personalStats'
        );
    }

    /**
     * Build zero-filled monthly arrays for Chart.js (portable across MySQL strict mode & SQLite).
     *
     * @return array{labels: array<string>, weight_kg: array<float>, meals: array<int>, co2_kg: array<float>}
     */
    public function getMonthlyTrend(int $months = 6): array
    {
        $start = now()->startOfMonth()->subMonths($months - 1);
        $logs = ImpactLog::where('completed_at', '>=', $start)->get();

        $buckets = [];
        for ($i = 0; $i < $months; $i++) {
            $date = $start->copy()->addMonths($i);
            $key = $date->format('Y-m');
            $buckets[$key] = [
                'label' => $date->format('M Y'),
                'weight_kg' => 0.0,
                'meals' => 0,
                'co2_kg' => 0.0,
            ];
        }

        foreach ($logs as $log) {
            $completedAt = $log->completed_at ? Carbon::parse($log->completed_at) : null;
            if (!$completedAt) {
                continue;
            }
            $key = $completedAt->format('Y-m');
            if (isset($buckets[$key])) {
                $buckets[$key]['weight_kg'] += (float) $log->weight_kg;
                $buckets[$key]['meals'] += (int) $log->estimated_meals;
                $buckets[$key]['co2_kg'] += (float) $log->co2_saved_kg;
            }
        }

        return [
            'labels' => array_column($buckets, 'label'),
            'weight_kg' => array_map(fn ($v) => round($v, 2), array_column($buckets, 'weight_kg')),
            'meals' => array_column($buckets, 'meals'),
            'co2_kg' => array_map(fn ($v) => round($v, 2), array_column($buckets, 'co2_kg')),
        ];
    }

    /**
     * Total rescued food weight grouped by food category.
     *
     * @return array{labels: array<string>, weights: array<float>}
     */
    public function getCategoryBreakdown(): array
    {
        $logs = ImpactLog::with('listing.category')->get();
        $grouped = [];

        foreach ($logs as $log) {
            $name = $log->listing?->category?->name ?? 'Uncategorized';
            $grouped[$name] = ($grouped[$name] ?? 0.0) + (float) $log->weight_kg;
        }

        arsort($grouped);

        return [
            'labels' => array_keys($grouped),
            'weights' => array_map(fn ($w) => round($w, 2), array_values($grouped)),
        ];
    }

    /**
     * Top donor organizations ranked by total kilograms rescued.
     */
    public function getTopDonors(int $limit = 5): Collection
    {
        return ImpactLog::with('donor')
            ->get()
            ->groupBy('donor_id')
            ->map(function (Collection $items) {
                $donor = $items->first()?->donor;
                return [
                    'name' => $donor?->name ?? 'Donor',
                    'city' => $donor?->city ?? '',
                    'weight_kg' => round((float) $items->sum('weight_kg'), 1),
                    'meals' => (int) $items->sum('estimated_meals'),
                    'co2_kg' => round((float) $items->sum('co2_saved_kg'), 1),
                    'deliveries' => $items->count(),
                ];
            })
            ->sortByDesc('weight_kg')
            ->take($limit)
            ->values();
    }

    /**
     * Top receiving NGOs ranked by total meals received.
     */
    public function getTopNgos(int $limit = 5): Collection
    {
        return ImpactLog::with('ngo')
            ->get()
            ->groupBy('ngo_id')
            ->map(function (Collection $items) {
                $ngo = $items->first()?->ngo;
                return [
                    'name' => $ngo?->name ?? 'NGO',
                    'city' => $ngo?->city ?? '',
                    'weight_kg' => round((float) $items->sum('weight_kg'), 1),
                    'meals' => (int) $items->sum('estimated_meals'),
                    'co2_kg' => round((float) $items->sum('co2_saved_kg'), 1),
                    'deliveries' => $items->count(),
                ];
            })
            ->sortByDesc('meals')
            ->take($limit)
            ->values();
    }

    /**
     * Guard against spreadsheet formula injection when exporting CSV cells.
     */
    public static function safeCsvCell(mixed $value): string
    {
        $str = (string) ($value ?? '');
        if ($str !== '' && in_array($str[0], ['=', '+', '-', '@', "\t", "\r"], true)) {
            return "'" . $str;
        }
        return $str;
    }
}
