@extends('layouts.app')

@section('title', 'Account Verification – SurplusBite')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5">
                <div class="text-center mb-4">
                    @if($verification?->status === 'rejected')
                        <div class="rounded-circle bg-danger bg-opacity-10 text-danger d-inline-flex p-3 mb-3">
                            <i class="bi bi-x-circle fs-1"></i>
                        </div>
                        <h3 class="fw-bold text-danger">Verification Rejected</h3>
                        <p class="text-muted">Your documentation did not pass administrator review.</p>
                    @else
                        <div class="rounded-circle bg-warning bg-opacity-10 text-warning d-inline-flex p-3 mb-3">
                            <i class="bi bi-hourglass-split fs-1"></i>
                        </div>
                        <h3 class="fw-bold">Verification Under Review</h3>
                        <p class="text-muted">Your organization profile is currently being reviewed by SurplusBite administrators.</p>
                    @endif
                </div>

                @if($verification?->status === 'rejected' && $verification->rejection_reason)
                    <div class="alert alert-danger rounded-3 mb-4">
                        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle me-1"></i>Reason for Rejection:</div>
                        <div>{{ $verification->rejection_reason }}</div>
                    </div>
                @endif

                <div class="border rounded-3 p-3 bg-light mb-4">
                    <h6 class="fw-bold text-secondary text-uppercase small mb-3">Current Submission Details</h6>
                    <div class="row g-2 small">
                        <div class="col-sm-4 text-muted">Organization Name:</div>
                        <div class="col-sm-8 fw-semibold">{{ $verification?->organization_name ?? 'N/A' }}</div>

                        <div class="col-sm-4 text-muted">Registration / Tax ID:</div>
                        <div class="col-sm-8 fw-semibold">{{ $verification?->registration_number ?? 'N/A' }}</div>

                        <div class="col-sm-4 text-muted">Document Type:</div>
                        <div class="col-sm-8 fw-semibold">{{ $verification?->document_type ?? 'N/A' }}</div>

                        <div class="col-sm-4 text-muted">Status:</div>
                        <div class="col-sm-8">
                            <span class="badge {{ $verification?->status === 'rejected' ? 'bg-danger' : 'bg-warning text-dark' }}">
                                {{ ucfirst($verification?->status ?? 'Pending') }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Resubmit Form (If rejected or needing update) -->
                <div class="border-top pt-4">
                    <h5 class="fw-bold mb-2">Update / Resubmit Verification Documents</h5>
                    <p class="text-muted small mb-3">Upload clear business licenses, NGO charity registration, or food hygiene certificates.</p>

                    <form method="POST" action="{{ route('verification.resubmit') }}" enctype="multipart/form-data">
                        @csrf

                        <div class="row g-3 mb-3">
                            <div class="col-md-6">
                                <label for="organization_name" class="form-label small fw-semibold">Organization Legal Name</label>
                                <input type="text" class="form-control" id="organization_name" name="organization_name" 
                                       value="{{ old('organization_name', $verification?->organization_name) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="registration_number" class="form-label small fw-semibold">License / Tax / NGO ID</label>
                                <input type="text" class="form-control" id="registration_number" name="registration_number" 
                                       value="{{ old('registration_number', $verification?->registration_number) }}" required>
                            </div>

                            <div class="col-md-6">
                                <label for="document_type" class="form-label small fw-semibold">Document Type</label>
                                <select class="form-select" id="document_type" name="document_type" required>
                                    <option value="Food Hygiene / Safety Certificate">Food Hygiene / Safety Certificate</option>
                                    <option value="Trade / Business License">Commercial Trade / Business License</option>
                                    <option value="NGO Registration Certificate">Charity / NGO Registration Certificate</option>
                                    <option value="Tax Exemption Certificate">Tax Exemption Certificate</option>
                                </select>
                            </div>

                            <div class="col-md-6">
                                <label for="verification_document" class="form-label small fw-semibold">Document File (Optional)</label>
                                <input type="file" class="form-control" id="verification_document" name="verification_document" accept=".pdf,.png,.jpg,.jpeg">
                            </div>
                        </div>

                        <button type="submit" class="btn btn-success rounded-pill px-4">
                            <i class="bi bi-upload me-1"></i>Submit for Review
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
