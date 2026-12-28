@extends('layouts.app')

@section('title', 'Food Listings & Expired Cleanup – SurplusBite Admin')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-hourglass-bottom text-danger me-2"></i>Food Listings &amp; Expired Food Removal
            </h2>
            <p class="text-muted mb-0">
                Review expired/unavailable food donations marked by the scheduler and remove them from the platform.
            </p>
        </div>
        <div class="d-flex flex-wrap gap-2">
            <form method="POST" action="{{ route('admin.expire-listings.sweep') }}">
                @csrf
                <button type="submit" class="btn btn-outline-warning text-dark rounded-pill px-3 shadow-sm fw-semibold">
                    <i class="bi bi-clock-history me-1"></i>Run Expiry Sweep
                    @if($counts['overdue_pending'] > 0)
                        <span class="badge bg-danger text-white ms-1">{{ $counts['overdue_pending'] }}</span>
                    @endif
                </button>
            </form>

            @if($counts['expired'] > 0)
                <form method="POST" action="{{ route('admin.listings.purge-expired') }}"
                      onsubmit="return confirm('Remove ALL {{ $counts['expired'] }} expired / unavailable food listing(s) from SurplusBite?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger rounded-pill px-4 shadow-sm fw-semibold">
                        <i class="bi bi-trash3-fill me-1"></i>Remove All Expired ({{ $counts['expired'] }})
                    </button>
                </form>
            @endif

            <a href="{{ route('admin.dashboard') }}" class="btn btn-light border rounded-pill px-3">
                Dashboard
            </a>
        </div>
    </div>

    <!-- Filter Tabs & Search -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <div class="row g-3 align-items-center justify-content-between">
                <div class="col-lg-8">
                    <ul class="nav nav-pills gap-1 flex-wrap">
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'expired' ? 'active bg-danger text-white fw-bold' : 'text-secondary' }}"
                               href="{{ route('admin.listings.index', ['status' => 'expired', 'search' => $search]) }}">
                                <i class="bi bi-x-circle me-1"></i>Expired / Unavailable ({{ $counts['expired'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'available' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                               href="{{ route('admin.listings.index', ['status' => 'available', 'search' => $search]) }}">
                                Available ({{ $counts['available'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'claimed' ? 'active bg-warning text-dark fw-bold' : 'text-secondary' }}"
                               href="{{ route('admin.listings.index', ['status' => 'claimed', 'search' => $search]) }}">
                                Claimed ({{ $counts['claimed'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'completed' ? 'active bg-primary text-white fw-bold' : 'text-secondary' }}"
                               href="{{ route('admin.listings.index', ['status' => 'completed', 'search' => $search]) }}">
                                Completed ({{ $counts['completed'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'cancelled' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}"
                               href="{{ route('admin.listings.index', ['status' => 'cancelled', 'search' => $search]) }}">
                                Cancelled ({{ $counts['cancelled'] }})
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link rounded-pill px-3 {{ $status === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}"
                               href="{{ route('admin.listings.index', ['status' => 'all', 'search' => $search]) }}">
                                All ({{ $counts['all'] }})
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="col-lg-4">
                    <form method="GET" action="{{ route('admin.listings.index') }}">
                        <input type="hidden" name="status" value="{{ $status }}">
                        <div class="input-group input-group-sm">
                            <input type="text" class="form-control" name="search" value="{{ $search }}" placeholder="Search title, donor, city...">
                            <button type="submit" class="btn btn-outline-primary">Search</button>
                            @if($search)
                                <a href="{{ route('admin.listings.index', ['status' => $status]) }}" class="btn btn-outline-secondary">
                                    <i class="bi bi-x"></i>
                                </a>
                            @endif
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Listings Table -->
    <div class="card border-0 rounded-4 shadow-sm">
        <div class="table-responsive">
            <table class="table align-middle table-hover mb-0">
                <thead class="table-light small text-uppercase text-secondary">
                    <tr>
                        <th>Food Donation</th>
                        <th>Donor</th>
                        <th>Quantity</th>
                        <th>Expiry Deadline</th>
                        <th>Status</th>
                        <th class="text-end">Admin Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($listings as $item)
                        @php
                            $isExpired = $item->isExpired();
                            $ds = $item->displayStatus();
                            $canRemove = $item->status !== 'claimed';
                        @endphp
                        <tr class="{{ $isExpired ? 'table-danger bg-opacity-10' : '' }}">
                            <td>
                                <div class="fw-bold text-dark">{{ $item->title }}</div>
                                <small class="text-muted">
                                    #{{ $item->id }} &bull; {{ $item->category?->name }} &bull; {{ $item->city }}
                                </small>
                            </td>
                            <td class="small">
                                <div class="fw-semibold">{{ $item->donor?->name }}</div>
                                <div class="text-muted">{{ $item->donor?->email }}</div>
                            </td>
                            <td class="small">{{ $item->quantity }} {{ $item->unit }}</td>
                            <td class="small">
                                <div class="fw-semibold {{ $isExpired ? 'text-danger' : 'text-dark' }}">
                                    {{ $item->expiry_date?->format('M d, Y h:i A') }}
                                </div>
                                <small class="{{ $isExpired ? 'text-danger fw-semibold' : 'text-muted' }}">
                                    {{ $item->expiry_date?->diffForHumans() }}
                                </small>
                            </td>
                            <td>
                                @if($isExpired)
                                    <span class="badge bg-danger rounded-pill px-3 py-1">
                                        <i class="bi bi-x-circle-fill me-1"></i>Expired / Unavailable
                                    </span>
                                    @if($item->status === 'available')
                                        <div class="text-muted" style="font-size: 0.68rem;">Awaiting scheduler sweep</div>
                                    @endif
                                @elseif($ds === 'available')
                                    <span class="badge bg-success rounded-pill px-3 py-1">Available</span>
                                @elseif($ds === 'claimed')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">Claimed</span>
                                @elseif($ds === 'completed')
                                    <span class="badge bg-primary rounded-pill px-3 py-1">Completed</span>
                                @else
                                    <span class="badge bg-secondary rounded-pill px-3 py-1">{{ ucfirst($ds) }}</span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <a href="{{ route('discover.show', $item) }}" class="btn btn-sm btn-outline-secondary rounded-pill px-2" title="Preview">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    @if($canRemove)
                                        <form method="POST" action="{{ route('admin.listings.destroy', $item) }}"
                                              onsubmit="return confirm('Remove listing \'{{ addslashes($item->title) }}\' from SurplusBite?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm {{ $isExpired ? 'btn-danger' : 'btn-outline-danger' }} rounded-pill px-3">
                                                <i class="bi bi-trash3 me-1"></i>Remove
                                            </button>
                                        </form>
                                    @else
                                        <span class="badge bg-light text-muted border align-self-center">Active Claim</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <i class="bi bi-check-circle fs-1 text-success d-block mb-2"></i>
                                <div class="fw-semibold">No {{ $status === 'all' ? '' : $status }} listings found.</div>
                                <small>Expired food automatically appears here after its deadline so you can remove it.</small>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if($listings->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $listings->links() }}
        </div>
    @endif
</div>
@endsection
