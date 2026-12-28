@extends('layouts.app')

@section('title', 'Volunteer Delivery Jobs – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-bicycle text-info me-2"></i>Volunteer Delivery Board
            </h2>
            <p class="text-muted mb-0">Accept open food rescue runs, navigate routes, and verify handovers with QR codes.</p>
        </div>
        <a href="{{ route('volunteer.dashboard') }}" class="btn btn-light border rounded-pill px-3">
            <i class="bi bi-speedometer2 me-1"></i>Dashboard
        </a>
    </div>

    <!-- Tabs -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-1 flex-wrap">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $tab === 'available' ? 'active bg-info text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('volunteer.deliveries.index', ['tab' => 'available']) }}">
                        <i class="bi bi-geo-alt me-1"></i>Open Jobs ({{ $counts['available'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $tab === 'active' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}"
                       href="{{ route('volunteer.deliveries.index', ['tab' => 'active']) }}">
                        <i class="bi bi-truck me-1"></i>My Active ({{ $counts['active'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $tab === 'completed' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('volunteer.deliveries.index', ['tab' => 'completed']) }}">
                        <i class="bi bi-check2-circle me-1"></i>Completed ({{ $counts['completed'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $tab === 'failed' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('volunteer.deliveries.index', ['tab' => 'failed']) }}">
                        Failed ({{ $counts['failed'] }})
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Delivery Cards -->
    <div class="d-flex flex-column gap-3">
        @forelse($deliveries as $delivery)
            <div class="card border-0 rounded-4 shadow-sm p-3 p-md-4">
                <div class="row g-3 align-items-center">
                    <div class="col-lg-8">
                        <div class="d-flex flex-wrap align-items-center gap-2 mb-2">
                            <span class="badge bg-dark rounded-pill px-2 py-1">Delivery #{{ $delivery->id }}</span>
                            @php
                                $badgeCls = match($delivery->status) {
                                    'unassigned' => 'bg-info',
                                    'assigned' => 'bg-warning text-dark',
                                    'picked_up' => 'bg-primary',
                                    'delivered' => 'bg-success',
                                    default => 'bg-danger',
                                };
                            @endphp
                            <span class="badge {{ $badgeCls }} rounded-pill px-3 py-1 text-uppercase">
                                {{ str_replace('_', ' ', $delivery->status) }}
                            </span>
                            <span class="badge bg-light text-dark border">
                                {{ $delivery->listing?->quantity }} {{ $delivery->listing?->unit }} (~{{ $delivery->listing?->estimated_servings }} meals)
                            </span>
                        </div>

                        <h5 class="fw-bold mb-2 text-dark">{{ $delivery->listing?->title }}</h5>

                        <div class="row g-2 small text-muted">
                            <div class="col-md-6">
                                <div class="text-success fw-semibold"><i class="bi bi-geo-alt-fill me-1"></i>Pickup (Donor)</div>
                                <div class="text-dark">{{ $delivery->listing?->donor?->name }}</div>
                                <div>{{ $delivery->pickup_address }}</div>
                            </div>
                            <div class="col-md-6">
                                <div class="text-primary fw-semibold"><i class="bi bi-house-heart-fill me-1"></i>Dropoff (NGO)</div>
                                <div class="text-dark">{{ $delivery->claim?->ngo?->name }}</div>
                                <div>{{ $delivery->dropoff_address }}</div>
                            </div>
                        </div>

                        @if($delivery->status === 'delivered' && $delivery->impactLog)
                            <div class="mt-2 small text-success fw-semibold">
                                <i class="bi bi-trophy-fill me-1"></i>
                                Saved {{ $delivery->impactLog->weight_kg }} kg &bull; {{ $delivery->impactLog->co2_saved_kg }} kg CO₂ prevented!
                            </div>
                        @endif
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="d-flex flex-wrap justify-content-lg-end gap-2">
                            <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                <i class="bi {{ in_array($delivery->status, ['assigned', 'picked_up']) ? 'bi-qr-code-scan' : 'bi-eye' }} me-1"></i>
                                {{ in_array($delivery->status, ['assigned', 'picked_up']) ? 'Track & Scan QR' : 'View Route' }}
                            </a>

                            @if($delivery->status === 'unassigned')
                                <form method="POST" action="{{ route('volunteer.deliveries.claim', $delivery) }}"
                                      onsubmit="return confirm('Accept Delivery #{{ $delivery->id }}?');">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-success rounded-pill px-3 shadow-sm fw-semibold">
                                        <i class="bi bi-check-lg me-1"></i>Accept Job
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                <div class="rounded-circle bg-light text-muted d-inline-flex p-3 mx-auto mb-3">
                    <i class="bi bi-bicycle fs-1"></i>
                </div>
                <h4 class="fw-bold">No deliveries in this tab</h4>
                <p class="text-muted mb-0">
                    {{ $tab === 'available' ? 'All claimed donations currently have volunteers assigned. Check back soon!' : 'No deliveries match this status yet.' }}
                </p>
            </div>
        @endforelse
    </div>

    @if($deliveries->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $deliveries->links() }}
        </div>
    @endif
</div>
@endsection
