@extends('layouts.app')

@section('title', 'Explore Surplus Food – SurplusBite')

@push('styles')
<style>
    .discovery-card {
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .discovery-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.12) !important;
    }
    .custom-pin-wrap {
        background: transparent;
        border: none;
    }
    .sb-pin {
        width: 30px;
        height: 30px;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.28);
    }
    .sb-pin i {
        transform: rotate(45deg);
        color: #fff;
        font-size: 0.8rem;
    }
    .sb-pin-fresh { background: #059669; }
    .sb-pin-soon { background: #d97706; }
    .sb-pin-critical { background: #dc2626; }
    .sb-pin-expired { background: #64748b; }
    .expired-card {
        opacity: 0.78;
        border: 1.5px dashed #cbd5e1 !important;
    }
    .expired-card img {
        filter: grayscale(65%);
    }
    .leaflet-popup-content {
        margin: 10px 12px;
        min-width: 220px;
    }
</style>
@endpush

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="sb-glass-header p-3 p-md-4 d-flex flex-wrap justify-content-between align-items-center mb-4 gap-3">
        <div>
            <h2 class="fw-bold mb-1">
                <i class="bi bi-compass text-success me-2"></i>Discover Surplus Food
            </h2>
            <p class="text-muted mb-0">
                Search available, verified, non-expired food donations by category, dietary tags, or proximity.
            </p>
        </div>

        <!-- View Mode Switcher -->
        <div class="d-flex gap-2 align-items-center">
            <div class="btn-group rounded-pill shadow-sm bg-white p-1 border" role="group">
                <a href="{{ route('discover.index', request()->query()) }}"
                   class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i>Grid View
                </a>
                <a href="{{ route('discover.map', request()->query()) }}"
                   class="btn btn-sm btn-light rounded-pill px-3 fw-semibold text-secondary">
                    <i class="bi bi-map-fill me-1"></i>Full Map
                </a>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left Sidebar Filters (Feature 5) -->
        <div class="col-lg-3">
            <div class="card border-0 rounded-4 shadow-sm p-3 sticky-lg-top" style="top: 84px; z-index: 10;">
                <div class="d-flex justify-content-between align-items-center mb-3 pb-2 border-bottom">
                    <h6 class="fw-bold mb-0"><i class="bi bi-sliders me-1 text-success"></i>Search & Filters</h6>
                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill">{{ $listings->total() }} found</span>
                </div>

                @include('discover.partials.filters', [
                    'formAction' => route('discover.index'),
                    'resetUrl' => route('discover.index'),
                ])
            </div>
        </div>

        <!-- Right Main Content: Inline Map + Results Grid -->
        <div class="col-lg-9">
            <!-- Collapsible Inline Map Preview (Feature 6) -->
            <div class="card border-0 rounded-4 shadow-sm overflow-hidden mb-4">
                <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center border-bottom">
                    <div class="d-flex align-items-center gap-2 small fw-semibold text-dark">
                        <i class="bi bi-pin-map-fill text-success"></i>
                        <span>Interactive Food Map ({{ $markers->count() }} pins)</span>
                        <span class="d-none d-md-inline text-muted fw-normal">&bull;</span>
                        <span class="d-none d-md-inline-flex gap-2 small fw-normal">
                            <span><span class="badge rounded-pill" style="background:#059669;">&nbsp;</span> &gt;6h</span>
                            <span><span class="badge rounded-pill" style="background:#d97706;">&nbsp;</span> &le;6h</span>
                            <span><span class="badge rounded-pill" style="background:#dc2626;">&nbsp;</span> &le;2h</span>
                            <span><span class="badge rounded-pill" style="background:#64748b;">&nbsp;</span> Expired</span>
                        </span>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <a href="{{ route('discover.map', request()->query()) }}" class="btn btn-sm btn-outline-success rounded-pill px-3 py-1">
                            Expand Map <i class="bi bi-arrows-fullscreen ms-1"></i>
                        </a>
                        <button class="btn btn-sm btn-light rounded-pill px-2 py-1 border" type="button"
                                data-bs-toggle="collapse" data-bs-target="#inlineMapCollapse" aria-expanded="true">
                            <i class="bi bi-chevron-up" id="mapToggleIcon"></i>
                        </button>
                    </div>
                </div>
                <div class="collapse show" id="inlineMapCollapse">
                    <div id="discoverInlineMap" style="height: 290px; width: 100%;"></div>
                </div>
            </div>

            <!-- Active Filter Summary Bar -->
            @php
                $hasActiveFilters = !empty($filters['q'])
                    || !empty($filters['category_id'])
                    || !empty($filters['city'])
                    || !empty($filters['storage_condition'])
                    || !empty($filters['min_servings'])
                    || !empty($filters['expiring_within'])
                    || !empty($filters['dietary_tags'])
                    || isset($filters['lat'], $filters['lng']);
            @endphp

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <div class="small text-muted">
                    Showing <strong class="text-dark">{{ $listings->firstItem() ?? 0 }}&ndash;{{ $listings->lastItem() ?? 0 }}</strong>
                    of <strong class="text-dark">{{ $listings->total() }}</strong> available donation(s)
                    @if($hasActiveFilters)
                        <span class="badge bg-light text-secondary border ms-1">Filtered</span>
                    @endif
                </div>

                @if($hasActiveFilters)
                    <div class="d-flex flex-wrap gap-1 align-items-center">
                        @if(!empty($filters['q']))
                            <span class="badge bg-white text-dark border rounded-pill px-2 py-1">
                                <i class="bi bi-search me-1 text-muted"></i>"{{ $filters['q'] }}"
                            </span>
                        @endif
                        @if(!empty($filters['category_id']))
                            @php $activeCat = $categories->firstWhere('id', $filters['category_id']); @endphp
                            @if($activeCat)
                                <span class="badge bg-white text-dark border rounded-pill px-2 py-1">
                                    <i class="bi {{ $activeCat->icon ?? 'bi-tag' }} me-1 text-success"></i>{{ $activeCat->name }}
                                </span>
                            @endif
                        @endif
                        @if(!empty($filters['city']))
                            <span class="badge bg-white text-dark border rounded-pill px-2 py-1">
                                <i class="bi bi-geo-alt me-1 text-danger"></i>{{ $filters['city'] }}
                            </span>
                        @endif
                        @if(isset($filters['lat'], $filters['lng']))
                            <span class="badge bg-success bg-opacity-10 text-success border border-success-subtle rounded-pill px-2 py-1">
                                <i class="bi bi-crosshair me-1"></i>Within {{ (int) $filters['radius'] }} km
                            </span>
                        @endif
                        @if(!empty($filters['dietary_tags']))
                            @foreach($filters['dietary_tags'] as $tid)
                                @php $t = $dietaryTags->firstWhere('id', $tid); @endphp
                                @if($t)
                                    <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1">{{ $t->name }}</span>
                                @endif
                            @endforeach
                        @endif
                        <a href="{{ route('discover.index') }}" class="small text-danger text-decoration-none ms-1">Clear</a>
                    </div>
                @endif
            </div>

            <!-- Listings Grid -->
            <div class="row g-4">
                @forelse($listings as $item)
                    @php
                        $coverImage = $item->primaryImage ?? $item->images->first();
                        $isExpired = $item->isExpired();
                        $hoursLeft = (!$isExpired && $item->expiry_date) ? max(0, now()->diffInMinutes($item->expiry_date, false) / 60) : 99;
                        $urgencyClass = $isExpired ? 'bg-secondary' : ($hoursLeft <= 2 ? 'bg-danger' : ($hoursLeft <= 6 ? 'bg-warning text-dark' : 'bg-success'));
                    @endphp
                    <div class="col-md-6 col-xl-4">
                        <div class="card h-100 border-0 rounded-4 shadow-sm overflow-hidden discovery-card d-flex flex-column {{ $isExpired ? 'expired-card' : '' }}">
                            <!-- Photo -->
                            <a href="{{ route('discover.show', $item) }}" class="position-relative bg-light d-block text-decoration-none" style="height: 180px; overflow: hidden;">
                                @if($coverImage)
                                    <img src="{{ asset('storage/' . $coverImage->image_path) }}"
                                         alt="{{ $item->title }}" class="w-100 h-100 object-fit-cover">
                                @else
                                    <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-muted bg-secondary bg-opacity-10">
                                        <i class="bi {{ $item->category?->icon ?? 'bi-basket2' }} fs-1 mb-1 {{ $isExpired ? 'text-secondary' : 'text-success' }} opacity-75"></i>
                                        <span class="small">{{ $item->category?->name ?? 'Surplus Food' }}</span>
                                    </div>
                                @endif

                                <!-- Expiry / Availability Badge -->
                                <div class="position-absolute top-0 end-0 m-2">
                                    @if($isExpired)
                                        <span class="badge bg-danger rounded-pill px-2 py-1 shadow-sm small">
                                            <i class="bi bi-x-circle-fill me-1"></i>Expired / Unavailable
                                        </span>
                                    @else
                                        <span class="badge {{ $urgencyClass }} rounded-pill px-2 py-1 shadow-sm small">
                                            <i class="bi bi-alarm me-1"></i>{{ $item->expiry_date?->diffForHumans(null, true) }} left
                                        </span>
                                    @endif
                                </div>

                                <!-- Distance Badge (if proximity search active) -->
                                @if(isset($item->distance))
                                    <div class="position-absolute top-0 start-0 m-2">
                                        <span class="badge bg-dark bg-opacity-75 rounded-pill px-2 py-1 shadow-sm small">
                                            <i class="bi bi-geo-alt-fill text-warning me-1"></i>{{ number_format((float) $item->distance, 1) }} km
                                        </span>
                                    </div>
                                @endif

                                <!-- Category Pill -->
                                <div class="position-absolute bottom-0 start-0 m-2">
                                    <span class="badge bg-dark bg-opacity-75 rounded-pill px-2 py-1 small">
                                        <i class="bi {{ $item->category?->icon ?? 'bi-tag' }} me-1"></i>{{ $item->category?->name }}
                                    </span>
                                </div>
                            </a>

                            <!-- Body -->
                            <div class="card-body p-3 d-flex flex-column">
                                <div class="small text-muted mb-1">
                                    <i class="bi bi-shop me-1 text-success"></i>{{ $item->donor?->name ?? 'Verified Donor' }}
                                </div>

                                <h6 class="fw-bold mb-2">
                                    <a href="{{ route('discover.show', $item) }}" class="text-dark text-decoration-none stretched-link">
                                        {{ Str::limit($item->title, 58) }}
                                    </a>
                                </h6>

                                <!-- Dietary Pills -->
                                @if($item->dietaryTags->isNotEmpty())
                                    <div class="d-flex flex-wrap gap-1 mb-2">
                                        @foreach($item->dietaryTags->take(3) as $tag)
                                            <span class="badge bg-success bg-opacity-10 text-success rounded-pill" style="font-size: 0.68rem;">
                                                {{ $tag->name }}
                                            </span>
                                        @endforeach
                                        @if($item->dietaryTags->count() > 3)
                                            <span class="badge bg-light text-muted border rounded-pill" style="font-size: 0.68rem;">
                                                +{{ $item->dietaryTags->count() - 3 }}
                                            </span>
                                        @endif
                                    </div>
                                @endif

                                <!-- Meta Pills -->
                                <div class="d-flex flex-wrap gap-1 mb-3 small">
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-box-seam text-success me-1"></i>{{ rtrim(rtrim(number_format((float) $item->quantity, 2), '0'), '.') }} {{ $item->unit }}
                                    </span>
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-people text-primary me-1"></i>~{{ $item->estimated_servings }} servings
                                    </span>
                                </div>

                                <div class="small text-muted border-top pt-2 mt-auto">
                                    <div class="text-truncate mb-1">
                                        <i class="bi bi-geo-alt text-danger me-1"></i>{{ $item->pickup_address }}, {{ $item->city }}
                                    </div>
                                    <div>
                                        <i class="bi bi-thermometer-half text-info me-1"></i>{{ ucfirst(str_replace('_', ' ', $item->storage_condition)) }}
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="card border-0 rounded-4 shadow-sm p-5 text-center">
                            <div class="rounded-circle bg-light text-muted d-inline-flex p-3 mx-auto mb-3">
                                <i class="bi bi-search fs-1"></i>
                            </div>
                            <h4 class="fw-bold">No matching surplus food found</h4>
                            <p class="text-muted mb-4">
                                Try expanding your search radius, clearing dietary filters, or exploring a different category.
                            </p>
                            <div>
                                <a href="{{ route('discover.index') }}" class="btn btn-success rounded-pill px-4">
                                    <i class="bi bi-arrow-counterclockwise me-1"></i>Reset Filters
                                </a>
                            </div>
                        </div>
                    </div>
                @endforelse
            </div>

            <!-- Pagination -->
            @if($listings->hasPages())
                <div class="mt-4 d-flex justify-content-center">
                    {{ $listings->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const markersData = @json($markers->values());
    const mapCenter = @json($mapCenter);
    const activeLat = @json($filters['lat']);
    const activeLng = @json($filters['lng']);
    const activeRadiusKm = @json((float) ($filters['radius'] ?? 25));

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function buildPinIcon(marker) {
        const cls = marker.is_expired || marker.urgency === 'expired'
            ? 'sb-pin-expired'
            : (marker.urgency === 'critical'
                ? 'sb-pin-critical'
                : (marker.urgency === 'soon' ? 'sb-pin-soon' : 'sb-pin-fresh'));
        const iconCls = escapeHtml(marker.category_icon || 'bi-basket2');

        return L.divIcon({
            className: 'custom-pin-wrap',
            html: `<div class="sb-pin ${cls}"><i class="bi ${iconCls}"></i></div>`,
            iconSize: [30, 30],
            iconAnchor: [15, 30],
            popupAnchor: [0, -28]
        });
    }

    function buildPopupHtml(m) {
        const img = m.image_url
            ? `<img src="${escapeHtml(m.image_url)}" alt="${escapeHtml(m.title)}" class="w-100 rounded-2 mb-2 object-fit-cover" style="height:100px;${m.is_expired ? 'filter:grayscale(80%);' : ''}">`
            : '';
        const distBadge = m.distance_km !== null
            ? `<span class="badge bg-dark ms-1">${m.distance_km} km away</span>`
            : '';
        const tags = (m.dietary_tags || []).slice(0, 3)
            .map(t => `<span class="badge bg-success bg-opacity-10 text-success me-1">${escapeHtml(t)}</span>`)
            .join('');
        const expiryLine = m.is_expired
            ? `<div class="small fw-bold text-danger mb-2"><i class="bi bi-x-circle-fill me-1"></i>EXPIRED / UNAVAILABLE (${escapeHtml(m.expiry_human)})</div>`
            : `<div class="small text-danger mb-2"><i class="bi bi-alarm me-1"></i>Expires ${escapeHtml(m.expiry_human)}</div>`;
        const btnClass = m.is_expired ? 'btn-secondary' : 'btn-success';
        const btnLabel = m.is_expired ? 'Unavailable — View Info' : 'View Details &rarr;';

        return `
            <div>
                ${img}
                <div class="mb-1">
                    <span class="badge bg-light text-dark border">${escapeHtml(m.category)}</span>
                    ${m.is_expired ? '<span class="badge bg-danger ms-1">Expired</span>' : ''}
                    ${distBadge}
                </div>
                <div class="fw-bold text-dark mb-1">${escapeHtml(m.title)}</div>
                <div class="small text-muted mb-1"><i class="bi bi-shop me-1"></i>${escapeHtml(m.donor_name)}</div>
                <div class="small mb-1">
                    <strong>${m.quantity} ${escapeHtml(m.unit)}</strong> &bull; ~${m.estimated_servings} servings
                </div>
                ${expiryLine}
                ${tags ? `<div class="mb-2">${tags}</div>` : ''}
                <a href="${escapeHtml(m.url)}" class="btn btn-sm ${btnClass} w-100 rounded-pill text-white">
                    ${btnLabel}
                </a>
            </div>
        `;
    }

    // Initialize inline Leaflet map
    const mapEl = document.getElementById('discoverInlineMap');
    const map = L.map(mapEl).setView([mapCenter.lat, mapCenter.lng], mapCenter.zoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    const bounds = [];

    // Draw user search center & radius circle if GPS active
    if (activeLat !== null && activeLng !== null) {
        L.circle([activeLat, activeLng], {
            radius: activeRadiusKm * 1000,
            color: '#059669',
            fillColor: '#10b981',
            fillOpacity: 0.1,
            weight: 2,
            dashArray: '6, 6'
        }).addTo(map);

        L.circleMarker([activeLat, activeLng], {
            radius: 7,
            color: '#fff',
            weight: 2,
            fillColor: '#2563eb',
            fillOpacity: 1
        }).addTo(map).bindPopup('<strong>Your Search Location</strong>');

        bounds.push([activeLat, activeLng]);
    }

    markersData.forEach(m => {
        L.marker([m.lat, m.lng], { icon: buildPinIcon(m) })
            .addTo(map)
            .bindPopup(buildPopupHtml(m));
        bounds.push([m.lat, m.lng]);
    });

    if (bounds.length > 1) {
        map.fitBounds(bounds, { padding: [35, 35], maxZoom: 14 });
    }

    // Collapse icon toggle & invalidateSize
    const collapseEl = document.getElementById('inlineMapCollapse');
    const toggleIcon = document.getElementById('mapToggleIcon');
    collapseEl.addEventListener('shown.bs.collapse', () => {
        toggleIcon.className = 'bi bi-chevron-up';
        map.invalidateSize();
    });
    collapseEl.addEventListener('hidden.bs.collapse', () => {
        toggleIcon.className = 'bi bi-chevron-down';
    });

    // GPS Geolocation Button
    const locateBtn = document.getElementById('useMyLocationBtn');
    const clearLocBtn = document.getElementById('clearLocationBtn');
    const form = document.getElementById('discoverFilterForm');

    if (locateBtn) {
        locateBtn.addEventListener('click', () => {
            if (!navigator.geolocation) {
                alert('Geolocation is not supported by your browser.');
                return;
            }
            locateBtn.disabled = true;
            locateBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Locating...';

            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    document.getElementById('filterLat').value = pos.coords.latitude.toFixed(7);
                    document.getElementById('filterLng').value = pos.coords.longitude.toFixed(7);
                    document.getElementById('filterSort').value = 'nearest';
                    form.submit();
                },
                (err) => {
                    locateBtn.disabled = false;
                    locateBtn.innerHTML = '<i class="bi bi-geo-alt-fill me-1"></i>Use My Location';
                    alert('Could not access your location: ' + err.message);
                }
            );
        });
    }

    if (clearLocBtn) {
        clearLocBtn.addEventListener('click', () => {
            document.getElementById('filterLat').value = '';
            document.getElementById('filterLng').value = '';
            if (document.getElementById('filterSort').value === 'nearest') {
                document.getElementById('filterSort').value = 'expiring_soon';
            }
            form.submit();
        });
    }

    // Update dietary pill styling immediately on toggle
    document.querySelectorAll('.btn-check[name="dietary_tags[]"]').forEach(cb => {
        cb.addEventListener('change', function () {
            const label = document.querySelector(`label[for="${this.id}"]`);
            if (!label) return;
            label.classList.toggle('btn-success', this.checked);
            label.classList.toggle('btn-outline-secondary', !this.checked);
        });
    });
});
</script>
@endpush
