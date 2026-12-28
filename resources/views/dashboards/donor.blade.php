@extends('layouts.app')

@section('title', 'Food Donor Dashboard – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Donor Portal Hero -->
    <div class="sb-portal-hero p-4 p-md-5 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    @if(Auth::user()->is_verified)
                        <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.16); color: #a7f3d0; border: 1px solid rgba(255,255,255,0.22);">
                            <i class="bi bi-patch-check-fill me-1"></i>Verified Donor
                        </span>
                    @else
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">
                            <i class="bi bi-hourglass-split me-1"></i>Pending Verification
                        </span>
                    @endif
                </div>
                <h2 class="fw-extrabold mb-1 text-white" style="letter-spacing: -0.025em;">Food Donor Portal</h2>
                <p class="mb-0 small" style="color: #d1fae5;">Manage surplus food listings, approve charity claims, and track your sustainability impact.</p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                @if(Auth::user()->is_verified)
                    <a href="{{ route('donor.claims.index') }}" class="btn btn-hero-light rounded-pill px-3">
                        <i class="bi bi-inbox me-1"></i>Claim Requests
                        @if($stats['pending_claims'] > 0)
                            <span class="badge bg-warning text-dark ms-1">{{ $stats['pending_claims'] }}</span>
                        @endif
                    </a>
                @endif
                <a href="{{ route('donor.listings.create') }}" class="btn btn-light rounded-pill px-4 text-success fw-bold shadow-sm">
                    <i class="bi bi-plus-circle me-1"></i>List Surplus Food
                </a>
            </div>
        </div>
    </div>

    <!-- Verification Alert Banner if Unverified -->
    @if(!Auth::user()->is_verified)
        <div class="alert sb-alert sb-alert-warning p-3 mb-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-3">
                <span class="sb-icon-tile bg-warning bg-opacity-25 text-dark"><i class="bi bi-shield-exclamation"></i></span>
                <div>
                    <div class="fw-bold">Your organization is currently pending administrator verification</div>
                    <small class="text-muted">You will be notified once an admin reviews your food safety and business license.</small>
                </div>
            </div>
            <a href="{{ route('verification.notice') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                Check Status
            </a>
        </div>
    @endif

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Active Listings</span>
                    <span class="sb-icon-tile bg-success bg-opacity-10 text-success"><i class="bi bi-box-seam"></i></span>
                </div>
                <div class="fs-2 fw-bold text-success">{{ $stats['active_listings'] }}</div>
                <small class="text-muted mt-1">Currently available for claim</small>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('donor.claims.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Pending Claims</span>
                        <span class="sb-icon-tile bg-warning bg-opacity-10 text-warning"><i class="bi bi-inbox-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-warning">{{ $stats['pending_claims'] }}</div>
                    <small class="text-muted mt-1">Awaiting your approval &rarr;</small>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Completed Donations</span>
                    <span class="sb-icon-tile bg-primary bg-opacity-10 text-primary"><i class="bi bi-check2-circle"></i></span>
                </div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['completed_donations'] }}</div>
                <small class="text-muted mt-1">Successfully rescued</small>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('impact.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Total Food Donated</span>
                        <span class="sb-icon-tile bg-info bg-opacity-10 text-info"><i class="bi bi-globe-americas"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-info">{{ number_format($stats['total_kg_donated'], 1) }} <span class="fs-6 fw-semibold">kg</span></div>
                    <small class="text-muted mt-1">~{{ number_format($stats['total_meals_provided']) }} meals delivered</small>
                </div>
            </a>
        </div>
    </div>

    <!-- My Listings Table -->
    <div class="card border rounded-4 overflow-hidden">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0"><i class="bi bi-list-ul me-2 text-success"></i>My Donation Listings</h5>
            <a href="{{ route('donor.listings.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                View All Listings &rarr;
            </a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Food Item</th>
                        <th>Category</th>
                        <th>Quantity</th>
                        <th>Expiry Deadline</th>
                        <th>Status</th>
                        <th class="text-end pe-4">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myListings as $listing)
                        @php $ds = $listing->displayStatus(); @endphp
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $listing->title }}</td>
                            <td><span class="badge bg-light text-dark border rounded-pill px-2 py-1">{{ $listing->category?->name }}</span></td>
                            <td class="small fw-semibold">{{ $listing->quantity }} {{ $listing->unit }}</td>
                            <td class="small {{ $ds === 'expired' ? 'text-danger fw-semibold' : 'text-muted' }}">
                                {{ $listing->expiry_date?->format('M d, Y h:i A') }}
                            </td>
                            <td>
                                <span class="badge rounded-pill px-3 py-1 bg-{{ $ds === 'available' ? 'success' : ($ds === 'claimed' ? 'warning text-dark' : ($ds === 'expired' ? 'danger' : 'secondary')) }}">
                                    {{ $ds === 'expired' ? 'Expired / Unavailable' : ucfirst($ds) }}
                                </span>
                            </td>
                            <td class="text-end pe-4">
                                <a href="{{ route('donor.listings.show', $listing) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i>View Details
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 opacity-50 d-block mb-2"></i>
                                <div class="fw-semibold mb-2">You haven't listed any surplus food items yet.</div>
                                <a href="{{ route('donor.listings.create') }}" class="btn btn-sm btn-success rounded-pill px-4">
                                    <i class="bi bi-plus-circle me-1"></i>Create Your First Listing
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
