@extends('layouts.app')

@section('title', 'Interactive Food Map – SurplusBite')

@push('styles')
<style>
    .map-layout-wrapper {
        display: flex;
        flex-direction: column;
        gap: 1rem;
    }
    @media (min-width: 992px) {
        .map-layout-wrapper {
            flex-direction: row;
            height: calc(100vh - 165px);
            min-height: 600px;
        }
        .map-sidebar-panel {
            width: 410px;
            flex-shrink: 0;
            height: 100%;
            overflow-y: auto;
        }
        .map-canvas-panel {
            flex: 1;
            height: 100%;
            position: relative;
        }
    }
    .map-canvas-box {
        height: 450px;
        width: 100%;
    }
    @media (min-width: 992px) {
        .map-canvas-box {
            height: 100%;
        }
    }
    .map-result-card {
        cursor: pointer;
        border: 1.5px solid transparent !important;
        transition: border-color 0.15s ease, background-color 0.15s ease, transform 0.15s ease;
    }
    .map-result-card:hover,
    .map-result-card.active-card {
        border-color: #059669 !important;
        background-color: #f0fdf4;
        transform: translateX(2px);
    }
    .custom-pin-wrap {
        background: transparent;
        border: none;
    }
    .sb-pin {
        width: 32px;
        height: 32px;
        border-radius: 50% 50% 50% 0;
        transform: rotate(-45deg);
        display: flex;
        align-items: center;
        justify-content: center;
        border: 2px solid #fff;
        box-shadow: 0 3px 10px rgba(0, 0, 0, 0.3);
        transition: transform 0.15s ease;
    }
    .sb-pin.highlighted {
        transform: rotate(-45deg) scale(1.25);
        border-color: #fde047;
        box-shadow: 0 6px 16px rgba(0, 0, 0, 0.38);
    }
    .sb-pin i {
        transform: rotate(45deg);
        color: #fff;
        font-size: 0.85rem;
    }
    .sb-pin-fresh { background: #059669; }
    .sb-pin-soon { background: #d97706; }
    .sb-pin-critical { background: #dc2626; }
    .sb-pin-expired { background: #64748b; }
    .leaflet-popup-content {
        margin: 10px 12px;
        min-width: 230px;
    }
    .map-floating-bar {
        position: absolute;
        top: 12px;
        left: 50%;
        transform: translateX(-50%);
        z-index: 800;
        display: flex;
        gap: 0.5rem;
        flex-wrap: wrap;
        justify-content: center;
    }
</style>
@endpush

@section('content')
<div class="container-fluid px-3 px-lg-4 pt-3">
    <!-- Top Compact Header -->
    <div class="sb-glass-header px-3 py-2 d-flex flex-wrap justify-content-between align-items-center mb-3 gap-2">
        <div>
            <h4 class="fw-bold mb-0">
                <i class="bi bi-geo-alt-fill text-success me-1"></i>Map-Based Food Discovery
            </h4>
            <small class="text-muted">Click any pin or card to inspect pickup location, distance, and expiry time.</small>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <!-- Legend -->
            <div class="d-none d-md-flex align-items-center gap-2 small bg-white border rounded-pill px-3 py-1">
                <span><span class="badge rounded-pill" style="background:#059669;">&nbsp;</span> Fresh (&gt;6h)</span>
                <span><span class="badge rounded-pill" style="background:#d97706;">&nbsp;</span> Soon (&le;6h)</span>
                <span><span class="badge rounded-pill" style="background:#dc2626;">&nbsp;</span> Urgent (&le;2h)</span>
                <span><span class="badge rounded-pill" style="background:#64748b;">&nbsp;</span> Expired</span>
            </div>

            <div class="btn-group rounded-pill shadow-sm bg-white p-1 border" role="group">
                <a href="{{ route('discover.index', request()->query()) }}"
                   class="btn btn-sm btn-light rounded-pill px-3 fw-semibold text-secondary">
                    <i class="bi bi-grid-3x3-gap-fill me-1"></i>Grid View
                </a>
                <a href="{{ route('discover.map', request()->query()) }}"
                   class="btn btn-sm btn-success rounded-pill px-3 fw-semibold">
                    <i class="bi bi-map-fill me-1"></i>Full Map
                </a>
            </div>
        </div>
    </div>

    <!-- Split Layout -->
    <div class="map-layout-wrapper">
        <!-- Left Sidebar: Live Filters + Synced Cards -->
        <div class="map-sidebar-panel card border-0 rounded-4 shadow-sm p-3">
            <!-- Quick Search & Category Filters -->
            <form id="mapFilterForm" class="mb-3 pb-3 border-bottom">
                <input type="hidden" id="mapLat" value="{{ $filters['lat'] ?? '' }}">
                <input type="hidden" id="mapLng" value="{{ $filters['lng'] ?? '' }}">

                <div class="input-group input-group-sm mb-2">
                    <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" class="form-control border-start-0" id="mapQ"
                           value="{{ $filters['q'] ?? '' }}" placeholder="Search food, donor, street...">
                    <button type="submit" class="btn btn-success">Go</button>
                </div>

                <div class="row g-2 mb-2">
                    <div class="col-6">
                        <select class="form-select form-select-sm" id="mapCategory">
                            <option value="">All Categories</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ ($filters['category_id'] ?? null) === $cat->id ? 'selected' : '' }}>
                                    {{ $cat->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-6">
                        <select class="form-select form-select-sm" id="mapRadius">
                            @foreach([2, 5, 10, 25, 50, 100] as $km)
                                <option value="{{ $km }}" {{ (float)($filters['radius'] ?? 25) === (float)$km ? 'selected' : '' }}>
                                    Radius: {{ $km }} km
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- Dietary Mini Chips -->
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @foreach($dietaryTags as $tag)
                        @php $isOn = in_array($tag->id, $filters['dietary_tags'] ?? [], true); @endphp
                        <input type="checkbox" class="btn-check map-diet-cb" value="{{ $tag->id }}"
                               id="mapTag_{{ $tag->id }}" {{ $isOn ? 'checked' : '' }}>
                        <label class="btn btn-sm rounded-pill py-0 px-2 {{ $isOn ? 'btn-success' : 'btn-outline-secondary' }}"
                               style="font-size: 0.72rem;" for="mapTag_{{ $tag->id }}">
                            {{ $tag->name }}
                        </label>
                    @endforeach
                </div>

                <div class="d-flex gap-2">
                    <button type="button" class="btn btn-sm btn-outline-success rounded-pill flex-grow-1" id="mapLocateBtn">
                        <i class="bi bi-crosshair me-1"></i>Use My Location
                    </button>
                    <button type="button" class="btn btn-sm btn-light border rounded-pill text-muted px-3" id="mapResetBtn">
                        Reset
                    </button>
                </div>
            </form>

            <!-- Results Count -->
            <div class="d-flex justify-content-between align-items-center mb-2 small">
                <span class="fw-bold text-dark"><span id="markerCountBadge">{{ $markers->count() }}</span> donations on map</span>
                <span class="text-muted" id="mapLoadingIndicator" style="display:none;">
                    <span class="spinner-border spinner-border-sm text-success me-1"></span>Updating...
                </span>
            </div>

            <!-- Dynamic Results List -->
            <div id="mapCardsList" class="d-flex flex-column gap-2"></div>
        </div>

        <!-- Right Panel: Full Height Leaflet Map -->
        <div class="map-canvas-panel card border-0 rounded-4 shadow-sm overflow-hidden">
            <div class="map-floating-bar">
                <button type="button" class="btn btn-sm btn-white bg-white border shadow rounded-pill px-3 fw-semibold" id="searchThisAreaBtn">
                    <i class="bi bi-arrow-clockwise text-success me-1"></i>Search This Area
                </button>
                <button type="button" class="btn btn-sm btn-white bg-white border shadow rounded-pill px-3 fw-semibold" id="fitAllPinsBtn">
                    <i class="bi bi-fullscreen text-primary me-1"></i>Fit Pins
                </button>
            </div>

            <div id="fullDiscoveryMap" class="map-canvas-box"></div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const markersEndpoint = @json(route('discover.markers'));
    let currentMarkers = @json($markers->values());
    const initialCenter = @json($mapCenter);
    let searchLat = document.getElementById('mapLat').value ? parseFloat(document.getElementById('mapLat').value) : null;
    let searchLng = document.getElementById('mapLng').value ? parseFloat(document.getElementById('mapLng').value) : null;

    // Initialize Map
    const map = L.map('fullDiscoveryMap').setView([initialCenter.lat, initialCenter.lng], initialCenter.zoom);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    const markerLayer = L.layerGroup().addTo(map);
    const radiusLayer = L.layerGroup().addTo(map);
    const markerById = new Map();
    let activeId = null;

    function escapeHtml(str) {
        if (str === null || str === undefined) return '';
        return String(str)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function createIcon(marker, highlighted = false) {
        const cls = marker.is_expired || marker.urgency === 'expired'
            ? 'sb-pin-expired'
            : (marker.urgency === 'critical'
                ? 'sb-pin-critical'
                : (marker.urgency === 'soon' ? 'sb-pin-soon' : 'sb-pin-fresh'));
        const hi = highlighted ? 'highlighted' : '';
        const iconCls = escapeHtml(marker.category_icon || 'bi-basket2');

        return L.divIcon({
            className: 'custom-pin-wrap',
            html: `<div class="sb-pin ${cls} ${hi}"><i class="bi ${iconCls}"></i></div>`,
            iconSize: [32, 32],
            iconAnchor: [16, 32],
            popupAnchor: [0, -30]
        });
    }

    function buildPopup(m) {
        const img = m.image_url
            ? `<img src="${escapeHtml(m.image_url)}" alt="${escapeHtml(m.title)}" class="w-100 rounded-2 mb-2 object-fit-cover" style="height:105px;${m.is_expired ? 'filter:grayscale(80%);' : ''}">`
            : '';
        const distBadge = m.distance_km !== null
            ? `<span class="badge bg-dark ms-1">${m.distance_km} km</span>`
            : '';
        const tags = (m.dietary_tags || []).slice(0, 3)
            .map(t => `<span class="badge bg-success bg-opacity-10 text-success me-1">${escapeHtml(t)}</span>`)
            .join('');
        const expiryLine = m.is_expired
            ? `<div class="small fw-bold text-danger mb-2"><i class="bi bi-x-circle-fill me-1"></i>EXPIRED / UNAVAILABLE</div>`
            : `<div class="small text-danger mb-2"><i class="bi bi-alarm me-1"></i>Expires ${escapeHtml(m.expiry_human)}</div>`;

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
                <div class="small text-muted mb-1"><i class="bi bi-geo-alt me-1 text-danger"></i>${escapeHtml(m.pickup_address)}, ${escapeHtml(m.city)}</div>
                <div class="small mb-1">
                    <strong>${m.quantity} ${escapeHtml(m.unit)}</strong> &bull; ~${m.estimated_servings} servings
                </div>
                ${expiryLine}
                ${tags ? `<div class="mb-2">${tags}</div>` : ''}
                <a href="${escapeHtml(m.url)}" class="btn btn-sm ${m.is_expired ? 'btn-secondary' : 'btn-success'} w-100 rounded-pill text-white">
                    ${m.is_expired ? 'Unavailable — Info' : 'View Details &rarr;'}
                </a>
            </div>
        `;
    }

    function setActiveItem(id, panMap = false) {
        if (activeId && markerById.has(activeId)) {
            const prev = markerById.get(activeId);
            prev.leaflet.setIcon(createIcon(prev.data, false));
            const prevCard = document.querySelector(`.map-result-card[data-id="${activeId}"]`);
            if (prevCard) prevCard.classList.remove('active-card');
        }

        activeId = id;
        if (id && markerById.has(id)) {
            const cur = markerById.get(id);
            cur.leaflet.setIcon(createIcon(cur.data, true));
            const curCard = document.querySelector(`.map-result-card[data-id="${id}"]`);
            if (curCard) {
                curCard.classList.add('active-card');
                curCard.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
            if (panMap) {
                map.flyTo([cur.data.lat, cur.data.lng], Math.max(map.getZoom(), 14), { duration: 0.5 });
                cur.leaflet.openPopup();
            }
        }
    }

    function renderMarkersAndCards(markers, fitBounds = false) {
        currentMarkers = markers;
        markerLayer.clearLayers();
        radiusLayer.clearLayers();
        markerById.clear();
        activeId = null;

        document.getElementById('markerCountBadge').textContent = markers.length;

        const radiusKm = parseFloat(document.getElementById('mapRadius').value || 25);
        const bounds = [];

        if (searchLat !== null && searchLng !== null) {
            L.circle([searchLat, searchLng], {
                radius: radiusKm * 1000,
                color: '#059669',
                fillColor: '#10b981',
                fillOpacity: 0.08,
                weight: 2,
                dashArray: '6, 6'
            }).addTo(radiusLayer);

            L.circleMarker([searchLat, searchLng], {
                radius: 7,
                color: '#fff',
                weight: 2,
                fillColor: '#2563eb',
                fillOpacity: 1
            }).addTo(radiusLayer).bindPopup('<strong>Search Center</strong>');

            bounds.push([searchLat, searchLng]);
        }

        const listContainer = document.getElementById('mapCardsList');

        if (markers.length === 0) {
            listContainer.innerHTML = `
                <div class="text-center py-5 text-muted">
                    <i class="bi bi-geo-alt fs-1 d-block mb-2 opacity-50"></i>
                    <div class="fw-semibold mb-1">No donations in this area</div>
                    <small>Increase the search radius or clear your filters.</small>
                </div>
            `;
            return;
        }

        listContainer.innerHTML = '';

        markers.forEach(m => {
            const leafletMarker = L.marker([m.lat, m.lng], { icon: createIcon(m) })
                .addTo(markerLayer)
                .bindPopup(buildPopup(m));

            leafletMarker.on('click', () => setActiveItem(m.id, false));
            markerById.set(m.id, { leaflet: leafletMarker, data: m });
            bounds.push([m.lat, m.lng]);

            const badgeClass = m.is_expired
                ? 'bg-danger'
                : (m.urgency === 'critical'
                    ? 'bg-danger'
                    : (m.urgency === 'soon' ? 'bg-warning text-dark' : 'bg-success'));
            const badgeText = m.is_expired ? 'Expired' : m.expiry_human;

            const thumbHtml = m.image_url
                ? `<img src="${escapeHtml(m.image_url)}" alt="${escapeHtml(m.title)}" class="rounded-3 object-fit-cover flex-shrink-0" style="width:76px;height:76px;${m.is_expired ? 'filter:grayscale(80%);opacity:.75;' : ''}">`
                : `<div class="rounded-3 bg-light border d-flex align-items-center justify-content-center flex-shrink-0 ${m.is_expired ? 'text-secondary' : 'text-success'}" style="width:76px;height:76px;"><i class="bi ${escapeHtml(m.category_icon || 'bi-basket2')} fs-3"></i></div>`;

            const distHtml = m.distance_km !== null
                ? `<span class="badge bg-dark rounded-pill ms-1">${m.distance_km} km</span>`
                : '';

            const card = document.createElement('div');
            card.className = `card rounded-3 shadow-sm p-2 map-result-card ${m.is_expired ? 'opacity-75 bg-light' : ''}`;
            card.dataset.id = m.id;
            card.innerHTML = `
                <div class="d-flex gap-2">
                    ${thumbHtml}
                    <div class="flex-grow-1 min-w-0">
                        <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                            <span class="badge bg-light text-dark border text-truncate" style="font-size:0.65rem;">${escapeHtml(m.category)}</span>
                            <span class="badge ${badgeClass} rounded-pill" style="font-size:0.65rem;">${escapeHtml(badgeText)}</span>
                        </div>
                        <div class="fw-bold small text-dark text-truncate mb-1">${escapeHtml(m.title)}</div>
                        <div class="text-muted text-truncate" style="font-size:0.75rem;">
                            <i class="bi bi-geo-alt text-danger me-1"></i>${escapeHtml(m.pickup_address)}, ${escapeHtml(m.city)}
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <span class="small fw-semibold text-success" style="font-size:0.75rem;">
                                ${m.quantity} ${escapeHtml(m.unit)} &bull; ~${m.estimated_servings} srv${distHtml}
                            </span>
                            <a href="${escapeHtml(m.url)}" class="small text-decoration-none fw-semibold" onclick="event.stopPropagation();">
                                Details &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            `;

            card.addEventListener('click', () => setActiveItem(m.id, true));
            card.addEventListener('mouseenter', () => {
                if (markerById.has(m.id)) {
                    markerById.get(m.id).leaflet.setIcon(createIcon(m, true));
                }
            });
            card.addEventListener('mouseleave', () => {
                if (activeId !== m.id && markerById.has(m.id)) {
                    markerById.get(m.id).leaflet.setIcon(createIcon(m, false));
                }
            });

            listContainer.appendChild(card);
        });

        if (fitBounds && bounds.length > 0) {
            if (bounds.length === 1) {
                map.setView(bounds[0], 14);
            } else {
                map.fitBounds(bounds, { padding: [45, 45], maxZoom: 14 });
            }
        }
    }

    async function fetchFilteredMarkers(fitBounds = true) {
        const params = new URLSearchParams();
        const q = document.getElementById('mapQ').value.trim();
        const cat = document.getElementById('mapCategory').value;
        const radius = document.getElementById('mapRadius').value;

        if (q) params.set('q', q);
        if (cat) params.set('category_id', cat);
        if (searchLat !== null && searchLng !== null) {
            params.set('lat', searchLat.toFixed(7));
            params.set('lng', searchLng.toFixed(7));
            params.set('radius', radius);
            params.set('sort', 'nearest');
        }

        document.querySelectorAll('.map-diet-cb:checked').forEach(cb => {
            params.append('dietary_tags[]', cb.value);
        });

        const indicator = document.getElementById('mapLoadingIndicator');
        indicator.style.display = 'inline';

        try {
            const res = await fetch(`${markersEndpoint}?${params.toString()}`, {
                headers: { 'Accept': 'application/json' }
            });
            if (!res.ok) throw new Error('Failed to load markers');
            const data = await res.json();
            renderMarkersAndCards(data.markers || [], fitBounds);
        } catch (err) {
            console.error(err);
        } finally {
            indicator.style.display = 'none';
        }
    }

    // Initial render
    renderMarkersAndCards(currentMarkers, currentMarkers.length > 0);

    // Filter listeners
    document.getElementById('mapFilterForm').addEventListener('submit', (e) => {
        e.preventDefault();
        fetchFilteredMarkers(true);
    });
    document.getElementById('mapCategory').addEventListener('change', () => fetchFilteredMarkers(true));
    document.getElementById('mapRadius').addEventListener('change', () => {
        if (searchLat !== null && searchLng !== null) {
            fetchFilteredMarkers(true);
        }
    });
    document.querySelectorAll('.map-diet-cb').forEach(cb => {
        cb.addEventListener('change', function () {
            const label = document.querySelector(`label[for="${this.id}"]`);
            if (label) {
                label.classList.toggle('btn-success', this.checked);
                label.classList.toggle('btn-outline-secondary', !this.checked);
            }
            fetchFilteredMarkers(true);
        });
    });

    // Search This Area (uses current map center as GPS point)
    document.getElementById('searchThisAreaBtn').addEventListener('click', () => {
        const c = map.getCenter();
        searchLat = c.lat;
        searchLng = c.lng;
        document.getElementById('mapLat').value = searchLat.toFixed(7);
        document.getElementById('mapLng').value = searchLng.toFixed(7);
        fetchFilteredMarkers(false);
    });

    // Fit all visible markers
    document.getElementById('fitAllPinsBtn').addEventListener('click', () => {
        const pts = currentMarkers.map(m => [m.lat, m.lng]);
        if (pts.length === 1) {
            map.setView(pts[0], 14);
        } else if (pts.length > 1) {
            map.fitBounds(pts, { padding: [45, 45], maxZoom: 14 });
        }
    });

    // Use My Location
    document.getElementById('mapLocateBtn').addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser.');
            return;
        }
        const btn = this;
        btn.disabled = true;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Locating...';

        navigator.geolocation.getCurrentPosition(
            (pos) => {
                searchLat = pos.coords.latitude;
                searchLng = pos.coords.longitude;
                document.getElementById('mapLat').value = searchLat.toFixed(7);
                document.getElementById('mapLng').value = searchLng.toFixed(7);
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Located!';
                setTimeout(() => {
                    btn.innerHTML = '<i class="bi bi-crosshair me-1"></i>Use My Location';
                }, 2000);
                fetchFilteredMarkers(true);
            },
            (err) => {
                btn.disabled = false;
                btn.innerHTML = '<i class="bi bi-crosshair me-1"></i>Use My Location';
                alert('Could not retrieve your location: ' + err.message);
            }
        );
    });

    // Reset button
    document.getElementById('mapResetBtn').addEventListener('click', () => {
        document.getElementById('mapQ').value = '';
        document.getElementById('mapCategory').value = '';
        document.getElementById('mapRadius').value = '25';
        searchLat = null;
        searchLng = null;
        document.getElementById('mapLat').value = '';
        document.getElementById('mapLng').value = '';
        document.querySelectorAll('.map-diet-cb').forEach(cb => {
            cb.checked = false;
            const label = document.querySelector(`label[for="${cb.id}"]`);
            if (label) {
                label.classList.remove('btn-success');
                label.classList.add('btn-outline-secondary');
            }
        });
        fetchFilteredMarkers(true);
    });
});
</script>
@endpush
