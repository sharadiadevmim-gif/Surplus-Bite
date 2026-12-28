@extends('layouts.app')

@section('title', 'Incoming Claim Requests – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-inbox-fill text-warning me-2"></i>Incoming NGO Claim Requests
            </h2>
            <p class="text-muted mb-0">
                Approve one charity per donation. Accepting a claim uses atomic row-locking (Feature 8) to prevent double claims and auto-reject competing requests.
            </p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('donor.listings.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-box2 me-1"></i>My Listings
            </a>
            <a href="{{ route('donor.dashboard') }}" class="btn btn-light border rounded-pill px-3">
                Dashboard
            </a>
        </div>
    </div>

    <!-- Status Tabs -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-1 flex-wrap">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'pending' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}"
                       href="{{ route('donor.claims.index', ['status' => 'pending']) }}">
                        <i class="bi bi-hourglass-split me-1"></i>Pending Review
                        <span class="badge bg-white text-dark ms-1">{{ $counts['pending'] }}</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'accepted' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('donor.claims.index', ['status' => 'accepted']) }}">
                        <i class="bi bi-check-circle me-1"></i>Accepted ({{ $counts['accepted'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'completed' ? 'active bg-primary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('donor.claims.index', ['status' => 'completed']) }}">
                        <i class="bi bi-trophy me-1"></i>Completed ({{ $counts['completed'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'rejected' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('donor.claims.index', ['status' => 'rejected']) }}">
                        <i class="bi bi-x-circle me-1"></i>Rejected ({{ $counts['rejected'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('donor.claims.index', ['status' => 'all']) }}">
                        All ({{ $counts['all'] }})
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Claims Cards -->
    <div class="d-flex flex-column gap-3">
        @forelse($claims as $claim)
            @php
                $listing = $claim->listing;
                $competing = max(0, ($listing?->pending_claims_count ?? 0) - 1);
            @endphp
            <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            @if($claim->status === 'pending')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1">
                                    <i class="bi bi-hourglass-split me-1"></i>Pending Decision
                                </span>
                            @elseif($claim->status === 'accepted')
                                <span class="badge bg-success rounded-pill px-3 py-1">
                                    <i class="bi bi-check-circle-fill me-1"></i>Awarded
                                </span>
                            @elseif($claim->status === 'completed')
                                <span class="badge bg-primary rounded-pill px-3 py-1">
                                    <i class="bi bi-check2-all me-1"></i>Completed
                                </span>
                            @elseif($claim->status === 'rejected')
                                <span class="badge bg-danger rounded-pill px-3 py-1">Rejected</span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-1">Cancelled</span>
                            @endif

                            @if($claim->status === 'pending' && $competing > 0)
                                <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-2 py-1">
                                    <i class="bi bi-people-fill me-1"></i>{{ $competing }} competing request(s)
                                </span>
                            @endif

                            <small class="text-muted">Submitted {{ $claim->created_at?->diffForHumans() }}</small>
                        </div>

                        <h5 class="fw-bold mb-1">
                            <a href="{{ route('donor.listings.show', $listing) }}" class="text-dark text-decoration-none">
                                {{ $listing?->title }}
                            </a>
                        </h5>

                        <div class="d-flex flex-wrap gap-3 small text-muted mb-2">
                            <span>
                                <i class="bi bi-building text-primary me-1"></i>
                                <strong class="text-dark">{{ $claim->ngo?->name }}</strong>
                                @if($claim->ngo?->is_verified)
                                    <i class="bi bi-patch-check-fill text-success ms-1" title="Verified Charity"></i>
                                @endif
                            </span>
                            <span><i class="bi bi-envelope me-1"></i>{{ $claim->ngo?->email }}</span>
                            @if($claim->ngo?->phone)
                                <span><i class="bi bi-telephone me-1"></i>{{ $claim->ngo->phone }}</span>
                            @endif
                        </div>

                        <div class="small text-muted mb-2">
                            <i class="bi bi-box-seam text-success me-1"></i>{{ $listing?->quantity }} {{ $listing?->unit }} (~{{ $listing?->estimated_servings }} servings)
                            &bull; <i class="bi bi-alarm text-danger me-1"></i>Expires {{ $listing?->expiry_date?->format('M d, h:i A') }}
                        </div>

                        @if($claim->request_notes)
                            <div class="small bg-light rounded-3 px-3 py-2 text-secondary">
                                <strong class="text-dark">Charity Pickup Note:</strong> {{ $claim->request_notes }}
                            </div>
                        @endif

                        @if($claim->status === 'rejected' && $claim->rejection_reason)
                            <div class="small text-danger mt-2">
                                <i class="bi bi-info-circle me-1"></i><strong>Rejection Reason:</strong> {{ $claim->rejection_reason }}
                            </div>
                        @endif

                        @if($claim->delivery)
                            <div class="small alert alert-success py-2 px-3 rounded-3 mt-2 mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span>
                                    <i class="bi bi-truck me-1"></i>
                                    <strong>Delivery #{{ $claim->delivery->id }}</strong> &bull;
                                    Status: <span class="text-uppercase fw-bold">{{ str_replace('_', ' ', $claim->delivery->status) }}</span>
                                </span>
                                <a href="{{ route('deliveries.show', $claim->delivery) }}" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="bi bi-qr-code me-1"></i>View Pickup QR &amp; Track
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                            @if($claim->status === 'pending' && $listing?->status === 'available')
                                <form method="POST" action="{{ route('donor.claims.accept', $claim) }}" class="d-inline"
                                      onsubmit="return confirm('Award \'{{ addslashes($listing->title) }}\' to {{ addslashes($claim->ngo?->name ?? 'this NGO') }}? Any competing pending requests will be automatically rejected.');">
                                    @csrf
                                    <button type="submit" class="btn btn-success rounded-pill px-3 shadow-sm">
                                        <i class="bi bi-check-lg me-1"></i>Accept & Award
                                    </button>
                                </form>

                                <button type="button" class="btn btn-outline-danger rounded-pill px-3 reject-claim-btn"
                                        data-bs-toggle="modal" data-bs-target="#rejectClaimModal"
                                        data-action="{{ route('donor.claims.reject', $claim) }}"
                                        data-ngo="{{ $claim->ngo?->name }}"
                                        data-title="{{ $listing->title }}">
                                    <i class="bi bi-x-lg me-1"></i>Reject
                                </button>
                            @else
                                <a href="{{ route('donor.listings.show', $listing) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i>View Listing
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                <div class="rounded-circle bg-light text-muted d-inline-flex p-3 mx-auto mb-3">
                    <i class="bi bi-inbox fs-1"></i>
                </div>
                <h4 class="fw-bold">No claim requests in this tab</h4>
                <p class="text-muted mb-0">When verified NGOs request your surplus food listings, their requests will appear here for atomic approval.</p>
            </div>
        @endforelse
    </div>

    @if($claims->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $claims->links() }}
        </div>
    @endif
</div>

<!-- Shared Reject Claim Modal -->
<div class="modal fade" id="rejectClaimModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" id="rejectClaimForm" action="">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-danger">
                        <i class="bi bi-x-circle me-1"></i>Reject Claim Request
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <p class="small text-muted mb-3">
                        Rejecting request from <strong id="modalNgoName" class="text-dark"></strong> for
                        <strong id="modalListingTitle" class="text-dark"></strong>.
                    </p>
                    <label for="rejection_reason" class="form-label small fw-semibold">Reason for Rejection <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="3"
                              minlength="5" maxlength="1000" required
                              placeholder="e.g. Pickup vehicle capacity does not match required refrigeration..."></textarea>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Confirm Rejection</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('rejectClaimForm');
    const ngoSpan = document.getElementById('modalNgoName');
    const titleSpan = document.getElementById('modalListingTitle');
    const reasonInput = document.getElementById('rejection_reason');

    document.querySelectorAll('.reject-claim-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            form.action = this.dataset.action;
            ngoSpan.textContent = this.dataset.ngo || 'this organization';
            titleSpan.textContent = this.dataset.title || 'this listing';
            reasonInput.value = '';
        });
    });
});
</script>
@endpush
