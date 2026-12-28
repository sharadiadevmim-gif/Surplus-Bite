@extends('layouts.app')

@section('title', 'Environmental Impact Tracker – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="sb-glass-header p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-tree-fill text-success me-2"></i>Food Waste &amp; CO<sub>2</sub> Impact Tracker
            </h2>
            <p class="text-muted mb-0">
                Real-time environmental and social impact generated from every verified QR-completed rescue.
            </p>
        </div>
        <div class="d-flex gap-2">
            @auth
                <a href="{{ route('impact.export') }}" class="btn btn-outline-success rounded-pill px-3">
                    <i class="bi bi-download me-1"></i>Export CSV
                </a>
            @endauth
            <a href="{{ route('discover.index') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-search me-1"></i>Explore Surplus Food
            </a>
        </div>
    </div>

    <!-- Personal Impact Banner (Logged-in Donor / NGO) -->
    @if($personalStats)
        <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 bg-success bg-opacity-10 border border-success-subtle">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3">
                <div>
                    <span class="badge bg-success rounded-pill px-3 py-1 mb-2">Your Personal Impact</span>
                    <h5 class="fw-bold text-dark mb-0">
                        Total Food {{ $personalStats['role_label'] }} by {{ Auth::user()->name }}
                    </h5>
                </div>
                <div class="d-flex flex-wrap gap-4 text-center">
                    <div>
                        <div class="fs-4 fw-bold text-success">{{ number_format($personalStats['weight_kg'], 1) }} kg</div>
                        <small class="text-muted">Rescued</small>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-primary">{{ number_format($personalStats['estimated_meals']) }}</div>
                        <small class="text-muted">Meals</small>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-dark">{{ number_format($personalStats['co2_saved_kg'], 1) }} kg</div>
                        <small class="text-muted">CO<sub>2</sub> Saved</small>
                    </div>
                    <div>
                        <div class="fs-4 fw-bold text-info">{{ $personalStats['completed_deliveries'] }}</div>
                        <small class="text-muted">Handovers</small>
                    </div>
                </div>
            </div>
        </div>
    @endif

    <!-- Platform KPI Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Food Rescued</span>
                    <span class="rounded p-2 bg-success bg-opacity-10 text-success"><i class="bi bi-box2-heart-fill fs-5"></i></span>
                </div>
                <div class="fs-2 fw-bold text-success">{{ number_format($totals['weight_kg'], 1) }} kg</div>
                <small class="text-muted">{{ number_format($totals['completed_deliveries']) }} completed deliveries</small>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Meals Provided</span>
                    <span class="rounded p-2 bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill fs-5"></i></span>
                </div>
                <div class="fs-2 fw-bold text-primary">{{ number_format($totals['estimated_meals']) }}</div>
                <small class="text-muted">Servings delivered to shelters</small>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase text-muted">CO<sub>2</sub> Prevented</span>
                    <span class="rounded p-2 bg-dark bg-opacity-10 text-dark"><i class="bi bi-cloud-check-fill fs-5"></i></span>
                </div>
                <div class="fs-2 fw-bold text-dark">{{ number_format($totals['co2_saved_kg'], 1) }} kg</div>
                <small class="text-muted">Factor: {{ config('surplusbite.impact.co2_factor_per_kg', 2.5) }} kg CO<sub>2</sub> / kg food</small>
            </div>
        </div>
        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <span class="small fw-bold text-uppercase text-muted">Real-World Equiv.</span>
                    <span class="rounded p-2 bg-info bg-opacity-10 text-info"><i class="bi bi-globe-americas fs-5"></i></span>
                </div>
                <div class="fs-5 fw-bold text-info">{{ number_format($equivalents['car_km_avoided']) }} km</div>
                <small class="text-muted">car travel avoided &bull; {{ $equivalents['trees_equivalent'] }} trees/yr</small>
            </div>
        </div>
    </div>

    <!-- Charts Row (Chart.js) -->
    <div class="row g-4 mb-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-graph-up text-success me-2"></i>6-Month Food Rescued &amp; CO<sub>2</sub> Trend</h5>
                    <span class="badge bg-light text-muted border">Live Chart.js</span>
                </div>
                <div style="position: relative; height: 290px;">
                    <canvas id="monthlyImpactChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-4 h-100">
                <h5 class="fw-bold mb-3"><i class="bi bi-pie-chart-fill text-primary me-2"></i>Rescued by Category</h5>
                @if(empty($categoryBreakdown['labels']))
                    <div class="d-flex flex-column align-items-center justify-content-center h-100 text-muted py-5">
                        <i class="bi bi-pie-chart fs-1 opacity-50 mb-2"></i>
                        <small class="text-center">Complete a QR-verified delivery to populate category impact data.</small>
                    </div>
                @else
                    <div style="position: relative; height: 260px;">
                        <canvas id="categoryImpactChart"></canvas>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Leaderboards -->
    <div class="row g-4 mb-4">
        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold mb-0"><i class="bi bi-trophy-fill text-warning me-2"></i>Top Food Donors</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-uppercase text-muted">
                            <tr>
                                <th>#</th>
                                <th>Donor</th>
                                <th class="text-end">Rescued</th>
                                <th class="text-end">Meals</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topDonors as $idx => $d)
                                <tr>
                                    <td class="fw-bold text-success">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $d['name'] }}</div>
                                        <small class="text-muted">{{ $d['city'] }} &bull; {{ $d['deliveries'] }} rescues</small>
                                    </td>
                                    <td class="text-end fw-bold">{{ $d['weight_kg'] }} kg</td>
                                    <td class="text-end text-muted">{{ number_format($d['meals']) }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No completed donations yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="card border-0 rounded-4 shadow-sm h-100">
                <div class="card-header bg-white py-3 border-bottom">
                    <h5 class="fw-bold mb-0"><i class="bi bi-award-fill text-primary me-2"></i>Top Receiving Charities (NGOs)</h5>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle mb-0">
                        <thead class="table-light small text-uppercase text-muted">
                            <tr>
                                <th>#</th>
                                <th>Organization</th>
                                <th class="text-end">Meals</th>
                                <th class="text-end">CO<sub>2</sub></th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($topNgos as $idx => $n)
                                <tr>
                                    <td class="fw-bold text-primary">{{ $idx + 1 }}</td>
                                    <td>
                                        <div class="fw-semibold">{{ $n['name'] }}</div>
                                        <small class="text-muted">{{ $n['city'] }} &bull; {{ $n['deliveries'] }} deliveries</small>
                                    </td>
                                    <td class="text-end fw-bold">{{ number_format($n['meals']) }}</td>
                                    <td class="text-end text-muted">{{ $n['co2_kg'] }} kg</td>
                                </tr>
                            @empty
                                <tr><td colspan="4" class="text-center py-4 text-muted">No completed NGO deliveries yet.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Verified Impact Logs -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="card-header bg-white py-3 border-bottom">
            <h5 class="fw-bold mb-0"><i class="bi bi-clock-history text-secondary me-2"></i>Latest Verified Rescues</h5>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th>Food Donation</th>
                        <th>Donor &rarr; NGO</th>
                        <th class="text-end">Weight</th>
                        <th class="text-end">Meals</th>
                        <th class="text-end">CO<sub>2</sub> Saved</th>
                        <th>Completed</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentImpacts as $log)
                        <tr>
                            <td>
                                <div class="fw-semibold">{{ $log->listing?->title ?? 'Donation #' . $log->food_listing_id }}</div>
                                <small class="text-muted">{{ $log->listing?->category?->name }}</small>
                            </td>
                            <td class="small">
                                <span class="text-success fw-semibold">{{ $log->donor?->name }}</span>
                                <i class="bi bi-arrow-right mx-1 text-muted"></i>
                                <span class="text-primary fw-semibold">{{ $log->ngo?->name }}</span>
                            </td>
                            <td class="text-end fw-bold text-success">{{ number_format((float) $log->weight_kg, 1) }} kg</td>
                            <td class="text-end">{{ number_format($log->estimated_meals) }}</td>
                            <td class="text-end">{{ number_format((float) $log->co2_saved_kg, 1) }} kg</td>
                            <td class="small text-muted">{{ $log->completed_at?->diffForHumans() }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-4 text-muted">No impact logs recorded yet. Complete a delivery via QR verification to see real metrics here!</td></tr>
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
    const trend = @json($monthlyTrend);
    const categories = @json($categoryBreakdown);

    // 1. Dual-axis Monthly Trend Chart
    const trendCtx = document.getElementById('monthlyImpactChart');
    if (trendCtx) {
        new Chart(trendCtx, {
            type: 'bar',
            data: {
                labels: trend.labels,
                datasets: [
                    {
                        label: 'Food Rescued (kg)',
                        data: trend.weight_kg,
                        backgroundColor: 'rgba(5, 150, 105, 0.8)',
                        borderRadius: 8,
                        yAxisID: 'y'
                    },
                    {
                        label: 'CO₂ Prevented (kg)',
                        data: trend.co2_kg,
                        type: 'line',
                        borderColor: '#0f172a',
                        backgroundColor: 'rgba(15, 23, 42, 0.1)',
                        tension: 0.35,
                        borderWidth: 2.5,
                        pointRadius: 4,
                        yAxisID: 'y1'
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                interaction: { mode: 'index', intersect: false },
                scales: {
                    y: { beginAtZero: true, title: { display: true, text: 'Food (kg)' } },
                    y1: { beginAtZero: true, position: 'right', grid: { drawOnChartArea: false }, title: { display: true, text: 'CO₂ (kg)' } }
                }
            }
        });
    }

    // 2. Category Breakdown Doughnut Chart
    const catCtx = document.getElementById('categoryImpactChart');
    if (catCtx && categories.labels.length > 0) {
        new Chart(catCtx, {
            type: 'doughnut',
            data: {
                labels: categories.labels,
                datasets: [{
                    data: categories.weights,
                    backgroundColor: ['#059669', '#2563eb', '#f59e0b', '#7c3aed', '#0891b2', '#dc2626', '#64748b'],
                    borderWidth: 2,
                    borderColor: '#fff'
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { position: 'bottom', labels: { boxWidth: 12, font: { size: 11 } } }
                }
            }
        });
    }
});
</script>
@endpush
