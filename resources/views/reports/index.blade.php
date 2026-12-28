@extends('layouts.app')

@section('title', 'My Safety & Incident Reports – SurplusBite')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-shield-exclamation text-danger me-2"></i>My Safety &amp; Incident Reports
            </h2>
            <p class="text-muted mb-0">Track the status of food safety violations or delivery issues you have reported.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('food-safety.guidelines') }}" class="btn btn-outline-success rounded-pill px-3">
                <i class="bi bi-shield-check me-1"></i>Safety Guide
            </a>
            <a href="{{ route('reports.create') }}" class="btn btn-danger rounded-pill px-4 shadow-sm">
                <i class="bi bi-plus-circle me-1"></i>New Report
            </a>
        </div>
    </div>

    <div class="d-flex flex-column gap-3">
        @forelse($reports as $report)
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-2">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <span class="fw-bold text-dark">Report #{{ $report->id }}</span>
                        <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-1">
                            {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}
                        </span>
                        @php
                            $sBadge = match($report->status) {
                                'resolved' => 'bg-success',
                                'under_review' => 'bg-info',
                                'dismissed' => 'bg-secondary',
                                default => 'bg-warning text-dark',
                            };
                        @endphp
                        <span class="badge {{ $sBadge }} rounded-pill px-3 py-1">
                            {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                        </span>
                    </div>
                    <small class="text-muted">{{ $report->created_at?->format('M d, Y h:i A') }}</small>
                </div>

                <p class="text-secondary small mb-2" style="white-space: pre-line;">{{ $report->description }}</p>

                <div class="d-flex flex-wrap gap-3 small text-muted mb-2">
                    @if($report->foodListing)
                        <span><i class="bi bi-box2 me-1"></i>Listing: <strong>{{ $report->foodListing->title }}</strong></span>
                    @endif
                    @if($report->delivery)
                        <span><i class="bi bi-truck me-1"></i>Delivery #{{ $report->delivery->id }}</span>
                    @endif
                </div>

                @if($report->resolution_notes)
                    <div class="alert alert-{{ $report->status === 'resolved' ? 'success' : 'light border' }} rounded-3 small mb-0 mt-2">
                        <strong>Admin Resolution ({{ $report->resolver?->name ?? 'Admin' }}):</strong> {{ $report->resolution_notes }}
                    </div>
                @endif
            </div>
        @empty
            <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                <i class="bi bi-shield-check fs-1 text-success d-block mb-2"></i>
                <h5 class="fw-bold">No reports submitted</h5>
                <p class="text-muted small mb-0">If you ever encounter a food safety issue or delivery incident, report it here for immediate admin review.</p>
            </div>
        @endforelse
    </div>

    @if($reports->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
