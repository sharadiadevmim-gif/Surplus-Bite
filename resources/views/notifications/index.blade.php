@extends('layouts.app')

@section('title', 'Notifications – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-bell-fill text-success me-2"></i>Notifications
            </h2>
            <p class="text-muted mb-0">Real-time updates on account verifications, claims, deliveries, expirations, and safety reports.</p>
        </div>

        @if($counts['unread'] > 0)
            <form method="POST" action="{{ route('notifications.read-all') }}">
                @csrf
                <button type="submit" class="btn btn-outline-success rounded-pill px-3">
                    <i class="bi bi-check2-all me-1"></i>Mark All Read ({{ $counts['unread'] }})
                </button>
            </form>
        @endif
    </div>

    <!-- Filter Pills -->
    <div class="card border-0 rounded-4 shadow-sm mb-4">
        <div class="card-body p-3">
            <ul class="nav nav-pills gap-1">
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $filter === 'all' ? 'active bg-dark text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('notifications.index', ['filter' => 'all']) }}">
                        All ({{ $counts['all'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $filter === 'unread' ? 'active bg-success text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('notifications.index', ['filter' => 'unread']) }}">
                        Unread ({{ $counts['unread'] }})
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link rounded-pill px-3 {{ $filter === 'read' ? 'active bg-secondary text-white fw-bold' : 'text-secondary' }}"
                       href="{{ route('notifications.index', ['filter' => 'read']) }}">
                        Read ({{ $counts['read'] }})
                    </a>
                </li>
            </ul>
        </div>
    </div>

    <!-- Notification List -->
    <div class="card border-0 rounded-4 shadow-sm overflow-hidden">
        <div class="list-group list-group-flush">
            @forelse($notifications as $notif)
                @php
                    $data = $notif->data ?? [];
                    $isUnread = $notif->read_at === null;
                    $color = $data['color'] ?? 'success';
                    $icon = $data['icon'] ?? 'bi-bell-fill';
                @endphp
                <div class="list-group-item p-3 p-md-4 {{ $isUnread ? 'bg-success bg-opacity-10' : 'bg-white' }}">
                    <div class="d-flex flex-wrap gap-3 align-items-start justify-content-between">
                        <div class="d-flex gap-3 flex-grow-1">
                            <div class="rounded-circle bg-{{ $color }} bg-opacity-10 text-{{ $color }} d-flex align-items-center justify-content-center flex-shrink-0"
                                 style="width: 44px; height: 44px; font-size: 1.15rem;">
                                <i class="bi {{ $icon }}"></i>
                            </div>
                            <div class="min-w-0">
                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                    <span class="fw-bold text-dark">{{ $data['title'] ?? 'Notification' }}</span>
                                    @if($isUnread)
                                        <span class="badge bg-success rounded-pill" style="font-size: 0.65rem;">NEW</span>
                                    @endif
                                    <span class="badge bg-light text-muted border text-uppercase" style="font-size: 0.65rem;">
                                        {{ $data['category'] ?? 'system' }}
                                    </span>
                                </div>
                                <p class="text-secondary small mb-1">{{ $data['message'] ?? '' }}</p>
                                <small class="text-muted">
                                    <i class="bi bi-clock me-1"></i>{{ $notif->created_at?->diffForHumans() }}
                                    ({{ $notif->created_at?->format('M d, Y h:i A') }})
                                </small>
                            </div>
                        </div>

                        <div class="d-flex gap-2 align-items-center flex-shrink-0">
                            @if(!empty($data['action_url']))
                                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                    @csrf
                                    <input type="hidden" name="redirect" value="1">
                                    <button type="submit" class="btn btn-sm btn-outline-primary rounded-pill px-3">
                                        Open <i class="bi bi-arrow-right ms-1"></i>
                                    </button>
                                </form>
                            @endif

                            @if($isUnread)
                                <form method="POST" action="{{ route('notifications.read', $notif->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-light border rounded-pill px-2" title="Mark Read">
                                        <i class="bi bi-check2"></i>
                                    </button>
                                </form>
                            @endif

                            <form method="POST" action="{{ route('notifications.destroy', $notif->id) }}"
                                  onsubmit="return confirm('Delete this notification?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger rounded-pill px-2" title="Delete">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-bell-slash fs-1 d-block mb-2 opacity-50"></i>
                    <h5 class="fw-bold">You're all caught up!</h5>
                    <p class="mb-0 small">No notifications found in this filter.</p>
                </div>
            @endforelse
        </div>
    </div>

    @if($notifications->hasPages())
        <div class="mt-4 d-flex justify-content-center">
            {{ $notifications->links() }}
        </div>
    @endif
</div>
@endsection
