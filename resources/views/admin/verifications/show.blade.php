@extends('layouts.app')

@section('title', 'Partner Dossier – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.verifications.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="fw-bold mb-0">{{ $verification->organization_name }}</h2>
            </div>
            <p class="text-muted mb-0 ms-4 ps-2">Verification Dossier & Account History</p>
        </div>
        <div>
            <span class="badge badge-role badge-{{ $verification->user?->role?->slug ?? 'default' }} fs-6 px-3 py-2">
                {{ $verification->user?->role?->name ?? 'Partner' }}
            </span>
        </div>
    </div>

    <div class="row g-4">
        <!-- Main Details -->
        <div class="col-lg-8">
            <!-- Organization Credentials Card -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-building me-2 text-primary"></i>Organization Credentials</h5>
                <div class="row g-3 small">
                    <div class="col-sm-4 text-muted">Registered Name:</div>
                    <div class="col-sm-8 fw-bold fs-6">{{ $verification->organization_name }}</div>

                    <div class="col-sm-4 text-muted">Registration / License ID:</div>
                    <div class="col-sm-8 font-monospace fw-semibold">{{ $verification->registration_number }}</div>

                    <div class="col-sm-4 text-muted">Document / License Type:</div>
                    <div class="col-sm-8 fw-semibold">{{ $verification->document_type }}</div>

                    <div class="col-sm-4 text-muted">Initial Submission:</div>
                    <div class="col-sm-8">{{ $verification->created_at?->format('F d, Y \a\t h:i A') }} ({{ $verification->created_at?->diffForHumans() }})</div>

                    <div class="col-sm-4 text-muted">Current Verification Status:</div>
                    <div class="col-sm-8">
                        @if($verification->status === 'approved')
                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-1 fw-bold">Approved</span>
                        @elseif($verification->status === 'rejected')
                            <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1 fw-bold">Rejected</span>
                        @else
                            <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-1 fw-bold">Pending Review</span>
                        @endif
                    </div>
                </div>

                @if($verification->status === 'rejected' && $verification->rejection_reason)
                    <div class="alert alert-danger rounded-3 mt-3 mb-0">
                        <div class="fw-bold"><i class="bi bi-exclamation-octagon me-1"></i>Rejection Explanation:</div>
                        <div class="small mt-1">{{ $verification->rejection_reason }}</div>
                    </div>
                @endif

                @if($verification->status === 'approved' && $verification->verified_at)
                    <div class="alert alert-success rounded-3 mt-3 mb-0 small">
                        <i class="bi bi-patch-check-fill me-1"></i>Approved by 
                        <strong>{{ $verification->verifier?->name ?? 'Administrator' }}</strong> on {{ $verification->verified_at->format('M d, Y \a\t h:i A') }}.
                    </div>
                @endif
            </div>

            <!-- Applicant User Information -->
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-person-badge me-2 text-success"></i>Primary Contact / Account Holder</h5>
                <div class="row g-3 small">
                    <div class="col-sm-4 text-muted">Contact Person:</div>
                    <div class="col-sm-8 fw-bold">{{ $verification->user?->name }}</div>

                    <div class="col-sm-4 text-muted">Email Address:</div>
                    <div class="col-sm-8">{{ $verification->user?->email }}</div>

                    <div class="col-sm-4 text-muted">Phone Number:</div>
                    <div class="col-sm-8">{{ $verification->user?->phone ?? 'Not provided' }}</div>

                    <div class="col-sm-4 text-muted">Facility Address:</div>
                    <div class="col-sm-8">{{ $verification->user?->address ?? 'Not provided' }}, {{ $verification->user?->city }}</div>

                    <div class="col-sm-4 text-muted">Account State:</div>
                    <div class="col-sm-8">
                        <span class="badge bg-{{ $verification->user?->status === 'active' ? 'success' : 'danger' }}">
                            {{ ucfirst($verification->user?->status) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Sidebar Actions -->
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-3">Administrator Decision</h5>

                @if($verification->status === 'pending')
                    <p class="text-muted small">Verify the registration number and license type before approving account participation.</p>

                    <!-- Approve Form -->
                    <form method="POST" action="{{ route('admin.verifications.approve', $verification) }}" class="mb-3">
                        @csrf
                        <button type="submit" class="btn btn-success w-100 rounded-pill py-2 shadow-sm"
                                onclick="return confirm('Confirm verification for {{ addslashes($verification->organization_name) }}?')">
                            <i class="bi bi-check-circle-fill me-2"></i>Confirm & Approve Account
                        </button>
                    </form>

                    <!-- Reject Form -->
                    <button type="button" class="btn btn-outline-danger w-100 rounded-pill py-2" data-bs-toggle="collapse" data-bs-target="#rejectCollapse">
                        <i class="bi bi-x-circle me-2"></i>Reject Application...
                    </button>

                    <div class="collapse mt-3" id="rejectCollapse">
                        <form method="POST" action="{{ route('admin.verifications.reject', $verification) }}" class="border rounded-3 p-3 bg-light">
                            @csrf
                            <label for="rejection_reason" class="form-label small fw-semibold text-danger">Provide Reason for Rejection:</label>
                            <textarea class="form-control mb-2" id="rejection_reason" name="rejection_reason" rows="3" required 
                                      placeholder="Explain what was wrong with the credentials..."></textarea>
                            <button type="submit" class="btn btn-danger btn-sm w-100 rounded-pill">
                                Submit Rejection
                            </button>
                        </form>
                    </div>
                @elseif($verification->status === 'approved')
                    <div class="text-center py-3 text-success">
                        <i class="bi bi-check-circle-fill fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold">Account is Confirmed</h6>
                        <p class="text-muted small mb-0">This partner is verified and authorized to participate in surplus food donations and claims.</p>
                    </div>
                @else
                    <div class="text-center py-3 text-danger">
                        <i class="bi bi-x-circle-fill fs-1 d-block mb-2"></i>
                        <h6 class="fw-bold">Application is Rejected</h6>
                        <p class="text-muted small mb-0">Partner may update their credentials and resubmit for reconsideration.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
