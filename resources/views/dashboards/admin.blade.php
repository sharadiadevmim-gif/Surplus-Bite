@extends('layouts.app')

@section('title', 'Admin Dashboard – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Portal Hero Banner -->
    <div class="sb-portal-hero p-4 p-md-5 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.16); color: #d1fae5; border: 1px solid rgba(255,255,255,0.22);">
                        <i class="bi bi-shield-lock-fill me-1"></i>System Administrator
                    </span>
                </div>
                <h2 class="fw-extrabold mb-1 text-white" style="letter-spacing: -0.025em;">Command Center</h2>
                <p class="mb-0 small" style="color: #d1fae5;">Platform overview, partner verification, expiry control, disputes, and analytics.</p>
            </div>

            <div class="d-flex gap-2 align-items-center flex-wrap">
                <form method="POST" action="{{ route('admin.expire-listings.sweep') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-hero-light rounded-pill px-3" title="Scan & expire overdue food donations">
                        <i class="bi bi-clock-history me-1"></i>Run Expiry Sweep
                        @if($stats['overdue_to_expire'] > 0)
                            <span class="badge bg-danger text-white ms-1">{{ $stats['overdue_to_expire'] }}</span>
                        @endif
                    </button>
                </form>
                <a href="{{ route('admin.verifications.index') }}" class="btn btn-warning rounded-pill px-3 text-dark fw-bold shadow-sm">
                    <i class="bi bi-shield-check me-1"></i>Verifications
                    @if($stats['pending_verifications'] > 0)
                        <span class="badge bg-danger text-white ms-1">{{ $stats['pending_verifications'] }}</span>
                    @endif
                </a>
                <a href="{{ route('admin.analytics.index') }}" class="btn btn-light rounded-pill px-3 text-success fw-bold shadow-sm">
                    <i class="bi bi-bar-chart-line me-1"></i>Analytics
                </a>
            </div>
        </div>
    </div>

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.users.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Total Users</span>
                        <span class="sb-icon-tile bg-primary bg-opacity-10 text-primary"><i class="bi bi-people-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['total_users'] }}</div>
                    <small class="text-primary fw-semibold mt-1">Manage accounts &rarr;</small>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.verifications.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Pending Verification</span>
                        <span class="sb-icon-tile bg-warning bg-opacity-10 text-warning"><i class="bi bi-patch-question-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-warning">{{ $stats['pending_verifications'] }}</div>
                    <small class="text-muted mt-1">Awaiting review &rarr;</small>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('admin.deliveries.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Active Deliveries</span>
                        <span class="sb-icon-tile bg-info bg-opacity-10 text-info"><i class="bi bi-truck"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-dark">{{ $stats['active_deliveries'] }}</div>
                    <small class="text-info fw-semibold mt-1">Manage dispatch &amp; QR &rarr;</small>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('impact.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Rescued Food</span>
                        <span class="sb-icon-tile bg-success bg-opacity-10 text-success"><i class="bi bi-tree-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-success">{{ number_format($stats['total_kg_saved'], 1) }} <span class="fs-6 fw-semibold">kg</span></div>
                    <small class="text-muted mt-1">{{ number_format($stats['total_meals']) }} meals &bull; Charts &rarr;</small>
                </div>
            </a>
        </div>
    </div>

    <!-- Quick Links Strip -->
    <div class="row g-2 mb-4">
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.listings.index', ['status' => 'expired']) }}" class="card stat-card p-3 text-decoration-none d-flex flex-row align-items-center gap-3">
                <span class="sb-icon-tile bg-danger bg-opacity-10 text-danger" style="width:38px;height:38px;font-size:1rem;"><i class="bi bi-hourglass-bottom"></i></span>
                <div class="small">
                    <div class="fw-bold text-dark">Expired Listings</div>
                    <div class="text-muted">{{ $stats['expired_listings'] }} item(s)</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.reports.index') }}" class="card stat-card p-3 text-decoration-none d-flex flex-row align-items-center gap-3">
                <span class="sb-icon-tile bg-warning bg-opacity-10 text-warning" style="width:38px;height:38px;font-size:1rem;"><i class="bi bi-shield-exclamation"></i></span>
                <div class="small">
                    <div class="fw-bold text-dark">Safety Reports</div>
                    <div class="text-muted">{{ $stats['pending_reports'] ?? 0 }} pending</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.audit-logs.index') }}" class="card stat-card p-3 text-decoration-none d-flex flex-row align-items-center gap-3">
                <span class="sb-icon-tile bg-secondary bg-opacity-10 text-secondary" style="width:38px;height:38px;font-size:1rem;"><i class="bi bi-journal-code"></i></span>
                <div class="small">
                    <div class="fw-bold text-dark">Audit Logs</div>
                    <div class="text-muted">Full history</div>
                </div>
            </a>
        </div>
        <div class="col-6 col-md-3">
            <a href="{{ route('admin.users.index') }}" class="card stat-card p-3 text-decoration-none d-flex flex-row align-items-center gap-3">
                <span class="sb-icon-tile bg-primary bg-opacity-10 text-primary" style="width:38px;height:38px;font-size:1rem;"><i class="bi bi-person-lines-fill"></i></span>
                <div class="small">
                    <div class="fw-bold text-dark">User Directory</div>
                    <div class="text-muted">All roles</div>
                </div>
            </a>
        </div>
    </div>

    <!-- Recent Pending Verifications -->
    <div class="card border rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0"><i class="bi bi-patch-check me-2 text-warning"></i>Pending Partner Verifications</h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-warning bg-opacity-25 text-dark rounded-pill px-3 py-1">{{ count($recentVerifications) }} pending</span>
                <a href="{{ route('admin.verifications.index') }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                    View All &rarr;
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Organization</th>
                        <th>User &amp; Role</th>
                        <th>Document Type</th>
                        <th>License / Reg No</th>
                        <th>Submitted</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentVerifications as $verification)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $verification->organization_name }}</td>
                            <td>
                                <div class="fw-medium">{{ $verification->user?->name }}</div>
                                <span class="badge badge-role badge-{{ $verification->user?->role?->slug }}">
                                    {{ $verification->user?->role?->name }}
                                </span>
                            </td>
                            <td class="small text-secondary">{{ $verification->document_type }}</td>
                            <td><code class="px-2 py-1 rounded bg-light text-dark">{{ $verification->registration_number }}</code></td>
                            <td class="small text-muted">{{ $verification->created_at?->diffForHumans() }}</td>
                            <td class="text-end pe-4">
                                <div class="d-inline-flex gap-1">
                                    <form method="POST" action="{{ route('admin.verifications.approve', $verification) }}" class="d-inline">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-success rounded-pill px-3"
                                                onclick="return confirm('Confirm verification for {{ addslashes($verification->organization_name) }}?')"
                                                title="Confirm Account">
                                            <i class="bi bi-check-lg me-1"></i>Confirm
                                        </button>
                                    </form>
                                    <a href="{{ route('admin.verifications.show', $verification) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Inspect Application">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-check-all fs-1 text-success d-block mb-1"></i>
                                <div class="fw-semibold">All donor and NGO applications have been reviewed!</div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Recent Platform Food Donations -->
    <div class="card border rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0"><i class="bi bi-box-seam me-2 text-success"></i>Recent Platform Food Donations</h5>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-light text-dark border rounded-pill px-3 py-1">{{ $stats['total_listings'] }} total ({{ $stats['expired_listings'] }} expired)</span>
                <a href="{{ route('admin.listings.index', ['status' => 'expired']) }}" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                    <i class="bi bi-trash3 me-1"></i>Manage / Remove Expired &rarr;
                </a>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Listing</th>
                        <th>Donor Organization</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Expiry Deadline</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($recentListings as $item)
                        @php $isExpired = $item->isExpired(); @endphp
                        <tr class="{{ $isExpired ? 'bg-danger bg-opacity-10' : '' }}">
                            <td class="ps-4 fw-bold text-dark">{{ $item->title }}</td>
                            <td class="small">{{ $item->donor?->name }}</td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2 py-1">{{ $item->category?->name }}</span></td>
                            <td class="small fw-semibold">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="small">
                                <div class="{{ $isExpired ? 'text-danger fw-semibold' : 'text-dark' }}">{{ $item->expiry_date?->format('M d, Y h:i A') }}</div>
                                <small class="{{ $isExpired ? 'text-danger' : 'text-muted' }}">
                                    {{ $item->expiry_date?->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                @if($isExpired)
                                    <span class="badge bg-danger rounded-pill px-3 py-1 fw-bold">
                                        Expired / Unavailable
                                    </span>
                                @elseif($item->status === 'available')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold">Available</span>
                                @elseif($item->status === 'claimed')
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 fw-bold">Claimed</span>
                                @elseif($item->status === 'completed')
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-bold">Completed</span>
                                @else
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary rounded-pill px-3 py-1 fw-bold">Cancelled</span>
                                @endif
                            </td>
                            <td class="text-end pe-4">
                                @if($isExpired || $item->status === 'cancelled')
                                    <form method="POST" action="{{ route('admin.listings.destroy', $item) }}"
                                          onsubmit="return confirm('Remove expired listing \'{{ addslashes($item->title) }}\'?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger rounded-pill px-3">
                                            <i class="bi bi-trash3 me-1"></i>Remove
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('discover.show', $item) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                No listings recorded yet on the platform.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
