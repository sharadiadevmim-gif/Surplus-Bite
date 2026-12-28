@extends('layouts.app')

@section('title', 'Activity Audit Logs – SurplusBite Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-journal-code text-secondary me-2"></i>System Activity Audit Logs
            </h2>
            <p class="text-muted mb-0">Immutable record of verifications, listings, claims, QR handovers, expirations, and admin actions.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.audit-logs.export') }}" class="btn btn-outline-success rounded-pill px-3">
                <i class="bi bi-download me-1"></i>Export CSV
            </a>
            <a href="{{ route('admin.analytics.index') }}" class="btn btn-outline-primary rounded-pill px-3">
                Analytics
            </a>
        </div>
    </div>

    <!-- Filter Bar -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.audit-logs.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search description, action, or actor...">
                </div>
                <div class="col-md-3">
                    <select name="entity_type" class="form-select">
                        <option value="all" {{ $entityType === 'all' ? 'selected' : '' }}>All Entity Types</option>
                        @foreach($entityTypes as $et)
                            <option value="{{ $et }}" {{ $entityType === $et ? 'selected' : '' }}>{{ $et }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="action" class="form-select">
                        <option value="all" {{ $action === 'all' ? 'selected' : '' }}>All Actions</option>
                        @foreach($actions as $act)
                            <option value="{{ $act }}" {{ $action === $act ? 'selected' : '' }}>{{ $act }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-dark rounded-pill flex-grow-1">Filter</button>
                    <a href="{{ route('admin.audit-logs.index') }}" class="btn btn-light border rounded-pill"><i class="bi bi-x"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Audit Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0 small">
                <thead class="table-light text-uppercase text-muted">
                    <tr>
                        <th>Timestamp</th>
                        <th>Actor</th>
                        <th>Action</th>
                        <th>Entity</th>
                        <th>Description</th>
                        <th>IP</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logs as $log)
                        <tr>
                            <td class="text-nowrap text-muted">{{ $log->created_at?->format('M d, Y H:i:s') }}</td>
                            <td>
                                <div class="fw-semibold">{{ $log->user?->name ?? 'System' }}</div>
                                @if($log->user?->role)
                                    <span class="badge badge-role badge-{{ $log->user->role->slug }}" style="font-size: 0.62rem;">{{ $log->user->role->name }}</span>
                                @endif
                            </td>
                            <td><code class="text-primary">{{ $log->action }}</code></td>
                            <td class="text-nowrap">
                                <span class="badge bg-light text-dark border">{{ $log->entity_type }} #{{ $log->entity_id }}</span>
                            </td>
                            <td class="text-secondary">{{ $log->description }}</td>
                            <td class="font-monospace text-muted">{{ $log->ip_address ?? '—' }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-center py-5 text-muted">No audit log events match your filters.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($logs->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $logs->links() }}
        </div>
    @endif
</div>
@endsection
