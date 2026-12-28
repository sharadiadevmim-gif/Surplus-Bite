@extends('layouts.app')

@section('title', 'My Food Claims – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-bag-heart text-success me-2"></i>My Food Claim Requests
            </h2>
            <p class="text-muted mb-0">Track the status of your charity's surplus food requests, donor approvals, and pickup handovers.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('discover.map') }}" class="btn btn-outline-success rounded-pill px-3">
                <i class="bi bi-map me-1"></i>Food Map
            </a>
            <a href="{{ route('discover.index') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-search me-1"></i>Find More Food
            </a>
        </div>
    </div>

    <!-- Status Filter Pills -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-1 flex-wrap">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('ngo.claims.index', ['status' => 'all']) }}">
                        All ({{ $counts['all'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'pending' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}"
                       href="{{ route('ngo.claims.index', ['status' => 'pending']) }}">
                        <i class="bi bi-hourglass-split me-1"></i>Pending ({{ $counts['pending'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'accepted' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('ngo.claims.index', ['status' => 'accepted']) }}">
                        <i class="bi bi-check-circle me-1"></i>Accepted ({{ $counts['accepted'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'completed' ? 'active bg-primary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('ngo.claims.index', ['status' => 'completed']) }}">
                        <i class="bi bi-trophy me-1"></i>Completed ({{ $counts['completed'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'rejected' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('ngo.claims.index', ['status' => 'rejected']) }}">
                        <i class="bi bi-x-circle me-1"></i>Rejected ({{ $counts['rejected'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'cancelled' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('ngo.claims.index', ['status' => 'cancelled']) }}">
                        Cancelled ({{ $counts['cancelled'] }})
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Claims List -->
    <div class="d-flex flex-column gap-3">
        @forelse($claims as $claim)
            @php
                $listing = $claim->listing;
                $cover = $listing?->primaryImage ?? $listing?->images?->first();
            @endphp
            <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <!-- Thumbnail -->
                    <div class="col-md-2 col-sm-3">
                        <div class="rounded-3 overflow-hidden bg-light border" style="height: 96px;">
                            @if($cover)
                                <img src="{{ asset('storage/' . $cover->image_path) }}" alt="{{ $listing->title }}" class="w-100 h-100 object-fit-cover">
                            @else
                                <div class="w-100 h-100 d-flex align-items-center justify-content-center text-success">
                                    <i class="bi {{ $listing?->category?->icon ?? 'bi-basket2' }} fs-2"></i>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Details -->
                    <div class="col-md-7 col-sm-9">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                            @if($claim->status === 'pending')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-1">
                                    <i class="bi bi-hourglass-split me-1"></i>Pending Review
                                </span>
                            @elseif($claim->status === 'accepted')
                                <span class="badge bg-success rounded-pill px-3 py-1">
                                    <i class="bi bi-check-circle-fill me-1"></i>Accepted & Awarded
                                </span>
                            @elseif($claim->status === 'completed')
                                <span class="badge bg-primary rounded-pill px-3 py-1">
                                    <i class="bi bi-check2-all me-1"></i>Completed
                                </span>
                            @elseif($claim->status === 'rejected')
                                <span class="badge bg-danger rounded-pill px-3 py-1">
                                    <i class="bi bi-x-circle-fill me-1"></i>Rejected
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-1">Cancelled</span>
                            @endif

                            <span class="badge bg-light text-dark border">{{ $listing?->category?->name ?? 'Donation' }}</span>
                            <small class="text-muted">Requested {{ $claim->created_at?->diffForHumans() }}</small>
                        </div>

                        <h5 class="fw-bold mb-1 text-dark">{{ $listing?->title ?? 'Unavailable Listing' }}</h5>
                        <div class="small text-muted mb-2">
                            <i class="bi bi-shop text-success me-1"></i>{{ $listing?->donor?->name }}
                            &bull; <i class="bi bi-box-seam me-1"></i>{{ $listing?->quantity }} {{ $listing?->unit }} (~{{ $listing?->estimated_servings }} servings)
                            &bull; <i class="bi bi-geo-alt text-danger me-1"></i>{{ $listing?->pickup_address }}, {{ $listing?->city }}
                        </div>

                        @if($claim->request_notes)
                            <div class="small bg-light rounded-3 px-3 py-2 text-secondary mb-2">
                                <strong class="text-dark">Your Note:</strong> {{ $claim->request_notes }}
                            </div>
                        @endif

                        @if($claim->status === 'rejected' && $claim->rejection_reason)
                            <div class="small alert alert-danger py-2 px-3 rounded-3 mb-0">
                                <strong>Reason:</strong> {{ $claim->rejection_reason }}
                            </div>
                        @endif

                        @if($claim->delivery)
                            <div class="small alert alert-success py-2 px-3 rounded-3 mb-0 d-flex flex-wrap justify-content-between align-items-center gap-2">
                                <span>
                                    <i class="bi bi-truck me-1"></i>
                                    <strong>Delivery #{{ $claim->delivery->id }}</strong> &mdash;
                                    Status: <span class="text-uppercase fw-bold">{{ str_replace('_', ' ', $claim->delivery->status) }}</span>
                                    @if($claim->delivery->volunteer)
                                        &bull; Volunteer: {{ $claim->delivery->volunteer->name }}
                                    @else
                                        &bull; Awaiting volunteer assignment
                                    @endif
                                </span>
                                <a href="{{ route('deliveries.show', $claim->delivery) }}" class="btn btn-sm btn-primary rounded-pill px-3">
                                    <i class="bi bi-qr-code me-1"></i>Dropoff QR &amp; Track
                                </a>
                            </div>
                        @endif
                    </div>

                    <!-- Actions -->
                    <div class="col-md-3 text-md-end">
                        <div class="d-flex flex-md-column gap-2 align-items-md-end">
                            @if($listing && $listing->status === 'available')
                                <a href="{{ route('discover.show', $listing) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i>View Listing
                                </a>
                            @endif

                            @if($claim->status === 'pending')
                                <form method="POST" action="{{ route('ngo.claims.cancel', $claim) }}"
                                      onsubmit="return confirm('Cancel your pending claim request for this food donation?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3">
                                        <i class="bi bi-x-lg me-1"></i>Cancel Request
                                    </button>
                                </form>
                            @elseif($claim->status === 'cancelled' && $listing && $listing->status === 'available' && $listing->expiry_date?->isFuture())
                                <a href="{{ route('discover.show', $listing) }}" class="btn btn-sm btn-success rounded-pill px-3">
                                    <i class="bi bi-arrow-repeat me-1"></i>Request Again
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex p-3 mx-auto mb-3">
                    <i class="bi bi-basket2 fs-1"></i>
                </div>
                <h4 class="fw-bold">No food claims found</h4>
                <p class="text-muted mb-4">You haven't submitted any claim requests matching this status filter yet.</p>
                <div>
                    <a href="{{ route('discover.index') }}" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-search me-1"></i>Browse Available Surplus Food
                    </a>
                </div>
            </div>
        @endforelse
    </div>

    @if($claims->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $claims->links() }}
        </div>
    @endif
</div>
@endsection
