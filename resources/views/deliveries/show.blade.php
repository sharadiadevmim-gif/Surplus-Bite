@extends('layouts.app')

@section('title', 'Delivery #' . $delivery->id . ' – SurplusBite')

@push('styles')
<style>
    .lifecycle-stepper {
        display: flex;
        justify-content: space-between;
        position: relative;
        gap: 0.5rem;
    }
    .lifecycle-step {
        flex: 1;
        text-align: center;
        position: relative;
        z-index: 2;
    }
    .lifecycle-line {
        position: absolute;
        top: 22px;
        left: 12%;
        right: 12%;
        height: 4px;
        background: #e2ebe5;
        z-index: 1;
        border-radius: 999px;
    }
    .lifecycle-line-fill {
        height: 100%;
        background: linear-gradient(90deg, #10b981 0%, #059669 100%);
        border-radius: 999px;
        transition: width 0.35s ease;
    }
    .step-circle {
        width: 46px;
        height: 46px;
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        border: 3px solid #fff;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
        background: #e2e8f0;
        color: #64748b;
    }
    .step-circle.done { background: linear-gradient(135deg, #10b981 0%, #059669 100%); color: #fff; }
    .step-circle.current { background: linear-gradient(135deg, #fbbf24 0%, #d97706 100%); color: #fff; box-shadow: 0 0 0 5px rgba(245, 158, 11, 0.2); }
    .step-circle.failed { background: linear-gradient(135deg, #f87171 0%, #dc2626 100%); color: #fff; }
    .qr-box {
        display: inline-block;
        padding: 12px;
        border-radius: 16px;
        background: #f8faf9;
        border: 2px dashed #cbd5e1;
    }
    .qr-box canvas, .qr-box img {
        margin: 0 auto;
        border-radius: 8px;
        background: #fff;
        padding: 6px;
        display: block;
    }
    @media print {
        nav, footer, .no-print { display: none !important; }
    }
</style>
@endpush

@section('content')
@php
    $stepIndex = match($delivery->status) {
        'unassigned' => 0,
        'assigned' => 1,
        'picked_up' => 2,
        'delivered' => 3,
        default => -1,
    };
    $progressPct = match($stepIndex) {
        0 => 0,
        1 => 33,
        2 => 66,
        3 => 100,
        default => 0,
    };
    $statusBadge = match($delivery->status) {
        'unassigned' => 'bg-secondary',
        'assigned' => 'bg-warning text-dark',
        'picked_up' => 'bg-primary',
        'delivered' => 'bg-success',
        'failed' => 'bg-danger',
        default => 'bg-secondary',
    };
@endphp

<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3 no-print">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('dashboard') }}"
               class="btn btn-sm btn-outline-secondary rounded-circle" title="Go Back">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h2 class="fw-bold mb-0">Delivery #{{ $delivery->id }}</h2>
                    <span class="badge {{ $statusBadge }} rounded-pill px-3 py-2 text-uppercase">
                        {{ str_replace('_', ' ', $delivery->status) }}
                    </span>
                </div>
                <p class="text-muted small mb-0">
                    {{ $delivery->listing?->title }} &bull; Created {{ $delivery->created_at?->format('M d, Y h:i A') }}
                </p>
            </div>
        </div>

        <div class="d-flex gap-2">
            @if(Auth::user()->isVolunteer() && $delivery->status === 'unassigned')
                <form method="POST" action="{{ route('volunteer.deliveries.claim', $delivery) }}">
                    @csrf
                    <button type="submit" class="btn btn-success rounded-pill px-4 shadow-sm fw-semibold">
                        <i class="bi bi-bicycle me-1"></i>Accept This Delivery Job
                    </button>
                </form>
            @endif
            @if($canShowPickupQr || $canShowDropoffQr)
                <button type="button" class="btn btn-outline-secondary rounded-pill px-3" onclick="window.print()">
                    <i class="bi bi-printer me-1"></i>Print QR
                </button>
            @endif
        </div>
    </div>

    <!-- Feature 10: Lifecycle Stepper -->
    <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
        <div class="d-flex justify-content-between align-items-center mb-3">
            <h5 class="fw-bold mb-0"><i class="bi bi-signpost-split text-success me-2"></i>Delivery Lifecycle Tracker</h5>
            @if($delivery->status === 'failed')
                <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-1"></i>Terminal Failure &mdash; Listing Cancelled
                </span>
            @endif
        </div>

        <div class="lifecycle-stepper pt-1">
            <div class="lifecycle-line">
                <div class="lifecycle-line-fill" style="width: {{ $progressPct }}%;"></div>
            </div>

            <div class="lifecycle-step">
                <div class="step-circle {{ $stepIndex >= 0 ? ($stepIndex === 0 ? 'current' : 'done') : 'failed' }}">
                    <i class="bi bi-inbox"></i>
                </div>
                <div class="fw-bold small mt-2">Unassigned</div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ $delivery->created_at?->format('M d, H:i') }}</div>
            </div>

            <div class="lifecycle-step">
                <div class="step-circle {{ $stepIndex >= 1 ? ($stepIndex === 1 ? 'current' : 'done') : '' }}">
                    <i class="bi bi-person-check"></i>
                </div>
                <div class="fw-bold small mt-2">Assigned</div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ $delivery->assigned_at?->format('M d, H:i') ?? 'Pending' }}</div>
            </div>

            <div class="lifecycle-step">
                <div class="step-circle {{ $stepIndex >= 2 ? ($stepIndex === 2 ? 'current' : 'done') : '' }}">
                    <i class="bi bi-truck"></i>
                </div>
                <div class="fw-bold small mt-2">Picked Up</div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ $delivery->picked_up_at?->format('M d, H:i') ?? 'Pending' }}</div>
            </div>

            <div class="lifecycle-step">
                <div class="step-circle {{ $stepIndex === 3 ? 'done' : ($delivery->status === 'failed' ? 'failed' : '') }}">
                    <i class="bi {{ $delivery->status === 'failed' ? 'bi-x-lg' : 'bi-patch-check' }}"></i>
                </div>
                <div class="fw-bold small mt-2">{{ $delivery->status === 'failed' ? 'Failed' : 'Delivered' }}</div>
                <div class="text-muted" style="font-size: 0.72rem;">{{ $delivery->delivered_at?->format('M d, H:i') ?? 'Pending' }}</div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Column: QR Handover + Route Map + Details -->
        <div class="col-lg-8">
            <!-- Completed Impact Banner -->
            @if($delivery->status === 'delivered' && $delivery->impactLog)
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 bg-success bg-opacity-10 border border-success-subtle">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <i class="bi bi-trophy-fill text-success fs-4"></i>
                        <h5 class="fw-bold text-success mb-0">Delivery Completed & Impact Recorded!</h5>
                    </div>
                    <div class="row g-3 text-center">
                        <div class="col-4">
                            <div class="bg-white rounded-3 p-3 border">
                                <div class="small text-muted text-uppercase fw-semibold">Food Saved</div>
                                <div class="fs-4 fw-bold text-success">{{ number_format((float) $delivery->impactLog->weight_kg, 1) }} kg</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white rounded-3 p-3 border">
                                <div class="small text-muted text-uppercase fw-semibold">Meals Provided</div>
                                <div class="fs-4 fw-bold text-primary">{{ number_format($delivery->impactLog->estimated_meals) }}</div>
                            </div>
                        </div>
                        <div class="col-4">
                            <div class="bg-white rounded-3 p-3 border">
                                <div class="small text-muted text-uppercase fw-semibold">CO₂ Prevented</div>
                                <div class="fs-4 fw-bold text-dark">{{ number_format((float) $delivery->impactLog->co2_saved_kg, 1) }} kg</div>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            <!-- Feature 11: QR Code Handover Cards (Donor Pickup / NGO Dropoff) -->
            @if($canShowPickupQr || $canShowDropoffQr)
                <div class="row g-3 mb-4">
                    @if($canShowPickupQr)
                        <div class="col-md-{{ $canShowDropoffQr ? '6' : '12' }}">
                            <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100">
                                <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1">
                                        <i class="bi bi-box-arrow-up me-1"></i>Stage 1: Pickup QR
                                    </span>
                                    @if($delivery->pickup_verified_at)
                                        <span class="badge bg-success rounded-pill px-2 py-1"><i class="bi bi-check-lg"></i> Verified</span>
                                    @endif
                                </div>
                                <p class="small text-muted mb-3">
                                    Show this QR code to the assigned volunteer during food pickup.
                                </p>
                                <div id="pickupQrBox" class="qr-box mb-3"></div>
                                <div class="input-group input-group-sm no-print">
                                    <input type="text" class="form-control font-monospace text-center" readonly
                                           value="{{ $delivery->pickup_qr_token }}" id="pickupTokenField">
                                    <button class="btn btn-outline-secondary" type="button" onclick="copyToken('pickupTokenField', this)">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                                @if($delivery->pickup_verified_at)
                                    <small class="text-success d-block mt-2">
                                        Verified {{ $delivery->pickup_verified_at->format('M d, Y h:i A') }}
                                        by {{ $delivery->pickupVerifier?->name ?? 'Volunteer' }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endif

                    @if($canShowDropoffQr)
                        <div class="col-md-{{ $canShowPickupQr ? '6' : '12' }}">
                            <div class="card border-0 rounded-4 shadow-sm p-4 text-center h-100">
                                <div class="d-flex justify-content-center align-items-center gap-2 mb-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1">
                                        <i class="bi bi-box-arrow-in-down me-1"></i>Stage 2: Dropoff QR
                                    </span>
                                    @if($delivery->delivery_verified_at)
                                        <span class="badge bg-primary rounded-pill px-2 py-1"><i class="bi bi-check-lg"></i> Verified</span>
                                    @endif
                                </div>
                                <p class="small text-muted mb-3">
                                    Show this QR code to the volunteer once the food safely arrives at your facility.
                                </p>
                                <div id="dropoffQrBox" class="qr-box mb-3"></div>
                                <div class="input-group input-group-sm no-print">
                                    <input type="text" class="form-control font-monospace text-center" readonly
                                           value="{{ $delivery->delivery_qr_token }}" id="dropoffTokenField">
                                    <button class="btn btn-outline-secondary" type="button" onclick="copyToken('dropoffTokenField', this)">
                                        <i class="bi bi-clipboard"></i>
                                    </button>
                                </div>
                                @if($delivery->delivery_verified_at)
                                    <small class="text-primary d-block mt-2">
                                        Verified {{ $delivery->delivery_verified_at->format('M d, Y h:i A') }}
                                        by {{ $delivery->deliveryVerifier?->name ?? 'Volunteer' }}
                                    </small>
                                @endif
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Feature 11: Volunteer QR Scanner & Verifier -->
            @if($canScanQr && in_array($delivery->status, ['assigned', 'picked_up'], true))
                @php
                    $isPickupStage = $delivery->status === 'assigned';
                    $verifyRoute = $isPickupStage
                        ? route('deliveries.verify-pickup', $delivery)
                        : route('deliveries.verify-dropoff', $delivery);
                @endphp
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 border-start border-4 {{ $isPickupStage ? 'border-success' : 'border-primary' }} no-print">
                    <div class="d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
                        <div>
                            <h5 class="fw-bold mb-0">
                                <i class="bi bi-qr-code-scan {{ $isPickupStage ? 'text-success' : 'text-primary' }} me-2"></i>
                                {{ $isPickupStage ? 'Verify Pickup QR (At Donor)' : 'Verify Dropoff QR (At NGO)' }}
                            </h5>
                            <small class="text-muted">
                                {{ $isPickupStage
                                    ? 'Scan the donor\'s PU-... QR code to mark this food as Picked Up / In Transit.'
                                    : 'Scan the NGO\'s DO-... QR code to complete delivery and log the impact.' }}
                            </small>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-dark rounded-pill px-3" id="toggleCameraBtn">
                            <i class="bi bi-camera me-1"></i>Open Camera Scanner
                        </button>
                    </div>

                    <!-- Live Camera Scanner Box (Hidden until toggled) -->
                    <div id="qrScannerContainer" class="mb-3" style="display: none;">
                        <div id="qrReader" class="rounded-3 overflow-hidden border bg-light" style="max-width: 420px; margin: 0 auto;"></div>
                        <div class="text-center small text-muted mt-1">Point your camera at the QR code — token fills automatically.</div>
                    </div>

                    <form method="POST" action="{{ $verifyRoute }}" enctype="multipart/form-data">
                        @csrf
                        <div class="mb-3">
                            <label for="qr_token" class="form-label small fw-semibold">
                                {{ $isPickupStage ? 'Pickup QR Token (PU-...)' : 'Dropoff QR Token (DO-...)' }} <span class="text-danger">*</span>
                            </label>
                            <input type="text" class="form-control form-control-lg font-monospace @error('qr_token') is-invalid @enderror"
                                   id="qr_token" name="qr_token" value="{{ old('qr_token') }}"
                                   placeholder="{{ $isPickupStage ? 'PU-...' : 'DO-...' }}" required>
                            @error('qr_token')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        @if(!$isPickupStage)
                            <div class="mb-3">
                                <label for="proof_photo" class="form-label small fw-semibold">Delivery Proof Photo (Optional)</label>
                                <input type="file" class="form-control @error('proof_photo') is-invalid @enderror"
                                       id="proof_photo" name="proof_photo" accept="image/jpeg,image/png,image/webp">
                                <div class="form-text small">Upload a photo confirming handover at the charity.</div>
                                @error('proof_photo')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif

                        <button type="submit" class="btn {{ $isPickupStage ? 'btn-success' : 'btn-primary' }} btn-lg rounded-pill px-4 w-100 fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i>
                            {{ $isPickupStage ? 'Confirm Pickup & Start Transit' : 'Confirm Dropoff & Complete Delivery' }}
                        </button>
                    </form>
                </div>
            @endif

            <!-- Interactive Route Map (Leaflet) -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="fw-bold mb-0"><i class="bi bi-map-fill text-success me-2"></i>Pickup & Dropoff Route Map</h5>
                    <div class="small text-muted">
                        <span class="me-2"><span class="badge rounded-pill bg-success">&nbsp;</span> Donor Pickup</span>
                        <span><span class="badge rounded-pill bg-primary">&nbsp;</span> NGO Dropoff</span>
                    </div>
                </div>
                <div id="deliveryRouteMap" class="rounded-3 border" style="height: 300px; width: 100%;"></div>
            </div>

            <!-- Proof Photo & Notes History -->
            @if($delivery->proof_photo || $delivery->delivery_notes)
                <div class="card border-0 rounded-4 shadow-sm p-4">
                    <h5 class="fw-bold mb-3"><i class="bi bi-journal-text text-secondary me-2"></i>Delivery Notes & Proof</h5>
                    @if($delivery->proof_photo)
                        <div class="mb-3">
                            <img src="{{ asset('storage/' . $delivery->proof_photo) }}" alt="Delivery Proof"
                                 class="img-fluid rounded-3 border" style="max-height: 320px;">
                        </div>
                    @endif
                    @if($delivery->delivery_notes)
                        <div class="p-3 bg-light rounded-3 small text-secondary" style="white-space: pre-line;">{{ $delivery->delivery_notes }}</div>
                    @endif
                </div>
            @endif
        </div>

        <!-- Right Sidebar: Stakeholders, Assignment & Failure Controls -->
        <div class="col-lg-4">
            <!-- Feature 9: Volunteer Assignment Card -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-bicycle text-info me-2"></i>Assigned Volunteer</h5>

                @if($delivery->volunteer)
                    <div class="d-flex align-items-center gap-3 mb-3">
                        <div class="rounded-circle bg-info text-white d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                             style="width: 46px; height: 46px;">
                            {{ strtoupper(substr($delivery->volunteer->name, 0, 1)) }}
                        </div>
                        <div>
                            <div class="fw-bold text-dark">{{ $delivery->volunteer->name }}</div>
                            <small class="text-muted d-block">{{ $delivery->volunteer->email }}</small>
                            @if($delivery->volunteer->phone)
                                <small class="text-muted d-block">{{ $delivery->volunteer->phone }}</small>
                            @endif
                        </div>
                    </div>
                @else
                    <div class="alert alert-warning rounded-3 small mb-3">
                        <i class="bi bi-clock me-1"></i>No volunteer assigned yet. A volunteer can self-claim this job, or an NGO/Admin can assign one below.
                    </div>
                @endif

                @if($canAssignVolunteer)
                    <form method="POST" action="{{ route('deliveries.assign', $delivery) }}" class="no-print border-top pt-3">
                        @csrf
                        <label for="volunteer_id" class="form-label small fw-semibold">
                            {{ $delivery->volunteer ? 'Reassign Volunteer:' : 'Assign Active Volunteer:' }}
                        </label>
                        <div class="d-flex gap-2">
                            <select name="volunteer_id" id="volunteer_id" class="form-select form-select-sm" required>
                                <option value="">Choose volunteer...</option>
                                @foreach($volunteers as $vol)
                                    <option value="{{ $vol->id }}" {{ $delivery->volunteer_id === $vol->id ? 'selected' : '' }}>
                                        {{ $vol->name }}
                                    </option>
                                @endforeach
                            </select>
                            <button type="submit" class="btn btn-sm btn-primary rounded-pill px-3 flex-shrink-0">Assign</button>
                        </div>
                    </form>
                @endif
            </div>

            <!-- Route Details Card -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-box2-heart text-success me-2"></i>Handover Summary</h5>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="small text-muted text-uppercase fw-semibold mb-1">Food Item</div>
                    <div class="fw-bold text-dark">{{ $delivery->listing?->title }}</div>
                    <div class="small text-muted">
                        {{ $delivery->listing?->quantity }} {{ $delivery->listing?->unit }} &bull;
                        ~{{ $delivery->listing?->estimated_servings }} servings &bull;
                        {{ $delivery->listing?->weight_kg }} kg
                    </div>
                </div>

                <div class="mb-3 pb-3 border-bottom">
                    <div class="small text-success text-uppercase fw-semibold mb-1">
                        <i class="bi bi-geo-alt-fill me-1"></i>Pickup (Donor)
                    </div>
                    <div class="fw-bold text-dark small">{{ $delivery->listing?->donor?->name }}</div>
                    <div class="small text-muted">{{ $delivery->pickup_address }}</div>
                    @if($delivery->listing?->donor?->phone)
                        <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $delivery->listing->donor->phone }}</div>
                    @endif
                </div>

                <div>
                    <div class="small text-primary text-uppercase fw-semibold mb-1">
                        <i class="bi bi-house-heart-fill me-1"></i>Dropoff (NGO)
                    </div>
                    <div class="fw-bold text-dark small">{{ $delivery->claim?->ngo?->name }}</div>
                    <div class="small text-muted">{{ $delivery->dropoff_address }}</div>
                    @if($delivery->claim?->ngo?->phone)
                        <div class="small text-muted"><i class="bi bi-telephone me-1"></i>{{ $delivery->claim->ngo->phone }}</div>
                    @endif
                </div>
            </div>

            <!-- Recoverable / Terminal Failure Handling -->
            @if($canReportFailure)
                <div class="card border-0 rounded-4 shadow-sm p-4 no-print">
                    <h6 class="fw-bold text-danger mb-2"><i class="bi bi-exclamation-triangle me-1"></i>Issue with Delivery?</h6>
                    <p class="small text-muted mb-3">
                        Reopen this delivery for another volunteer (recoverable) or mark it failed if food can no longer be rescued.
                    </p>
                    <button type="button" class="btn btn-sm btn-outline-danger rounded-pill w-100 mb-2"
                            data-bs-toggle="modal" data-bs-target="#failureModal">
                        Report Issue / Reassign
                    </button>
                    <a href="{{ route('reports.create', ['delivery_id' => $delivery->id]) }}" class="btn btn-sm btn-light border text-danger rounded-pill w-100">
                        <i class="bi bi-shield-exclamation me-1"></i>File Safety Violation Report
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<!-- Failure / Reassignment Modal -->
@if($canReportFailure)
<div class="modal fade no-print" id="failureModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 rounded-4 shadow">
            <form method="POST" action="{{ route('deliveries.report-failure', $delivery) }}">
                @csrf
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-danger">Report Delivery Issue</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold">Issue Type</label>
                        @if($delivery->status !== 'picked_up')
                            <div class="form-check mb-2">
                                <input class="form-check-input" type="radio" name="failure_type" id="failRec" value="recoverable" checked>
                                <label class="form-check-label small" for="failRec">
                                    <strong>Recoverable (Reassign)</strong> — Resets the delivery to <code>unassigned</code> so another volunteer can take it.
                                </label>
                            </div>
                        @endif
                        <div class="form-check">
                            <input class="form-check-input" type="radio" name="failure_type" id="failTerm" value="terminal" {{ $delivery->status === 'picked_up' ? 'checked' : '' }}>
                            <label class="form-check-label small" for="failTerm">
                                <strong>Terminal (Cancel)</strong> — Food spoiled/destroyed/expired. Marks delivery <code>failed</code> and cancels listing & claim.
                            </label>
                        </div>
                    </div>

                    <label for="failureReason" class="form-label small fw-semibold">Reason <span class="text-danger">*</span></label>
                    <textarea class="form-control" id="failureReason" name="reason" rows="3" minlength="5" required
                              placeholder="Describe what happened (e.g., flat tire, donor closed, packaging damaged)..."></textarea>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-danger rounded-pill px-4">Submit Report</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif
@endsection

@push('scripts')
<!-- Zero-dependency QR Code Generator (qrcodejs) -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<!-- Live Browser QR Scanner (html5-qrcode) -->
<script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>

<script>
function copyToken(inputId, btn) {
    const input = document.getElementById(inputId);
    if (!input) return;
    navigator.clipboard.writeText(input.value).then(() => {
        const orig = btn.innerHTML;
        btn.innerHTML = '<i class="bi bi-check-lg text-success"></i>';
        setTimeout(() => { btn.innerHTML = orig; }, 1800);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    // 1. Render Pickup / Dropoff QR Codes
    const pickupQrEl = document.getElementById('pickupQrBox');
    if (pickupQrEl && typeof QRCode !== 'undefined') {
        new QRCode(pickupQrEl, {
            text: @json($delivery->pickup_qr_token),
            width: 170,
            height: 170,
            colorDark: '#065f46',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
    }

    const dropoffQrEl = document.getElementById('dropoffQrBox');
    if (dropoffQrEl && typeof QRCode !== 'undefined') {
        new QRCode(dropoffQrEl, {
            text: @json($delivery->delivery_qr_token),
            width: 170,
            height: 170,
            colorDark: '#1e3a8a',
            colorLight: '#ffffff',
            correctLevel: QRCode.CorrectLevel.H
        });
    }

    // 2. Render Leaflet Pickup & Dropoff Route Map
    const pLat = {{ (float) ($delivery->listing?->latitude ?? 40.7128) }};
    const pLng = {{ (float) ($delivery->listing?->longitude ?? -74.0060) }};
    const dLat = {{ $delivery->dropoff_latitude !== null ? (float) $delivery->dropoff_latitude : 'null' }};
    const dLng = {{ $delivery->dropoff_longitude !== null ? (float) $delivery->dropoff_longitude : 'null' }};

    const map = L.map('deliveryRouteMap').setView([pLat, pLng], 14);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    const pickupIcon = L.divIcon({
        className: 'bg-transparent',
        html: '<div style="width:28px;height:28px;border-radius:50%;background:#059669;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;"><i class="bi bi-shop"></i></div>',
        iconSize: [28, 28],
        iconAnchor: [14, 14]
    });

    const bounds = [[pLat, pLng]];
    L.marker([pLat, pLng], { icon: pickupIcon })
        .addTo(map)
        .bindPopup('<strong>Pickup (Donor)</strong><br>{{ addslashes($delivery->pickup_address) }}');

    if (dLat !== null && dLng !== null) {
        const dropIcon = L.divIcon({
            className: 'bg-transparent',
            html: '<div style="width:28px;height:28px;border-radius:50%;background:#2563eb;border:3px solid #fff;box-shadow:0 2px 8px rgba(0,0,0,.3);display:flex;align-items:center;justify-content:center;color:#fff;font-size:12px;"><i class="bi bi-house-heart"></i></div>',
            iconSize: [28, 28],
            iconAnchor: [14, 14]
        });

        L.marker([dLat, dLng], { icon: dropIcon })
            .addTo(map)
            .bindPopup('<strong>Dropoff (NGO)</strong><br>{{ addslashes($delivery->dropoff_address) }}');

        L.polyline([[pLat, pLng], [dLat, dLng]], {
            color: '#059669',
            weight: 3,
            dashArray: '8, 8',
            opacity: 0.85
        }).addTo(map);

        bounds.push([dLat, dLng]);
        map.fitBounds(bounds, { padding: [45, 45], maxZoom: 15 });
    }

    // 3. Optional Live Camera QR Scanner (html5-qrcode)
    const toggleBtn = document.getElementById('toggleCameraBtn');
    const scannerWrap = document.getElementById('qrScannerContainer');
    let html5Scanner = null;
    let scanning = false;

    if (toggleBtn && typeof Html5Qrcode !== 'undefined') {
        toggleBtn.addEventListener('click', async () => {
            if (!scanning) {
                scannerWrap.style.display = 'block';
                toggleBtn.innerHTML = '<i class="bi bi-stop-circle me-1"></i>Stop Camera';
                html5Scanner = new Html5Qrcode('qrReader');
                scanning = true;

                try {
                    await html5Scanner.start(
                        { facingMode: 'environment' },
                        { fps: 10, qrbox: { width: 220, height: 220 } },
                        (decodedText) => {
                            document.getElementById('qr_token').value = decodedText.trim();
                            html5Scanner.stop().then(() => {
                                scanning = false;
                                scannerWrap.style.display = 'none';
                                toggleBtn.innerHTML = '<i class="bi bi-check-lg text-success me-1"></i>Scanned! Open Again';
                            });
                        },
                        () => {}
                    );
                } catch (err) {
                    scanning = false;
                    scannerWrap.style.display = 'none';
                    toggleBtn.innerHTML = '<i class="bi bi-camera me-1"></i>Open Camera Scanner';
                    alert('Camera unavailable (' + err + '). You can paste the token manually below.');
                }
            } else if (html5Scanner) {
                await html5Scanner.stop();
                scanning = false;
                scannerWrap.style.display = 'none';
                toggleBtn.innerHTML = '<i class="bi bi-camera me-1"></i>Open Camera Scanner';
            }
        });
    }
});
</script>
@endpush
