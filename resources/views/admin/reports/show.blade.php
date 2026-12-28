@extends('layouts.app')

@section('title', 'Report #' . $report->id . ' – SurplusBite Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.reports.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle">
                <i class="bi bi-arrow-left"></i>
            </a>
            <div>
                <h2 class="fw-bold mb-0">Report #{{ $report->id }}: {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</h2>
                <small class="text-muted">Submitted {{ $report->created_at?->format('F d, Y \a\t h:i A') }}</small>
            </div>
        </div>
        @php
            $cls = match($report->status) {
                'resolved' => 'bg-success',
                'under_review' => 'bg-info',
                'dismissed' => 'bg-secondary',
                default => 'bg-warning text-dark',
            };
        @endphp
        <span class="badge {{ $cls }} rounded-pill px-3 py-2 fs-6">
            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
        </span>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-file-text text-danger me-2"></i>Incident Description</h5>
                <p class="text-secondary mb-0" style="white-space: pre-line;">{{ $report->description }}</p>

                @if($report->evidence_photo)
                    <div class="border-top mt-4 pt-3">
                        <h6 class="fw-bold mb-2"><i class="bi bi-camera me-1"></i>Uploaded Evidence Photo</h6>
                        <img src="{{ asset('storage/' . $report->evidence_photo) }}" alt="Evidence Photo"
                             class="img-fluid rounded-3 border" style="max-height: 400px;">
                    </div>
                @endif
            </div>

            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-link-45deg text-primary me-2"></i>Linked Records</h5>
                <div class="row g-3 small">
                    <div class="col-md-6">
                        <div class="text-muted">Reporter</div>
                        <div class="fw-bold">{{ $report->reporter?->name }} ({{ $report->reporter?->email }})</div>
                        <span class="badge badge-role badge-{{ $report->reporter?->role?->slug ?? 'default' }} mt-1">
                            {{ $report->reporter?->role?->name }}
                        </span>
                    </div>
                    <div class="col-md-6">
                        <div class="text-muted">Reported User</div>
                        <div class="fw-bold">{{ $report->reportedUser?->name ?? 'Not specified' }}</div>
                        @if($report->reportedUser)
                            <div class="text-muted">{{ $report->reportedUser->email }}</div>
                        @endif
                    </div>
                    @if($report->foodListing)
                        <div class="col-md-6">
                            <div class="text-muted">Food Listing</div>
                            <a href="{{ route('discover.show', $report->foodListing) }}" class="fw-bold text-decoration-none">
                                #{{ $report->foodListing->id }} &bull; {{ $report->foodListing->title }}
                            </a>
                        </div>
                    @endif
                    @if($report->delivery)
                        <div class="col-md-6">
                            <div class="text-muted">Delivery</div>
                            <a href="{{ route('deliveries.show', $report->delivery) }}" class="fw-bold text-decoration-none">
                                Delivery #{{ $report->delivery->id }} ({{ ucfirst($report->delivery->status) }})
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-gavel text-primary me-2"></i>Admin Resolution</h5>

                @if($report->resolution_notes)
                    <div class="alert alert-light border rounded-3 small mb-3">
                        <div class="fw-bold">Previous Notes ({{ $report->resolver?->name ?? 'Admin' }}):</div>
                        <div>{{ $report->resolution_notes }}</div>
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.reports.resolve', $report) }}">
                    @csrf
                    <div class="mb-3">
                        <label for="status" class="form-label small fw-semibold">Update Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="under_review" {{ $report->status === 'under_review' ? 'selected' : '' }}>Under Review</option>
                            <option value="resolved" {{ $report->status === 'resolved' ? 'selected' : '' }}>Resolved (Action Taken)</option>
                            <option value="dismissed" {{ $report->status === 'dismissed' ? 'selected' : '' }}>Dismissed (No Violation)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="resolution_notes" class="form-label small fw-semibold">Resolution / Audit Notes <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="resolution_notes" name="resolution_notes" rows="4"
                                  minlength="5" required placeholder="Document investigation findings and actions taken...">{{ old('resolution_notes', $report->resolution_notes) }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-primary w-100 rounded-pill py-2 fw-semibold">
                        Save Decision &amp; Notify Reporter
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
