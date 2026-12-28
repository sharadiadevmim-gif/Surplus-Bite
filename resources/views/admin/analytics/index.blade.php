@extends('layouts.app')

@section('title', 'Admin Analytics – SurplusBite')

@push('styles')
<style>
    @media print { nav, footer, .no-print { display: none !important; } }
</style>
@endpush

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 no-print">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-bar-chart-line-fill text-primary me-2"></i>Platform Analytics &amp; Operations
            </h2>
            <p class="text-muted mb-0">Executive KPIs, rescue efficiency, user growth, and delivery lifecycle metrics (Feature 15).</p>
        </div>
        <div class="d-flex gap-2 flex-wrap">
            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-journal-code me-1"></i>Audit Logs
            </a>
            <a href="{{ route('admin.users.index') }}" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-people me-1"></i>Manage Users
            </a>
            <button type="button" class="btn btn-dark rounded-pill px-3" onclick="window.print()">
                <i class="bi bi-printer me-1"></i>Print Report
            </button>
        </div>
    </div>

    <!-- Top KPI Row -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 stat-card h-100">
                <span class="small text-muted fw-bold text-uppercase">Rescue Success Rate</span>
                <div class="fs-2 fw-bold text-success mt-1">{{ $kpis['rescue_rate'] }}%</div>
                <small class="text-muted">Completed vs expired/cancelled</small>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 stat-card h-100">
                <span class="small text-muted fw-bold text-uppercase">Total Users</span>
                <div class="fs-2 fw-bold text-primary mt-1">{{ $kpis['total_users'] }}</div>
                <small class="text-muted">{{ $userStatus['active'] }} active &bull; {{ $userStatus['suspended'] }} suspended</small>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 stat-card h-100">
                <span class="small text-muted fw-bold text-uppercase">Food Saved / CO<sub>2</sub></span>
                <div class="fs-3 fw-bold text-dark mt-1">{{ number_format($kpis['total_kg_saved'], 1) }} kg</div>
                <small class="text-success">{{ number_format($kpis['total_co2_kg'], 1) }} kg CO<sub>2</sub> prevented</small>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-3 stat-card h-100">
                <span class="small text-muted fw-bold text-uppercase">Audit Trail Events</span>
                <div class="fs-2 fw-bold text-info mt-1">{{ number_format($kpis['audit_events']) }}</div>
                <small class="text-muted">{{ $reportStats['pending'] }} pending safety reports</small>
            </div>
        </div>
    </div>

    <!-- Charts Grid -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-pie-chart text-success me-2"></i>Listing Lifecycle Breakdown</h6>
                <div style="position: relative; height: 260px;">
                    <canvas id="listingsStatusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-truck text-info me-2"></i>Delivery Pipeline Status</h6>
                <div style="position: relative; height: 260px;">
                    <canvas id="deliveriesStatusChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-graph-up-arrow text-primary me-2"></i>Monthly Rescued Meals Trend</h6>
                <div style="position: relative; height: 260px;">
                    <canvas id="mealsTrendChart"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <h6 class="fw-bold mb-3"><i class="bi bi-people-fill text-warning me-2"></i>Users by Role</h6>
                <div style="position: relative; height: 260px;">
                    <canvas id="rolesChart"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent System Audit Activity -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-journal-text text-secondary me-2"></i>Recent System Audit Events</h5>
            <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                View Full Audit Trail &rarr;
            </a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0 small">
                <thead class="table-light text-uppercase text-muted">
                    <tr>
                        <th>Action</th>
                        <th>Actor</th>
                        <th>Description</th>
                        <th>Time</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentLogs as $log)
                        <tr>
                            <td><code class="text-primary">{{ $log->action }}</code></td>
                            <td class="fw-semibold">{{ $log->user?->name ?? 'System' }}</td>
                            <td class="text-secondary">{{ $log->description }}</td>
                            <td class="text-muted text-nowrap">{{ $log->created_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center py-4 text-muted">No activity logs recorded yet.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const listingStats = @json($listingStats);
    const deliveryStats = @json($deliveryStats);
    const trend = @json($impactTrend);
    const roleLabels = @json($roles->pluck('name')->values());
    const roleCounts = @json($roles->pluck('users_count')->values());

    new Chart(document.getElementById('listingsStatusChart'), {
        type: 'doughnut',
        data: {
            labels: ['Available', 'Claimed', 'Completed', 'Expired', 'Cancelled'],
            datasets: [{
                data: [listingStats.available, listingStats.claimed, listingStats.completed, listingStats.expired, listingStats.cancelled],
                backgroundColor: ['#059669', '#f59e0b', '#2563eb', '#64748b', '#dc2626'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });

    new Chart(document.getElementById('deliveriesStatusChart'), {
        type: 'bar',
        data: {
            labels: ['Unassigned', 'Assigned', 'Picked Up', 'Delivered', 'Failed'],
            datasets: [{
                label: 'Deliveries',
                data: [deliveryStats.unassigned, deliveryStats.assigned, deliveryStats.picked_up, deliveryStats.delivered, deliveryStats.failed],
                backgroundColor: ['#64748b', '#f59e0b', '#2563eb', '#059669', '#dc2626'],
                borderRadius: 8
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { precision: 0 } } } }
    });

    new Chart(document.getElementById('mealsTrendChart'), {
        type: 'line',
        data: {
            labels: trend.labels,
            datasets: [{
                label: 'Meals Provided',
                data: trend.meals,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.12)',
                fill: true,
                tension: 0.35,
                borderWidth: 2.5
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, scales: { y: { beginAtZero: true } } }
    });

    new Chart(document.getElementById('rolesChart'), {
        type: 'pie',
        data: {
            labels: roleLabels,
            datasets: [{
                data: roleCounts,
                backgroundColor: ['#4338ca', '#059669', '#d97706', '#7c3aed'],
                borderWidth: 2,
                borderColor: '#fff'
            }]
        },
        options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
    });
});
</script>
@endpush
