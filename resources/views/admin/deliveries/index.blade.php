@extends('layouts.app')

@section('title', 'Manage Deliveries – SurplusBite Admin')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-truck text-info me-2"></i>Delivery Operations & Volunteer Dispatch
            </h2>
            <p class="text-muted mb-0">Monitor every rescue lifecycle, assign or reassign volunteers, and inspect QR verification statuses.</p>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-primary rounded-pill px-3">
            <i class="bi bi-speedometer2 me-1"></i>Admin Dashboard
        </a>
    </div>

    <!-- Filter Pills -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-1 flex-wrap">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.deliveries.index', ['status' => 'all']) }}">All ({{ $counts['all'] }})</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'unassigned' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.deliveries.index', ['status' => 'unassigned']) }}">Unassigned ({{ $counts['unassigned'] }})</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'assigned' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.deliveries.index', ['status' => 'assigned']) }}">Assigned ({{ $counts['assigned'] }})</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'picked_up' ? 'active bg-primary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.deliveries.index', ['status' => 'picked_up']) }}">Picked Up ({{ $counts['picked_up'] }})</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'delivered' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.deliveries.index', ['status' => 'delivered']) }}">Delivered ({{ $counts['delivered'] }})</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $status === 'failed' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('admin.deliveries.index', ['status' => 'failed']) }}">Failed ({{ $counts['failed'] }})</a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th>ID & Donation</th>
                        <th>Route</th>
                        <th>Status / QR</th>
                        <th>Volunteer Dispatch</th>
                        <th class="text-end">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($deliveries as $delivery)
                        <tr>
                            <td>
                                <div class="fw-bold text-dark">#{{ $delivery->id }} &bull; {{ Str::limit($delivery->listing?->title, 34) }}</div>
                                <small class="text-muted">{{ $delivery->listing?->quantity }} {{ $delivery->listing?->unit }}</small>
                            </td>
                            <td class="small">
                                <div><span class="text-success fw-semibold">From:</span> {{ $delivery->listing?->donor?->name }}</div>
                                <div><span class="text-primary fw-semibold">To:</span> {{ $delivery->claim?->ngo?->name }}</div>
                            </td>
                            <td>
                                @php
                                    $cls = match($delivery->status) {
                                        'unassigned' => 'bg-secondary',
                                        'assigned' => 'bg-warning text-dark',
                                        'picked_up' => 'bg-primary',
                                        'delivered' => 'bg-success',
                                        default => 'bg-danger',
                                    };
                                @endphp
                                <span class="badge {{ $cls }} rounded-pill px-2 py-1 text-uppercase">{{ str_replace('_', ' ', $delivery->status) }}</span>
                                <div class="small text-muted mt-1">
                                    PU: <i class="bi {{ $delivery->pickup_verified_at ? 'bi-check-circle-fill text-success' : 'bi-circle text-muted' }}"></i>
                                    &nbsp;DO: <i class="bi {{ $delivery->delivery_verified_at ? 'bi-check-circle-fill text-primary' : 'bi-circle text-muted' }}"></i>
                                </div>
                            </td>
                            <td style="min-width: 230px;">
                                @if(in_array($delivery->status, ['unassigned', 'assigned'], true))
                                    <form method="POST" action="{{ route('deliveries.assign', $delivery) }}" class="d-flex gap-1">
                                        @csrf
                                        <select name="volunteer_id" class="form-select form-select-sm" required>
                                            <option value="">Select volunteer...</option>
                                            @foreach($volunteers as $vol)
                                                <option value="{{ $vol->id }}" {{ $delivery->volunteer_id === $vol->id ? 'selected' : '' }}>
                                                    {{ $vol->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        <button type="submit" class="btn btn-sm btn-primary rounded-pill px-2">Save</button>
                                    </form>
                                @else
                                    <span class="small fw-semibold">{{ $delivery->volunteer?->name ?? 'None' }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                    <i class="bi bi-eye me-1"></i>Track / QR
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <i class="bi bi-truck fs-2 d-block mb-1"></i>
                                No delivery records found for this status.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($deliveries->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $deliveries->links() }}
        </div>
    @endif
</div>
@endsection
