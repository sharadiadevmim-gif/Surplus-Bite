@extends('layouts.app')

@section('title', 'NGO Dashboard – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- NGO Portal Hero -->
    <div class="sb-portal-hero p-4 p-md-5 mb-4">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 position-relative">
            <div>
                <div class="d-flex align-items-center gap-2 mb-2">
                    @if(Auth::user()->is_verified)
                        <span class="badge rounded-pill px-3 py-1" style="background: rgba(255,255,255,0.16); color: #a7f3d0; border: 1px solid rgba(255,255,255,0.22);">
                            <i class="bi bi-patch-check-fill me-1"></i>Verified Charity
                        </span>
                    @else
                        <span class="badge bg-warning text-dark rounded-pill px-3 py-1">
                            <i class="bi bi-hourglass-split me-1"></i>Pending Verification
                        </span>
                    @endif
                </div>
                <h2 class="fw-extrabold mb-1 text-white" style="letter-spacing: -0.025em;">NGO Charity Portal</h2>
                <p class="mb-0 small" style="color: #d1fae5;">Discover nearby surplus food donations, submit claims, and coordinate QR-verified deliveries.</p>
            </div>

            <div class="d-flex gap-2 flex-wrap">
                <a href="{{ route('discover.map') }}" class="btn btn-hero-light px-4 rounded-pill">
                    <i class="bi bi-geo-alt me-1"></i>Interactive Map
                </a>
                <a href="{{ route('discover.index') }}" class="btn btn-light px-4 rounded-pill text-success fw-bold shadow-sm">
                    <i class="bi bi-search me-1"></i>Browse Donations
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
                    <div class="fw-bold">Your charity verification is currently under review</div>
                    <small class="text-muted">You can explore available food, but claiming is enabled once your documents are approved.</small>
                </div>
            </div>
            <a href="{{ route('verification.notice') }}" class="btn btn-sm btn-outline-dark rounded-pill px-3">
                View Submission
            </a>
        </div>
    @endif

    <!-- Stat Cards -->
    <div class="row g-3 mb-4">
        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('discover.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Available Food</span>
                        <span class="sb-icon-tile bg-success bg-opacity-10 text-success"><i class="bi bi-egg-fried"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-success">{{ $stats['available_surplus'] }}</div>
                    <small class="text-muted mt-1">Donations ready to claim</small>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('ngo.claims.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">My Active Claims</span>
                        <span class="sb-icon-tile bg-warning bg-opacity-10 text-warning"><i class="bi bi-clock-history"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-warning">{{ $stats['active_claims'] }}</div>
                    <small class="text-muted mt-1">Pending / accepted &rarr;</small>
                </div>
            </a>
        </div>

        <div class="col-sm-6 col-lg-3">
            <div class="card p-4 stat-card h-100">
                <div class="d-flex align-items-center justify-content-between mb-3">
                    <span class="text-muted small fw-bold text-uppercase">Completed Rescues</span>
                    <span class="sb-icon-tile bg-primary bg-opacity-10 text-primary"><i class="bi bi-bag-check-fill"></i></span>
                </div>
                <div class="fs-2 fw-bold text-primary">{{ $stats['completed_claims'] }}</div>
                <small class="text-muted mt-1">Delivered to shelter</small>
            </div>
        </div>

        <div class="col-sm-6 col-lg-3">
            <a href="{{ route('impact.index') }}" class="text-decoration-none">
                <div class="card p-4 stat-card h-100">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="text-muted small fw-bold text-uppercase">Meals Received</span>
                        <span class="sb-icon-tile bg-info bg-opacity-10 text-info"><i class="bi bi-heart-fill"></i></span>
                    </div>
                    <div class="fs-2 fw-bold text-info">{{ number_format($stats['total_meals_received']) }}</div>
                    <small class="text-muted mt-1">Fed to beneficiaries</small>
                </div>
            </a>
        </div>
    </div>

    <!-- My Recent Claim Requests -->
    <div class="card border rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex flex-wrap justify-content-between align-items-center gap-2">
            <h5 class="fw-bold mb-0"><i class="bi bi-bag-heart me-2 text-warning"></i>My Recent Claim Requests</h5>
            <a href="{{ route('ngo.claims.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">
                View All Claims &rarr;
            </a>
        </div>
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead>
                    <tr>
                        <th class="ps-4">Food Donation</th>
                        <th>Donor</th>
                        <th>Requested</th>
                        <th>Claim Status</th>
                        <th class="pe-4">Delivery</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($myClaims as $claim)
                        <tr>
                            <td class="ps-4 fw-bold text-dark">{{ $claim->listing?->title ?? 'Unavailable' }}</td>
                            <td class="small text-muted">{{ $claim->listing?->donor?->name }}</td>
                            <td class="small text-muted">{{ $claim->created_at?->diffForHumans() }}</td>
                            <td>
                                @php
                                    $cBadge = match($claim->status) {
                                        'accepted' => 'bg-success',
                                        'pending' => 'bg-warning text-dark',
                                        'completed' => 'bg-primary',
                                        'rejected' => 'bg-danger',
                                        default => 'bg-secondary',
                                    };
                                @endphp
                                <span class="badge {{ $cBadge }} rounded-pill px-3 py-1">{{ ucfirst($claim->status) }}</span>
                            </td>
                            <td class="small pe-4">
                                @if($claim->delivery)
                                    <a href="{{ route('deliveries.show', $claim->delivery) }}" class="badge bg-primary text-decoration-none rounded-pill px-3 py-1">
                                        <i class="bi bi-qr-code me-1"></i>{{ ucfirst(str_replace('_', ' ', $claim->delivery->status)) }}
                                    </a>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                You haven't requested any surplus food donations yet.
                                <a href="{{ route('discover.index') }}" class="text-success fw-semibold text-decoration-none">Browse available food &rarr;</a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <!-- Available Donations Grid -->
    <div class="card border rounded-4 overflow-hidden mb-4">
        <div class="card-header bg-white py-3 px-4 border-bottom d-flex justify-content-between align-items-center">
            <h5 class="fw-bold mb-0"><i class="bi bi-pin-map-fill me-2 text-success"></i>Surplus Food Nearby</h5>
            <a href="{{ route('discover.index') }}" class="small fw-semibold text-success text-decoration-none">Explore All &rarr;</a>
        </div>
        <div class="p-4">
            <div class="row g-3">
                @forelse($nearbyListings as $item)
                    @php $itemExpired = $item->isExpired(); @endphp
                    <div class="col-md-4">
                        <div class="card h-100 rounded-4 p-3 stat-card {{ $itemExpired ? 'bg-light opacity-75' : '' }}">
                            <div class="d-flex justify-content-between align-items-start gap-2 mb-2">
                                <span class="badge bg-light text-dark border rounded-pill px-2 py-1">{{ $item->category?->name }}</span>
                                @if($itemExpired)
                                    <span class="badge bg-danger rounded-pill px-2 py-1">Expired / Unavailable</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">{{ $item->quantity }} {{ $item->unit }}</span>
                                @endif
                            </div>
                            <h6 class="fw-bold mb-2 text-dark">{{ $item->title }}</h6>
                            <p class="text-muted small mb-2"><i class="bi bi-geo-alt text-danger me-1"></i>{{ $item->pickup_address }}, {{ $item->city }}</p>
                            <div class="small text-danger mb-3">
                                <i class="bi {{ $itemExpired ? 'bi-x-circle-fill' : 'bi-alarm' }} me-1"></i>
                                {{ $itemExpired ? 'Expired ' . $item->expiry_date?->diffForHumans() : 'Expires: ' . $item->expiry_date?->diffForHumans() }}
                            </div>
                            <div class="mt-auto">
                                @if($itemExpired)
                                    <a href="{{ route('discover.show', $item) }}" class="btn btn-sm btn-outline-secondary w-100 rounded-pill">
                                        Unavailable (Expired)
                                    </a>
                                @else
                                    <a href="{{ route('discover.show', $item) }}" class="btn btn-sm btn-outline-success w-100 rounded-pill">
                                        View &amp; Claim
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12 text-center py-5 text-muted">
                        <i class="bi bi-basket2 fs-1 opacity-50 d-block mb-2"></i>
                        No active food listings available right now. Check back soon!
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
