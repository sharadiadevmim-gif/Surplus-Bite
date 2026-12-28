@extends('layouts.app')

@section('title', 'Safety Reports & Disputes – SurplusBite Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-shield-exclamation text-danger me-2"></i>Safety Reports &amp; Dispute Queue
            </h2>
            <p class="text-muted mb-0">Investigate food safety violations, damaged handovers, and incident reports.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-speedometer2 me-1"></i>Admin Dashboard
        </a>
    </div>

    <!-- Status Pills -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-1 flex-wrap">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'pending' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.reports.index', ['status' => 'pending']) }}">
                        Pending ({{ $counts['pending'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'under_review' ? 'active bg-info text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.reports.index', ['status' => 'under_review']) }}">
                        Under Review ({{ $counts['under_review'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'resolved' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.reports.index', ['status' => 'resolved']) }}">
                        Resolved ({{ $counts['resolved'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'dismissed' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.reports.index', ['status' => 'dismissed']) }}">
                        Dismissed ({{ $counts['dismissed'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.reports.index', ['status' => 'all']) }}">
                        All ({{ $counts['all'] }})
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th>Report</th>
                        <th>Reporter</th>
                        <th>Subject / Link</th>
                        <th>Submitted</th>
                        <th>Status</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($reports as $report)
                        <tr>
                            <td>
                                <div class="fw-bold">#{{ $report->id }} &bull; {{ ucfirst(str_replace('_', ' ', $report->report_type)) }}</div>
                                <small class="text-muted">{{ Str::limit($report->description, 60) }}</small>
                            </td>
                            <td>
                                <div class="fw-semibold">{{ $report->reporter?->name }}</div>
                                <span class="badge badge-role badge-{{ $report->reporter?->role?->slug ?? 'default' }}">
                                    {{ $report->reporter?->role?->name }}
                                </span>
                            </td>
                            <td class="small">
                                @if($report->foodListing)
                                    <div><i class="bi bi-box2 me-1 text-success"></i>{{ Str::limit($report->foodListing->title, 28) }}</div>
                                @endif
                                @if($report->delivery)
                                    <div><i class="bi bi-truck me-1 text-primary"></i>Delivery #{{ $report->delivery->id }}</div>
                                @endif
                                @if($report->reportedUser)
                                    <div class="text-muted">User: {{ $report->reportedUser->name }}</div>
                                @endif
                            </td>
                            <td class="small">{{ $report->created_at?->diffForHumans() }}</td>
                            <td>
                                @php
                                    $cls = match($report->status) {
                                        'resolved' => 'bg-success',
                                        'under_review' => 'bg-info',
                                        'dismissed' => 'bg-secondary',
                                        default => 'bg-warning text-dark',
                                    };
                                @endphp
                                <span class="badge {{ $cls }} rounded-pill px-2 py-1">
                                    {{ ucfirst(str_replace('_', ' ', $report->status)) }}
                                </span>
                            </td>
                            <td class="text-end">
                                <a href="{{ route('admin.reports.show', $report) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    Inspect &rarr;
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-shield-check fs-2 text-success d-block mb-1"></i>
                                No reports in this status queue.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($reports->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $reports->links() }}
        </div>
    @endif
</div>
@endsection
