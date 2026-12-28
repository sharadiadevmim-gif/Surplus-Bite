@extends('layouts.app')

@section('title', $listing->title . ' – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb & Navigation -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('donor.listings.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle" title="Back to Listings">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0 text-dark">{{ $listing->title }}</h2>
                <span class="text-muted small">
                    Listed on {{ $listing->created_at?->format('F d, Y \a\t h:i A') }} &bull; Ref #{{ str_pad($listing->id, 5, '0', STR_PAD_LEFT) }}
                </span>
            </div>
        </div>
        <div class="d-flex gap-2 align-items-center">
            @if($listing->status === 'available')
                <a href="{{ route('donor.listings.edit', $listing) }}" class="btn btn-outline-primary rounded-pill px-3">
                    <i class="bi bi-pencil me-1"></i>Edit Listing
                </a>
                <form method="POST" action="{{ route('donor.listings.destroy', $listing) }}" class="d-inline"
                      onsubmit="return confirm('Are you sure you want to cancel this food donation?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger rounded-pill px-3">
                        <i class="bi bi-trash3 me-1"></i>Cancel Listing
                    </button>
                </form>
            @endif
            <a href="{{ route('donor.listings.index') }}" class="btn btn-light rounded-pill px-3 border">
                All Listings
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Content (Left Column) -->
        <div class="col-lg-8">
            <!-- Photo Gallery / Primary Image -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4">
                <div class="position-relative bg-light" style="max-height: 420px; overflow: hidden;">
                    @if($listing->primaryImage)
                        <img src="{{ asset('storage/' . $listing->primaryImage->image_path) }}" 
                             id="mainDisplayImage"
                             alt="{{ $listing->title }}" class="w-100 object-fit-cover" style="max-height: 420px;">
                    @elseif($listing->images->isNotEmpty())
                        <img src="{{ asset('storage/' . $listing->images->first()->image_path) }}" 
                             id="mainDisplayImage"
                             alt="{{ $listing->title }}" class="w-100 object-fit-cover" style="max-height: 420px;">
                    @else
                        <div class="py-5 text-center text-muted">
                            <i class="bi bi-image fs-1 d-block mb-2 text-secondary"></i>
                            No photos uploaded for this listing
                        </div>
                    @endif

                    <!-- Category Pill -->
                    <div class="position-absolute top-0 start-0 m-3">
                        <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-2 fs-6 shadow-sm">
                            <i class="bi {{ $listing->category?->icon ?? 'bi-tag' }} me-1"></i>{{ $listing->category?->name }}
                        </span>
                    </div>

                    <!-- Status Pill -->
                    <div class="position-absolute top-0 end-0 m-3">
                        @if($listing->status === 'available')
                            <span class="badge bg-success rounded-pill px-3 py-2 fs-6 shadow-sm">
                                <i class="bi bi-check-circle-fill me-1"></i>Available for Claim
                            </span>
                        @elseif($listing->status === 'claimed')
                            <span class="badge bg-warning text-dark rounded-pill px-3 py-2 fs-6 shadow-sm">
                                <i class="bi bi-hourglass-split me-1"></i>Claimed by NGO
                            </span>
                        @elseif($listing->status === 'completed')
                            <span class="badge bg-primary rounded-pill px-3 py-2 fs-6 shadow-sm">
                                <i class="bi bi-check2-all me-1"></i>Delivered & Completed
                            </span>
                        @elseif($listing->status === 'expired')
                            <span class="badge bg-secondary rounded-pill px-3 py-2 fs-6 shadow-sm">
                                <i class="bi bi-clock-history me-1"></i>Expired
                            </span>
                        @else
                            <span class="badge bg-danger rounded-pill px-3 py-2 fs-6 shadow-sm">
                                Cancelled
                            </span>
                        @endif
                    </div>
                </div>

                <!-- Multiple Photos Thumbnails Row -->
                @if($listing->images->count() > 1)
                    <div class="card-footer bg-white p-3 border-top">
                        <div class="d-flex gap-2 overflow-auto pb-1">
                            @foreach($listing->images as $img)
                                <div class="border rounded-3 overflow-hidden cursor-pointer thumbnail-box {{ $img->is_primary ? 'border-success border-2' : '' }}" 
                                     style="width: 80px; height: 60px; flex-shrink: 0;"
                                     onclick="document.getElementById('mainDisplayImage').src = '{{ asset('storage/' . $img->image_path) }}'">
                                    <img src="{{ asset('storage/' . $img->image_path) }}" class="w-100 h-100 object-fit-cover" alt="Thumbnail">
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Food Description & Ingredients -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-info-circle me-2 text-primary"></i>Food Description & Details</h5>
                <p class="text-secondary leading-relaxed mb-4" style="white-space: pre-line;">{{ $listing->description }}</p>

                <!-- Dietary Tags -->
                @if($listing->dietaryTags->isNotEmpty())
                    <div class="mb-4">
                        <h6 class="small fw-bold text-uppercase text-muted mb-2">Dietary Attributes & Allergens</h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach($listing->dietaryTags as $tag)
                                <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle px-3 py-2 rounded-pill">
                                    <i class="bi bi-check me-1"></i>{{ $tag->name }}
                                </span>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Quantity & Impact Metrics -->
                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="border rounded-3 p-3 text-center bg-light">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-1">Available Quantity</span>
                            <div class="fs-4 fw-bold text-dark">{{ $listing->quantity }} <span class="fs-6 fw-normal text-muted">{{ $listing->unit }}</span></div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="border rounded-3 p-3 text-center bg-light">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-1">Est. Servings</span>
                            <div class="fs-4 fw-bold text-primary">~{{ $listing->estimated_servings }} <span class="fs-6 fw-normal text-muted">meals</span></div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="border rounded-3 p-3 text-center bg-light">
                            <span class="text-muted small text-uppercase fw-semibold d-block mb-1">Estimated Weight</span>
                            <div class="fs-4 fw-bold text-success">{{ $listing->weight_kg }} <span class="fs-6 fw-normal text-muted">kg</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Food Safety Checklist (Feature 13) -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-shield-check me-2 text-success"></i>Food Safety Checklist (Feature 13)</h5>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold">
                        <i class="bi bi-patch-check-fill me-1"></i>Safety Declared
                    </span>
                </div>

                <div class="row g-3 small">
                    <div class="col-sm-6">
                        <div class="text-muted">Storage Condition:</div>
                        <div class="fw-bold fs-6 text-dark">
                            <i class="bi bi-thermometer-half text-info me-1"></i>
                            {{ ucfirst(str_replace('_', ' ', $listing->storage_condition)) }}
                        </div>
                    </div>

                    <div class="col-sm-6">
                        <div class="text-muted">Packaging Format:</div>
                        <div class="fw-bold fs-6 text-dark">
                            <i class="bi bi-box-seam text-warning me-1"></i>
                            {{ ucfirst(str_replace('_', ' ', $listing->packaging_status)) }}
                        </div>
                    </div>

                    @if($listing->prepared_at)
                        <div class="col-sm-6">
                            <div class="text-muted">Preparation Time:</div>
                            <div class="fw-semibold text-dark">{{ $listing->prepared_at->format('M d, Y h:i A') }}</div>
                        </div>
                    @endif

                    @if($listing->safety_notes)
                        <div class="col-12 mt-3">
                            <div class="text-muted mb-1">Safety & Handling Instructions:</div>
                            <div class="p-3 bg-light rounded-3 text-secondary">{{ $listing->safety_notes }}</div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Claims & Community Requests (Features 7 & 8) -->
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                    <h5 class="fw-bold text-dark mb-0"><i class="bi bi-inbox me-2 text-warning"></i>NGO Claim Requests</h5>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-light text-dark border">{{ $listing->claims->count() }} request(s)</span>
                        <a href="{{ route('donor.claims.index') }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                            Claims Inbox
                        </a>
                    </div>
                </div>

                @if($listing->delivery)
                    <div class="alert alert-success rounded-3 small mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div>
                            <i class="bi bi-truck me-1"></i>
                            <strong>Delivery #{{ $listing->delivery->id }} Active</strong> &bull;
                            Status: <span class="text-uppercase fw-bold">{{ str_replace('_', ' ', $listing->delivery->status) }}</span>
                        </div>
                        <a href="{{ route('deliveries.show', $listing->delivery) }}" class="btn btn-sm btn-success rounded-pill px-3">
                            <i class="bi bi-qr-code me-1"></i>Show Pickup QR &amp; Track
                        </a>
                    </div>
                @endif

                @if($listing->claims->isEmpty())
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-hourglass fs-2 d-block mb-1"></i>
                        No NGO claims received yet. You will be notified as soon as an organization requests this food donation.
                    </div>
                @else
                    <div class="list-group list-group-flush">
                        @foreach($listing->claims as $claim)
                            <div class="list-group-item px-0 py-3">
                                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2">
                                    <div class="flex-grow-1">
                                        <div class="d-flex align-items-center gap-2 mb-1">
                                            <span class="fw-bold text-dark">{{ $claim->ngo?->name }}</span>
                                            @if($claim->ngo?->is_verified)
                                                <i class="bi bi-patch-check-fill text-success" title="Verified NGO"></i>
                                            @endif
                                            <span class="badge bg-{{ $claim->status === 'accepted' ? 'success' : ($claim->status === 'pending' ? 'warning text-dark' : ($claim->status === 'rejected' ? 'danger' : 'secondary')) }} rounded-pill px-2 py-1">
                                                {{ ucfirst($claim->status) }}
                                            </span>
                                        </div>
                                        <div class="small text-muted mb-1">
                                            {{ $claim->ngo?->email }} &bull; Requested {{ $claim->created_at?->diffForHumans() }}
                                        </div>
                                        @if($claim->request_notes)
                                            <div class="small bg-light rounded-3 px-3 py-2 text-secondary mt-1">
                                                <strong class="text-dark">Note:</strong> {{ $claim->request_notes }}
                                            </div>
                                        @endif
                                        @if($claim->status === 'rejected' && $claim->rejection_reason)
                                            <div class="small text-danger mt-1">
                                                <strong>Reason:</strong> {{ $claim->rejection_reason }}
                                            </div>
                                        @endif
                                    </div>

                                    @if($claim->status === 'pending' && $listing->status === 'available')
                                        <div class="d-flex gap-2">
                                            <form method="POST" action="{{ route('donor.claims.accept', $claim) }}"
                                                  onsubmit="return confirm('Award this donation to {{ addslashes($claim->ngo?->name ?? 'this NGO') }}? Competing pending requests will be auto-rejected.');">
                                                @csrf
                                                <button type="submit" class="btn btn-sm btn-success rounded-pill px-3">
                                                    <i class="bi bi-check-lg me-1"></i>Accept
                                                </button>
                                            </form>
                                            <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3"
                                                    data-bs-toggle="collapse" data-bs-target="#rejectClaimForm_{{ $claim->id }}">
                                                <i class="bi bi-x-lg me-1"></i>Reject
                                            </button>
                                        </div>
                                    @endif
                                </div>

                                @if($claim->status === 'pending' && $listing->status === 'available')
                                    <div class="collapse mt-2" id="rejectClaimForm_{{ $claim->id }}">
                                        <form method="POST" action="{{ route('donor.claims.reject', $claim) }}" class="p-3 bg-light rounded-3 border">
                                            @csrf
                                            <label class="form-label small fw-semibold text-danger mb-1">Reason for Rejection:</label>
                                            <div class="input-group input-group-sm">
                                                <input type="text" name="rejection_reason" class="form-control" minlength="5" required
                                                       placeholder="Briefly explain why this request is declined...">
                                                <button type="submit" class="btn btn-danger">Submit</button>
                                            </div>
                                        </form>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
        </div>

        <!-- Sidebar (Right Column) -->
        <div class="col-lg-4">
            <!-- Pickup Schedule & Expiry (Feature 4) -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-clock-history me-2 text-warning"></i>Pickup & Expiry</h5>

                <div class="mb-3 p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1"><i class="bi bi-door-open me-1 text-success"></i>Pickup Window Opens:</div>
                    <div class="fw-bold text-dark">{{ $listing->pickup_start_time?->format('M d, Y \a\t h:i A') }}</div>
                </div>

                <div class="mb-3 p-3 bg-light rounded-3">
                    <div class="text-muted small mb-1"><i class="bi bi-door-closed me-1 text-danger"></i>Pickup Window Closes:</div>
                    <div class="fw-bold text-dark">{{ $listing->pickup_end_time?->format('M d, Y \a\t h:i A') }}</div>
                </div>

                <div class="p-3 bg-danger bg-opacity-10 border border-danger-subtle rounded-3 text-danger">
                    <div class="small fw-bold mb-1"><i class="bi bi-hourglass-bottom me-1"></i>Expiry Deadline:</div>
                    <div class="fw-bold fs-6">{{ $listing->expiry_date?->format('M d, Y \a\t h:i A') }}</div>
                    <small class="d-block mt-1">
                        @if($listing->expiry_date && $listing->expiry_date->isPast())
                            <span class="badge bg-danger">Expired</span>
                        @else
                            Expires in {{ $listing->expiry_date?->diffForHumans(null, true) }}
                        @endif
                    </small>
                </div>
            </div>

            <!-- Pickup Location & Map -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold text-dark mb-3"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>Pickup Location</h5>
                
                <div class="mb-2 fw-bold text-dark">{{ $listing->pickup_address }}</div>
                <div class="text-muted small mb-3">{{ $listing->city }} &bull; Coordinates: {{ number_format($listing->latitude, 4) }}, {{ number_format($listing->longitude, 4) }}</div>

                @if($listing->pickup_instructions)
                    <div class="alert alert-info rounded-3 p-3 small mb-3">
                        <strong><i class="bi bi-chat-left-text me-1"></i>Instructions:</strong><br>
                        {{ $listing->pickup_instructions }}
                    </div>
                @endif

                <!-- Map Container -->
                <div id="showListingMap" style="height: 240px; width: 100%;" class="rounded-3 border mb-2"></div>
            </div>

            <!-- Donor Profile Mini Card -->
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h6 class="text-muted small fw-bold text-uppercase mb-3">Food Donor Facility</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold" style="width: 48px; height: 48px; font-size: 1.2rem;">
                        {{ substr($listing->donor?->name ?? 'D', 0, 1) }}
                    </div>
                    <div>
                        <div class="fw-bold">{{ $listing->donor?->name }}</div>
                        <small class="text-muted">{{ $listing->donor?->email }}</small>
                        <div class="small text-muted">{{ $listing->donor?->phone }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ $listing->latitude }};
    const lng = {{ $listing->longitude }};

    const map = L.map('showListingMap').setView([lat, lng], 15);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('<b>{{ addslashes($listing->title) }}</b><br>{{ addslashes($listing->pickup_address) }}')
        .openPopup();
});
</script>
@endpush
