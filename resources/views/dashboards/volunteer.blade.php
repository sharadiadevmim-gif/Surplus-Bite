@extends('layouts.app')

@section('title', 'Volunteer Dashboard – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Volunteer Portal Hero -->
    <div class="sb-portal-hero p-4 p-md-5 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.16); color: #a7f3d0; border: 1px solid rgba(255,255,255,0.22);">
                        <i class="bi bi-bicycle me-1"></i>Active Volunteer
                    </span>
                </div>
                <h2 class="fw-extrabold mb-1 text-white" style="letter-spacing: -0.025em;">Volunteer Driver Portal</h2>
                <p class="mb-0 small" style="color: #d1fae5;">Accept delivery runs, navigate pickup routes, and verify food handovers with QR codes.</p>
            </div>
            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('volunteer.deliveries.index', ['tab' => 'active']) }}" class="btn btn-hero-light rounded-pill px-3">
                    <i class="bi bi-truck me-1"></i>My Active Runs
                </a>
                <a href="{{ route('volunteer.deliveries.index', ['tab' => 'available']) }}" class="btn btn-light rounded-pill px-4 text-success fw-bold shadow-sm">
                    <i class="bi bi-search me-1"></i>Open Job Board
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-4">
            <a href="{{ route('volunteer.deliveries.index', ['tab' => 'active']) }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Assigned Jobs</span>
                        <span class="sb-icon-tile bg-warning bg-opacity-10 text-warning"><i class="bi bi-truck"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-warning">{{ $stats['active_deliveries'] }}</div>
                    <small class="text-muted mt-1">Awaiting pickup or in transit</small>
                </div>
            </a>
        </div>

        <div class="col-sm-4">
            <a href="{{ route('volunteer.deliveries.index', ['tab' => 'completed']) }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Completed Rescues</span>
                        <span class="sb-icon-tile bg-success bg-opacity-10 text-success"><i class="bi bi-check2-circle"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-success">{{ $stats['completed_deliveries'] }}</div>
                    <small class="text-muted mt-1">Delivered to charity</small>
                </div>
            </a>
        </div>

        <div class="col-sm-4">
            <a href="{{ route('volunteer.deliveries.index', ['tab' => 'available']) }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Available Jobs</span>
                        <span class="sb-icon-tile bg-info bg-opacity-10 text-info"><i class="bi bi-geo-alt-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-info">{{ $stats['available_jobs'] }}</div>
                    <small class="text-muted mt-1">Open for assignment &rarr;</small>
                </div>
            </a>
        </div>
    </div>

    <!-- My Deliveries -->
    <div class="card border rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-box-seam-fill me-2 text-info"></i>My Active Assignments</h5>
            <a href="{{ route('volunteer.deliveries.index', ['tab' => 'active']) }}" class="small fw-semibold text-primary text-decoration-none">View All &rarr;</a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Food Item</th>
                        <th>Donor (Pickup)</th>
                        <th>Charity (Dropoff)</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myTasks as $delivery)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $delivery->listing?->title }}</td>
                            <td>
                                <div class="fw-medium">{{ $delivery->listing?->donor?->name }}</div>
                                <small class="text-muted">{{ $delivery->pickup_address }}</small>
                            </td>
                            <td>
                                <div class="fw-medium">{{ $delivery->claim?->ngo?->name }}</div>
                                <small class="text-muted">{{ $delivery->dropoff_address }}</small>
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 bg-{{ $delivery->status === 'picked_up' ? 'primary' : 'warning text-dark' }}">
                                    {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="bi bi-qr-code-scan me-1"></i>Track &amp; Scan QR
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-bicycle fs-1 opacity-50 d-block mb-2"></i>
                                You currently have no active delivery assignments.
                                <a href="{{ route('volunteer.deliveries.index') }}" class="text-success fw-semibold text-decoration-none">Browse open jobs &rarr;</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Available Open Delivery Jobs -->
    <div class="card border rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-geo-alt-fill me-2 text-success"></i>Open Delivery Jobs Near You</h5>
            <a href="{{ route('volunteer.deliveries.index', ['tab' => 'available']) }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                View All ({{ $stats['available_jobs'] }}) &rarr;
            </a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Food Item</th>
                        <th>Pickup</th>
                        <th>Dropoff</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($availableAssignments as $job)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $job->listing?->title }}</td>
                            <td class="small text-secondary"><i class="bi bi-geo-alt text-success me-1"></i>{{ $job->pickup_address }}</td>
                            <td class="small text-secondary"><i class="bi bi-house-heart text-primary me-1"></i>{{ $job->dropoff_address }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('deliveries.show', $job) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">Route</a>
                                    <form method="POST" action="{{ route('volunteer.deliveries.claim', $job) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">Accept Job</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">
                                No unassigned delivery jobs right now.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
