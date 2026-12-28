@extends('layouts.app')

@section('title', 'Partner Account Verifications – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-2">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('admin.dashboard') }}" class="btn btn-sm btn-outline-secondary rounded-circle" title="Back to Dashboard">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="fw-bold mb-0">Partner Account Verifications</h2>
            </div>
            <p class="text-muted mb-0 ms-4 ps-2">Review, verify, and approve Donor and NGO organizations before platform participation (Feature 2).</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill px-3">
                <i class="bi bi-speedometer2 me-1"></i>Admin Dashboard
            </a>
        </div>
    </div>

    <!-- Status Tabs & Search -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center justify-content-between">
                <!-- Status Filter Pills -->
                <div class="col-md-7">
                    <ul class="nav nav-pills gap-1">
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'pending' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}" 
                               href="{{ route('admin.verifications.index', ['status' => 'pending', 'search' => $search]) }}">
                                <i class="bi bi-clock-history me-1"></i>Pending Review 
                                <span class="badge bg-white text-dark ms-1">{{ $counts['pending'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'approved' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('admin.verifications.index', ['status' => 'approved', 'search' => $search]) }}">
                                <i class="bi bi-check-circle me-1"></i>Confirmed / Approved 
                                <span class="badge bg-white text-dark ms-1">{{ $counts['approved'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'rejected' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('admin.verifications.index', ['status' => 'rejected', 'search' => $search]) }}">
                                <i class="bi bi-x-circle me-1"></i>Rejected 
                                <span class="badge bg-white text-dark ms-1">{{ $counts['rejected'] }}</span>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}" 
                               href="{{ route('admin.verifications.index', ['status' => 'all', 'search' => $search]) }}">
                                All ({{ $counts['all'] }})
                            </a>
                        </li>
                    </ul>
                </div>

                <!-- Search Bar -->
                <div class="col-md-5">
                    <form method="GET" action="{{ route('admin.verifications.index') }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <div class="input-group">
                            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                            <input type="text" name="search" class="form-control border-start-0" 
                                   placeholder="Search organization, license, or applicant..." value="{{ $search }}">
                            @if($search)
                                <a href="{{ route('admin.verifications.index', ['status' => $status]) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x"></i>
                                </a>
                            @endif
                            <button class="btn btn-outline-primary" type="submit">Search</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Verifications Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th style="width: 25%;">Organization</th>
                        <th style="width: 20%;">Applicant & Role</th>
                        <th style="width: 20%;">License & Document</th>
                        <th style="width: 15%;">Submitted</th>
                        <th style="width: 10%;">Status</th>
                        <th style="width: 10%;" class="text-end">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($verifications as $v)
                        <tr>
                            <!-- Organization -->
                            <td>
                                <div class="fw-bold text-dark fs-6">{{ $v->organization_name }}</div>
                                <div class="small text-muted font-monospace">ID: {{ $v->registration_number }}</div>
                            </td>

                            <!-- Applicant -->
                            <td>
                                <div class="fw-semibold">{{ $v->user?->name ?? 'Deleted User' }}</div>
                                <div class="small text-muted">{{ $v->user?->email }}</div>
                                <span class="badge badge-role badge-{{ $v->user?->role?->slug ?? 'default' }} mt-1">
                                    {{ $v->user?->role?->name ?? 'Partner' }}
                                </span>
                            </td>

                            <!-- License & Document Type -->
                            <td>
                                <div class="fw-semibold text-secondary small">{{ $v->document_type }}</div>
                                <span class="badge bg-light text-muted border small mt-1">
                                    <i class="bi bi-file-earmark-check me-1"></i>Recorded License
                                </span>
                            </td>

                            <!-- Submitted -->
                            <td>
                                <div>{{ $v->created_at?->format('M d, Y') }}</div>
                                <small class="text-muted">{{ $v->created_at?->diffForHumans() }}</small>
                            </td>

                            <!-- Status -->
                            <td>
                                @if($v->status === 'approved')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold">
                                        <i class="bi bi-check-circle-fill me-1"></i>Approved
                                    </span>
                                @elseif($v->status === 'rejected')
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-3 py-2 fw-bold">
                                        <i class="bi bi-x-circle-fill me-1"></i>Rejected
                                    </span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-3 py-2 fw-bold">
                                        <i class="bi bi-hourglass-split me-1"></i>Pending
                                    </span>
                                @endif
                            </td>

                            <!-- Actions -->
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    @if($v->status === 'pending')
                                        <!-- One-Click Approve Form -->
                                        <form method="POST" action="{{ route('admin.verifications.approve', $v) }}" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success rounded-pill px-3" 
                                                    onclick="return confirm('Confirm verification for {{ addslashes($v->organization_name) }}?')"
                                                    title="Confirm & Approve Account">
                                                <i class="bi bi-check-lg me-1"></i>Confirm
                                            </button>
                                        </form>

                                        <!-- Reject Button triggering modal -->
                                        <button type="button" class="btn btn-sm btn-outline-danger rounded-pill px-3 reject-modal-btn" 
                                                data-id="{{ $v->id }}"
                                                data-name="{{ $v->organization_name }}"
                                                data-bs-toggle="modal" 
                                                data-bs-target="#rejectModal"
                                                title="Reject Application">
                                            <i class="bi bi-x-lg me-1"></i>Reject
                                        </button>
                                    @else
                                        <!-- Detailed Dossier link -->
                                        <a href="{{ route('admin.verifications.show', $v) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-3">
                                            <i class="bi bi-eye me-1"></i>Dossier
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-1 text-secondary d-block mb-2"></i>
                                No verification applications found matching your criteria.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($verifications->hasPages())
            <div class="card-footer bg-white py-3 border-top">
                {{ $verifications->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Modal for Rejection Reason -->
<div class="modal fade" id="rejectModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form method="POST" id="rejectForm" action="" class="modal-content rounded-4 border-0 shadow">
            @csrf
            <div class="modal-header border-bottom py-3">
                <h5 class="modal-title fw-bold text-danger">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Reject Partner Verification
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body py-4">
                <p class="text-muted small mb-3">
                    You are rejecting the account for <strong id="rejectOrgName" class="text-dark"></strong>. 
                    Please provide an explanatory reason so the applicant can correct their information and resubmit.
                </p>

                <div class="mb-3">
                    <label for="rejection_reason" class="form-label small fw-semibold">Reason for Rejection (Required)</label>
                    <textarea class="form-control" id="rejection_reason" name="rejection_reason" rows="4" required 
                              placeholder="e.g. Health inspection certificate is expired, or registration license number does not match registered business entity."></textarea>
                </div>
            </div>
            <div class="modal-footer border-top py-2">
                <button type="button" class="btn btn-light rounded-pill px-3" data-bs-dismiss="modal">Cancel</button>
                <button type="submit" class="btn btn-danger rounded-pill px-4">
                    <i class="bi bi-x-circle me-1"></i>Confirm Rejection
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    document.querySelectorAll('.reject-modal-btn').forEach(button => {
        button.addEventListener('click', function() {
            const id = this.getAttribute('data-id');
            const name = this.getAttribute('data-name');
            document.getElementById('rejectOrgName').textContent = name;
            document.getElementById('rejectForm').action = `/admin/verifications/${id}/reject`;
        });
    });
</script>
@endpush
@endsection
