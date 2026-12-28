@extends('layouts.app')

@section('title', $listing->title . ' – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Breadcrumb -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-0 small">
                <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none">Home</a></li>
                <li class="breadcrumb-item"><a href="{{ route('discover.index') }}" class="text-decoration-none">Explore Food</a></li>
                <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($listing->title, 45) }}</li>
            </ol>
        </nav>

        <div class="d-flex gap-2">
            <a href="{{ route('discover.map', ['lat' => $listing->latitude, 'lng' => $listing->longitude, 'radius' => 10]) }}"
               class="btn btn-sm btn-outline-success rounded-pill px-3">
                <i class="bi bi-map me-1"></i>View Nearby on Map
            </a>
            <a href="{{ route('discover.index') }}" class="btn btn-sm btn-light border rounded-pill px-3">
                &larr; Back to Search
            </a>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Main Column -->
        <div class="col-lg-8">
            <!-- Photo Gallery -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4">
                @php
                    $mainImg = $listing->primaryImage ?? $listing->images->first();
                    $isExpired = $listing->isExpired();
                    $hoursLeft = (!$isExpired && $listing->expiry_date) ? max(0, now()->diffInMinutes($listing->expiry_date, false) / 60) : 99;
                @endphp
                <div class="position-relative bg-light" style="max-height: 430px; overflow: hidden;">
                    @if($mainImg)
                        <img src="{{ asset('storage/' . $mainImg->image_path) }}"
                             id="mainDetailPhoto" alt="{{ $listing->title }}"
                             class="w-100 object-fit-cover" style="max-height: 430px;{{ $isExpired ? 'filter: grayscale(70%); opacity: 0.85;' : '' }}">
                    @else
                        <div class="py-5 text-center text-muted bg-secondary bg-opacity-10">
                            <i class="bi {{ $listing->category?->icon ?? 'bi-basket2' }} fs-1 d-block mb-2 {{ $isExpired ? 'text-secondary' : 'text-success' }} opacity-75"></i>
                            <div class="fw-semibold">{{ $listing->category?->name ?? 'Surplus Food' }}</div>
                            <small>No photo uploaded for this donation</small>
                        </div>
                    @endif

                    <div class="position-absolute top-0 start-0 m-3 d-flex gap-2">
                        <span class="badge bg-dark bg-opacity-75 rounded-pill px-3 py-2 shadow-sm">
                            <i class="bi {{ $listing->category?->icon ?? 'bi-tag' }} me-1"></i>{{ $listing->category?->name }}
                        </span>
                    </div>

                    <div class="position-absolute top-0 end-0 m-3">
                        @if($isExpired)
                            <span class="badge bg-danger rounded-pill px-3 py-2 shadow-sm">
                                <i class="bi bi-x-circle-fill me-1"></i>Expired / Unavailable
                            </span>
                        @elseif($listing->status === 'available')
                            <span class="badge {{ $hoursLeft <= 2 ? 'bg-danger' : ($hoursLeft <= 6 ? 'bg-warning text-dark' : 'bg-success') }} rounded-pill px-3 py-2 shadow-sm">
                                <i class="bi bi-alarm me-1"></i>Expires {{ $listing->expiry_date?->diffForHumans() }}
                            </span>
                        @else
                            <span class="badge bg-secondary rounded-pill px-3 py-2 shadow-sm">
                                {{ ucfirst($listing->status) }}
                            </span>
                        @endif
                    </div>
                </div>

                @if($listing->images->count() > 1)
                    <div class="card-footer bg-white p-3 border-top">
                        <div class="d-flex gap-2 overflow-auto">
                            @foreach($listing->images as $img)
                                <img src="{{ asset('storage/' . $img->image_path) }}"
                                     alt="Thumbnail"
                                     class="rounded-3 border object-fit-cover {{ $img->is_primary ? 'border-success border-2' : '' }}"
                                     style="width: 82px; height: 62px; cursor: pointer;"
                                     onclick="document.getElementById('mainDetailPhoto').src = this.src;">
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            <!-- Title, Description & Metrics -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h2 class="fw-bold text-dark mb-2">{{ $listing->title }}</h2>

                @if($listing->dietaryTags->isNotEmpty())
                    <div class="d-flex flex-wrap gap-2 mb-3">
                        @foreach($listing->dietaryTags as $tag)
                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-3 py-1">
                                <i class="bi bi-check2 me-1"></i>{{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                @endif

                <p class="text-secondary mb-4" style="white-space: pre-line;">{{ $listing->description }}</p>

                <div class="row g-3">
                    <div class="col-sm-4">
                        <div class="bg-light border rounded-3 p-3 text-center">
                            <div class="small text-muted text-uppercase fw-semibold">Quantity</div>
                            <div class="fs-4 fw-bold text-dark">{{ rtrim(rtrim(number_format((float) $listing->quantity, 2), '0'), '.') }} <span class="fs-6 fw-normal text-muted">{{ $listing->unit }}</span></div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="bg-light border rounded-3 p-3 text-center">
                            <div class="small text-muted text-uppercase fw-semibold">Est. Servings</div>
                            <div class="fs-4 fw-bold text-primary">~{{ $listing->estimated_servings }} <span class="fs-6 fw-normal text-muted">people</span></div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="bg-light border rounded-3 p-3 text-center">
                            <div class="small text-muted text-uppercase fw-semibold">Est. Weight</div>
                            <div class="fs-4 fw-bold text-success">{{ $listing->weight_kg }} <span class="fs-6 fw-normal text-muted">kg</span></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Food Safety Information (Feature 13) -->
            <div class="card border-0 rounded-4 shadow-sm p-4 border-start border-4 border-success">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-shield-check text-success me-2"></i>Food Safety & Handling</h5>
                    @if($listing->safety_checklist_agreed)
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                            <i class="bi bi-patch-check-fill me-1"></i>Declared Safe
                        </span>
                    @endif
                </div>

                <div class="row g-3 small">
                    <div class="col-sm-4">
                        <div class="text-muted">Storage Condition</div>
                        <div class="fw-bold text-dark fs-6">
                            <i class="bi bi-thermometer-half text-info me-1"></i>{{ ucfirst(str_replace('_', ' ', $listing->storage_condition)) }}
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Packaging</div>
                        <div class="fw-bold text-dark fs-6">
                            <i class="bi bi-box-seam text-warning me-1"></i>{{ ucfirst(str_replace('_', ' ', $listing->packaging_status)) }}
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="text-muted">Prepared At</div>
                        <div class="fw-semibold text-dark">
                            {{ $listing->prepared_at?->format('M d, h:i A') ?? 'Not specified' }}
                        </div>
                    </div>
                    @if($listing->safety_notes)
                        <div class="col-12">
                            <div class="p-3 bg-light rounded-3 text-secondary">
                                <strong class="text-dark">Safety Notes:</strong> {{ $listing->safety_notes }}
                            </div>
                        </div>
                    @endif
                </div>
                <div class="border-top mt-3 pt-3 d-flex flex-wrap justify-content-between align-items-center gap-2 small">
                    <a href="{{ route('food-safety.guidelines') }}" class="text-success text-decoration-none fw-semibold">
                        <i class="bi bi-book me-1"></i>Read Food Safety Guidelines
                    </a>
                    @auth
                        <a href="{{ route('reports.create', ['listing_id' => $listing->id]) }}" class="text-danger text-decoration-none">
                            <i class="bi bi-flag me-1"></i>Report Safety Issue
                        </a>
                    @endauth
                </div>
            </div>
        </div>

        <!-- Right Sidebar -->
        <div class="col-lg-4">
            <!-- Action / Claim Panel -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-hand-index-thumb text-success me-2"></i>Request This Donation</h5>

                @if($isExpired || $listing->isUnavailable())
                    <div class="alert alert-danger rounded-3 small mb-3">
                        <div class="fw-bold mb-1">
                            <i class="bi bi-x-octagon-fill me-1"></i>Expired / Unavailable Food
                        </div>
                        <div>
                            This food donation passed its safe expiry deadline
                            ({{ $listing->expiry_date?->format('M d, Y h:i A') }}) and
                            <strong>cannot be claimed</strong>. An administrator can remove it below.
                        </div>
                    </div>
                    <button type="button" class="btn btn-secondary w-100 rounded-pill py-2 mb-2" disabled>
                        <i class="bi bi-slash-circle me-1"></i>Unavailable &mdash; Claiming Disabled
                    </button>
                    @auth
                        @if(Auth::user()->isAdmin())
                            <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}"
                                  onsubmit="return confirm('Permanently remove this expired food listing from SurplusBite?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100 rounded-pill py-2 fw-semibold">
                                    <i class="bi bi-trash3 me-1"></i>Admin: Remove Expired Food
                                </button>
                            </form>
                        @endif
                    @endauth
                @else
                @guest
                    <p class="text-muted small mb-3">
                        Sign in with a verified NGO / Charity account to claim this surplus food donation.
                    </p>
                    <a href="{{ route('login') }}" class="btn btn-success w-100 rounded-pill py-2 mb-2 fw-semibold">
                        <i class="bi bi-box-arrow-in-right me-1"></i>Log In to Claim
                    </a>
                    <a href="{{ route('register') }}" class="btn btn-outline-success w-100 rounded-pill py-2">
                        Register NGO Account
                    </a>
                @else
                    @if(Auth::user()->id === $listing->donor_id)
                        <p class="text-muted small mb-3">You published this donation listing.</p>
                        <a href="{{ route('donor.listings.show', $listing) }}" class="btn btn-outline-primary w-100 rounded-pill py-2">
                            <i class="bi bi-gear me-1"></i>Manage Your Listing
                        </a>
                    @elseif(Auth::user()->isNgo())
                        @if(!Auth::user()->is_verified)
                            <div class="alert alert-warning rounded-3 small mb-3">
                                <i class="bi bi-shield-exclamation me-1"></i>Your charity account must be verified by an admin before submitting claim requests.
                            </div>
                            <a href="{{ route('verification.notice') }}" class="btn btn-warning w-100 rounded-pill py-2 text-dark fw-semibold">
                                Check Verification Status
                            </a>
                        @elseif($existingClaim && $existingClaim->status !== 'cancelled')
                            @php
                                $claimAlertClass = match($existingClaim->status) {
                                    'accepted' => 'alert-success',
                                    'completed' => 'alert-primary',
                                    'rejected' => 'alert-danger',
                                    default => 'alert-warning',
                                };
                            @endphp
                            <div class="alert {{ $claimAlertClass }} rounded-3 small mb-3">
                                <div class="fw-bold mb-1">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    Claim Status: <span class="text-uppercase">{{ $existingClaim->status }}</span>
                                </div>
                                @if($existingClaim->status === 'pending')
                                    <div>Your request is awaiting donor confirmation.</div>
                                @elseif($existingClaim->status === 'accepted')
                                    <div>Congratulations! This donation has been awarded to your organization.</div>
                                @elseif($existingClaim->status === 'rejected' && $existingClaim->rejection_reason)
                                    <div><strong>Reason:</strong> {{ $existingClaim->rejection_reason }}</div>
                                @endif
                            </div>

                            @if($existingClaim->status === 'pending')
                                <form method="POST" action="{{ route('ngo.claims.cancel', $existingClaim) }}" class="mb-2"
                                      onsubmit="return confirm('Cancel your pending claim request?');">
                                    @csrf
                                    <button type="submit" class="btn btn-outline-danger w-100 rounded-pill py-2">
                                        <i class="bi bi-x-lg me-1"></i>Cancel Pending Request
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('ngo.claims.index') }}" class="btn btn-light border w-100 rounded-pill py-2">
                                View All My Claims &rarr;
                            </a>
                        @else
                            @if($errors->any())
                                <div class="alert alert-danger rounded-3 small py-2 mb-3">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            @if(($pendingClaimsCount ?? 0) > 0)
                                <div class="alert alert-info rounded-3 small py-2 mb-3">
                                    <i class="bi bi-people-fill me-1"></i>
                                    <strong>{{ $pendingClaimsCount }}</strong> other request(s) currently pending. First accepted by donor wins (atomic lock).
                                </div>
                            @endif

                            <form method="POST" action="{{ route('ngo.claims.store', $listing) }}">
                                @csrf
                                <div class="mb-3">
                                    <label for="request_notes" class="form-label small fw-semibold">Pickup / Beneficiary Note (Optional)</label>
                                    <textarea class="form-control form-control-sm" id="request_notes" name="request_notes" rows="3"
                                              maxlength="1000" placeholder="e.g. We have an insulated van ready for pickup at 3 PM for 40 shelter residents...">{{ old('request_notes') }}</textarea>
                                </div>
                                <button type="submit" class="btn btn-success w-100 rounded-pill py-2 fw-semibold shadow-sm">
                                    <i class="bi bi-hand-index-thumb me-1"></i>
                                    {{ $existingClaim?->status === 'cancelled' ? 'Resubmit Claim Request' : 'Submit Claim Request' }}
                                </button>
                            </form>
                        @endif
                    @else
                        <p class="text-muted small mb-0">
                            Only verified <strong>NGO / Charity</strong> accounts can submit food claim requests.
                        </p>
                    @endif
                @endguest
                @endif
            </div>

            <!-- Pickup Schedule & Expiry -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-clock-history text-warning me-2"></i>Pickup Schedule</h5>

                <div class="small mb-2 p-2 px-3 bg-light rounded-3">
                    <div class="text-muted">Window Opens</div>
                    <div class="fw-bold text-dark">{{ $listing->pickup_start_time?->format('M d, Y h:i A') }}</div>
                </div>
                <div class="small mb-2 p-2 px-3 bg-light rounded-3">
                    <div class="text-muted">Window Closes</div>
                    <div class="fw-bold text-dark">{{ $listing->pickup_end_time?->format('M d, Y h:i A') }}</div>
                </div>
                <div class="small p-2 px-3 bg-danger bg-opacity-10 border border-danger-subtle rounded-3 text-danger">
                    <div class="fw-semibold">Strict Expiry Deadline</div>
                    <div class="fw-bold">{{ $listing->expiry_date?->format('M d, Y h:i A') }}</div>
                </div>
            </div>

            <!-- Pickup Location Map -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-2"><i class="bi bi-geo-alt-fill text-danger me-2"></i>Pickup Location</h5>
                <div class="fw-semibold text-dark small">{{ $listing->pickup_address }}</div>
                <div class="text-muted small mb-3">{{ $listing->city }}</div>

                @if($listing->pickup_instructions)
                    <div class="alert alert-light border small p-2 px-3 rounded-3 mb-3">
                        <strong class="text-dark">Instructions:</strong> {{ $listing->pickup_instructions }}
                    </div>
                @endif

                <div id="publicDetailMap" class="rounded-3 border" style="height: 230px; width: 100%;"></div>
            </div>

            <!-- Donor Info -->
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h6 class="text-muted small fw-bold text-uppercase mb-3">Donated By</h6>
                <div class="d-flex align-items-center gap-3">
                    <div class="rounded-circle bg-success text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                         style="width: 46px; height: 46px; font-size: 1.15rem;">
                        {{ strtoupper(substr($listing->donor?->name ?? 'D', 0, 1)) }}
                    </div>
                    <div>
                        <div class="fw-bold text-dark d-flex align-items-center gap-1">
                            {{ $listing->donor?->name }}
                            @if($listing->donor?->is_verified)
                                <i class="bi bi-patch-check-fill text-success" title="Verified Donor"></i>
                            @endif
                        </div>
                        <small class="text-muted">{{ $listing->donor?->verification?->organization_name ?? $listing->donor?->city }}</small>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Nearby Other Donations -->
    @if($relatedListings->isNotEmpty())
        <div class="mt-5">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h4 class="fw-bold mb-0"><i class="bi bi-pin-map text-success me-2"></i>Other Available Donations Nearby</h4>
                <a href="{{ route('discover.index') }}" class="btn btn-sm btn-outline-success rounded-pill px-3">View All &rarr;</a>
            </div>
            <div class="row g-3">
                @foreach($relatedListings as $rel)
                    @php $relImg = $rel->primaryImage ?? $rel->images->first(); @endphp
                    <div class="col-md-4">
                        <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden">
                            <div class="d-flex gap-3 p-3 align-items-center">
                                @if($relImg)
                                    <img src="{{ asset('storage/' . $relImg->image_path) }}" class="rounded-3 object-fit-cover flex-shrink-0" style="width: 72px; height: 72px;" alt="{{ $rel->title }}">
                                @else
                                    <div class="rounded-3 bg-light border d-flex align-items-center justify-content-center flex-shrink-0 text-success" style="width: 72px; height: 72px;">
                                        <i class="bi {{ $rel->category?->icon ?? 'bi-basket2' }} fs-3"></i>
                                    </div>
                                @endif
                                <div class="min-w-0 flex-grow-1">
                                    <span class="badge bg-dark rounded-pill small mb-1">{{ number_format((float) $rel->distance, 1) }} km away</span>
                                    <h6 class="fw-bold text-truncate mb-1">
                                        <a href="{{ route('discover.show', $rel) }}" class="text-dark text-decoration-none stretched-link">{{ $rel->title }}</a>
                                    </h6>
                                    <small class="text-muted">{{ $rel->quantity }} {{ $rel->unit }} &bull; {{ $rel->expiry_date?->diffForHumans() }}</small>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ (float) $listing->latitude }};
    const lng = {{ (float) $listing->longitude }};

    const map = L.map('publicDetailMap').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('<strong>{{ addslashes($listing->title) }}</strong><br>{{ addslashes($listing->pickup_address) }}')
        .openPopup();
});
</script>
@endpush
