@extends('layouts.app')

@section('title', 'User Management – SurplusBite Admin')

@section('content')
<div class="container py-4">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-people-fill text-primary me-2"></i>User Management
            </h2>
            <p class="text-muted mb-0">Inspect platform accounts across all roles and suspend or reactivate access as needed.</p>
        </div>
        <a href="{{ route('admin.analytics.index') }}" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-bar-chart-line me-1"></i>Analytics
        </a>
    </div>

    <!-- Filters -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 align-items-center">
                <div class="col-md-4">
                    <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search name, email, or city...">
                </div>
                <div class="col-md-3">
                    <select name="role" class="form-select">
                        <option value="all" {{ $role === 'all' ? 'selected' : '' }}>All Roles ({{ $counts['all'] }})</option>
                        @foreach($roles as $r)
                            <option value="{{ $r->slug }}" {{ $role === $r->slug ? 'selected' : '' }}>{{ $r->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="status" class="form-select">
                        <option value="all" {{ $status === 'all' ? 'selected' : '' }}>All Statuses</option>
                        <option value="active" {{ $status === 'active' ? 'selected' : '' }}>Active ({{ $counts['active'] }})</option>
                        <option value="suspended" {{ $status === 'suspended' ? 'selected' : '' }}>Suspended ({{ $counts['suspended'] }})</option>
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-1">
                    <button type="submit" class="btn btn-primary rounded-pill flex-grow-1">Filter</button>
                    <a href="{{ route('admin.users.index') }}" class="btn btn-light border rounded-pill"><i class="bi bi-x"></i></a>
                </div>
            </form>
        </div>
    </div>

    <!-- Users Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th>User</th>
                        <th>Role</th>
                        <th>Verification</th>
                        <th>City</th>
                        <th>Status</th>
                        <th>Joined</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $u)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">{{ $u->name }}</div>
                                <small class="text-muted">{{ $u->email }}</small>
                            </td>
                            <td>
                                <span class="badge badge-role badge-{{ $u->role?->slug ?? 'default' }}">
                                    {{ $u->role?->name }}
                                </span>
                            </td>
                            <td class="small">
                                @if($u->isAdmin() || $u->isVolunteer())
                                    <span class="text-muted">Not required</span>
                                @elseif($u->verification?->status === 'approved')
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">Approved</span>
                                @elseif($u->verification?->status === 'rejected')
                                    <span class="badge bg-danger bg-opacity-10 text-danger rounded-pill px-2 py-1">Rejected</span>
                                @else
                                    <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1">Pending</span>
                                @endif
                            </td>
                            <td class="small text-muted">{{ $u->city ?? '—' }}</td>
                            <td>
                                <span class="badge {{ $u->status === 'active' ? 'bg-success' : 'bg-danger' }} rounded-pill px-2 py-1">
                                    {{ ucfirst($u->status) }}
                                </span>
                            </td>
                            <td class="small text-muted">{{ $u->created_at?->format('M d, Y') }}</td>
                            <td class="text-end">
                                @if($u->id === Auth::id())
                                    <span class="badge bg-light text-muted border">You</span>
                                @else
                                    <form method="POST" action="{{ route('admin.users.toggle-status', $u) }}"
                                          onsubmit="return confirm('{{ $u->status === 'active' ? 'Suspend' : 'Reactivate' }} account for {{ addslashes($u->name) }}?');">
                                        @csrf
                                        <button type="submit" class="btn btn-sm {{ $u->status === 'active' ? 'btn-outline-danger' : 'btn-outline-success' }} rounded-pill px-3">
                                            {{ $u->status === 'active' ? 'Suspend' : 'Reactivate' }}
                                        </button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="text-center py-5 text-muted">No users match your filter criteria.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($users->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
