@extends('layouts.app')

@section('title', 'My Surplus Food Listings – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">My Food Donations</h2>
            <p class="text-muted mb-0">Manage and track your surplus food listings, pickup windows, and claims.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('donor.dashboard') }}" class="btn btn-outline-secondary rounded-pill px-3">
                <i class="bi bi-speedometer2 me-1"></i>Donor Portal
            </a>
            <a href="{{ route('donor.listings.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>List Surplus Food
            </a>
        </div>
    </div>

    <!-- Filter Tabs & Search -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Status Filter Pills -->
                <div class="col-lg-8">
                    <ul class="nav nav-pills gap-1 flex-wrap">
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('donor.listings.index', ['status' => 'all', 'search' => $search]) }}">
                                All ({{ $counts['all'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'available' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('donor.listings.index', ['status' => 'available', 'search' => $search]) }}">
                                <i class="bi bi-check-circle me-1"></i>Available ({{ $counts['available'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'claimed' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}" 
                               href="{{ route('donor.listings.index', ['status' => 'claimed', 'search' => $search]) }}">
                                <i class="bi bi-inbox me-1"></i>Claimed ({{ $counts['claimed'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'completed' ? 'active bg-primary text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('donor.listings.index', ['status' => 'completed', 'search' => $search]) }}">
                                <i class="bi bi-trophy me-1"></i>Completed ({{ $counts['completed'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'expired' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('donor.listings.index', ['status' => 'expired', 'search' => $search]) }}">
                                <i class="bi bi-hourglass-bottom me-1"></i>Expired ({{ $counts['expired'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'cancelled' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('donor.listings.index', ['status' => 'cancelled', 'search' => $search]) }}">
                                Cancelled ({{ $counts['cancelled'] }})
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Search Form -->
                <div class="col-lg-4">
                    <form method="GET" action="{{ route('donor.listings.index') }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" 
                                   placeholder="Search food title, city, or address..." value="{{ $search }}">
                            @if($search)
                                <a href="{{ route('donor.listings.index', ['status' => $status]) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x"></i>
                                </a>
                            @endif
                            <button class="btn btn-outline-success" type="submit">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Listings Grid -->
    <div class="row g-4">
        @forelse($listings as $item)
            <div class="col-md-6 col-lg-4">
                <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden d-flex flex-column">
                    <!-- Photo Header -->
                    <div class="position-relative bg-light" style="height: 200px; overflow: hidden;">
                        @if($item->primaryImage)
                            <img src="{{ asset('storage/' . $item->primaryImage->image_path) }}" 
                                 alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover">
                        @else
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted bg-secondary bg-opacity-10">
                                <i class="bi bi-card-image fs-1 mb-1"></i>
                                <span class="small">No photo uploaded</span>
                            </div>
                        @endif

                        <!-- Status Badge Overlay -->
                        <div class="position-absolute top-0 end-0 m-3">
                            @php $ds = $item->displayStatus(); @endphp
                            @if($ds === 'available')
                                <span class="badge bg-success rounded-pill px-3 py-2 shadow-sm">
                                    <i class="bi bi-check-circle me-1"></i>Available
                                </span>
                            @elseif($ds === 'claimed')
                                <span class="badge bg-warning text-dark rounded-pill px-3 py-2 shadow-sm">
                                    <i class="bi bi-hourglass-split me-1"></i>Claimed
                                </span>
                            @elseif($ds === 'completed')
                                <span class="badge bg-primary rounded-pill px-3 py-2 shadow-sm">
                                    <i class="bi bi-check2-all me-1"></i>Completed
                                </span>
                            @elseif($ds === 'expired')
                                <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                    <i class="bi bi-x-circle-fill me-1"></i>Expired / Unavailable
                                </span>
                            @else
                                <span class="badge bg-secondary rounded-pill px-3 py-2 shadow-sm">
                                    Cancelled
                                </span>
                            @endif
                        </div>

                        <!-- Category Pill Overlay -->
                        <div class="position-absolute bottom-0 start-0 m-3">
                            <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-1 backdrop-blur">
                                <i class="bi {{ $item->category?->icon ?? 'bi-tag' }} me-1"></i>{{ $item->category?->name }}
                            </span>
                        </div>
                    </div>

                    <!-- Card Body -->
                    <div class="card-body p-4 d-flex flex-column">
                        <h5 class="fw-bold mb-2 text-dark">{{ $item->title }}</h5>
                        <p class="text-muted small mb-3 text-truncate-2" style="min-height: 40px;">
                            {{ Str::limit($item->description, 100) }}
                        </p>

                        <!-- Key Metrics Pill Row -->
                        <div class="d-flex flex-wrap gap-2 mb-3 small">
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="bi bi-box-seam me-1 text-success"></i>{{ $item->quantity }} {{ $item->unit }}
                            </span>
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="bi bi-people me-1 text-primary"></i>~{{ $item->estimated_servings }} servings
                            </span>
                            <span class="badge bg-light text-dark border px-2 py-1">
                                <i class="bi bi-thermometer-half me-1 text-info"></i>{{ ucfirst(str_replace('_', ' ', $item->storage_condition)) }}
                            </span>
                        </div>

                        <!-- Pickup Window & Expiry -->
                        <div class="border-top pt-3 small text-muted mb-3 mt-auto">
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-clock me-2 text-primary"></i>
                                <span>Pickup: <strong>{{ $item->pickup_start_time?->format('M d, H:i') }} &ndash; {{ $item->pickup_end_time?->format('H:i') }}</strong></span>
                            </div>
                            <div class="d-flex align-items-center mb-1">
                                <i class="bi bi-hourglass-bottom me-2 text-danger"></i>
                                <span>Expires: <strong>{{ $item->expiry_date?->format('M d, Y H:i') }}</strong></span>
                            </div>
                            <div class="d-flex align-items-center">
                                <i class="bi bi-geo-alt me-2 text-danger"></i>
                                <span class="text-truncate">{{ $item->pickup_address }}, {{ $item->city }}</span>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="d-flex gap-2 pt-2 border-top">
                            <a href="{{ route('donor.listings.show', $item) }}" class="btn btn-sm btn-outline-primary rounded-pill flex-grow-1">
                                <i class="bi bi-eye me-1"></i>View Details
                            </a>
                            @if($item->status === 'available')
                                <a href="{{ route('donor.listings.edit', $item) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3" title="Edit Listing">
                                    <i class="bi bi-pencil"></i>
                                </a>
                                <form method="POST" action="{{ route('donor.listings.destroy', $item) }}" class="d-inline"
                                      onsubmit="return confirm('Are you sure you want to cancel this donation listing?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-outline-danger rounded-pill px-3" title="Cancel Listing">
                                        <i class="bi bi-trash3"></i>
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                    <div class="rounded-circle bg-success bg-opacity-10 text-success d-inline-flex p-3 mx-auto mb-3">
                        <i class="bi bi-box2-heart fs-1"></i>
                    </div>
                    <h4 class="fw-bold">No surplus food listings found</h4>
                    <p class="text-muted mb-4">You have not published any surplus food donations matching the selected filters.</p>
                    <div>
                        <a href="{{ route('donor.listings.create') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                            <i class="bi bi-plus-circle me-1"></i>Create Your First Listing
                        </a>
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    <div class="mt-4 d-flex justify-content-center">
        {{ $listings->links() }}
    </div>
</div>
@endsection
