<form method="GET" action="{{ $formAction }}" id="discoverFilterForm">
    <!-- Hidden GPS Coordinates for Proximity Search -->
    <input type="hidden" name="lat" id="filterLat" value="{{ $filters['lat'] ?? '' }}">
    <input type="hidden" name="lng" id="filterLng" value="{{ $filters['lng'] ?? '' }}">

    <!-- Keyword Search -->
    <div class="mb-3">
        <label for="filterQ" class="form-label small fw-bold text-uppercase text-muted">Keyword</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-search text-muted"></i></span>
            <input type="text" class="form-control border-start-0" id="filterQ" name="q"
                   value="{{ $filters['q'] ?? '' }}" placeholder="Meal, bakery, donor, street...">
        </div>
    </div>

    <!-- Availability Filter (Feature 4) -->
    <div class="mb-3">
        <label for="filterAvailability" class="form-label small fw-bold text-uppercase text-muted">Availability</label>
        <select class="form-select form-select-sm" id="filterAvailability" name="availability">
            <option value="all" {{ ($filters['availability'] ?? 'all') === 'all' ? 'selected' : '' }}>
                All (Active: {{ $totalAvailable }}, Expired: {{ $totalExpired ?? 0 }})
            </option>
            <option value="available" {{ ($filters['availability'] ?? '') === 'available' ? 'selected' : '' }}>
                Available Only ({{ $totalAvailable }})
            </option>
            <option value="expired" {{ ($filters['availability'] ?? '') === 'expired' ? 'selected' : '' }}>
                Expired / Unavailable Only ({{ $totalExpired ?? 0 }})
            </option>
        </select>
    </div>

    <!-- Proximity Search (Feature 6) -->
    <div class="mb-3 p-3 rounded-3 bg-success bg-opacity-10 border border-success-subtle">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <label class="form-label small fw-bold text-success mb-0">
                <i class="bi bi-crosshair me-1"></i>Nearby Radius
            </label>
            @if(isset($filters['lat'], $filters['lng']))
                <button type="button" class="btn btn-link btn-sm text-danger p-0 text-decoration-none small" id="clearLocationBtn">
                    Clear GPS
                </button>
            @endif
        </div>

        <button type="button" class="btn btn-sm btn-success w-100 rounded-pill mb-2" id="useMyLocationBtn">
            <i class="bi bi-geo-alt-fill me-1"></i>
            {{ isset($filters['lat'], $filters['lng']) ? 'Update My Location' : 'Use My Location' }}
        </button>

        <div class="small text-muted mb-2" id="locationStatusText">
            @if(isset($filters['lat'], $filters['lng']))
                <i class="bi bi-check-circle-fill text-success me-1"></i>
                GPS active ({{ number_format($filters['lat'], 3) }}, {{ number_format($filters['lng'], 3) }})
            @else
                Filter by distance from your position.
            @endif
        </div>

        <select class="form-select form-select-sm" name="radius" id="filterRadius">
            @foreach([2, 5, 10, 25, 50, 100] as $km)
                <option value="{{ $km }}" {{ (float)($filters['radius'] ?? 25) === (float)$km ? 'selected' : '' }}>
                    Within {{ $km }} km
                </option>
            @endforeach
        </select>
    </div>

    <!-- Food Category -->
    <div class="mb-3">
        <label for="filterCategory" class="form-label small fw-bold text-uppercase text-muted">Category</label>
        <select class="form-select" id="filterCategory" name="category_id">
            <option value="">All Categories ({{ $totalAvailable }})</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ ($filters['category_id'] ?? null) === $category->id ? 'selected' : '' }}>
                    {{ $category->name }} ({{ $category->available_count }})
                </option>
            @endforeach
        </select>
    </div>

    <!-- City -->
    <div class="mb-3">
        <label for="filterCity" class="form-label small fw-bold text-uppercase text-muted">City / District</label>
        <select class="form-select" id="filterCity" name="city">
            <option value="">All Cities</option>
            @foreach($cities as $cityName)
                <option value="{{ $cityName }}" {{ ($filters['city'] ?? null) === $cityName ? 'selected' : '' }}>
                    {{ $cityName }}
                </option>
            @endforeach
        </select>
    </div>

    <!-- Storage Condition -->
    <div class="mb-3">
        <label for="filterStorage" class="form-label small fw-bold text-uppercase text-muted">Storage Type</label>
        <select class="form-select" id="filterStorage" name="storage_condition">
            <option value="">Any Storage Condition</option>
            <option value="room_temperature" {{ ($filters['storage_condition'] ?? null) === 'room_temperature' ? 'selected' : '' }}>Room Temperature</option>
            <option value="refrigerated" {{ ($filters['storage_condition'] ?? null) === 'refrigerated' ? 'selected' : '' }}>Refrigerated (&le; 4&deg;C)</option>
            <option value="frozen" {{ ($filters['storage_condition'] ?? null) === 'frozen' ? 'selected' : '' }}>Frozen (&le; -18&deg;C)</option>
            <option value="heated" {{ ($filters['storage_condition'] ?? null) === 'heated' ? 'selected' : '' }}>Hot Holding (&ge; 60&deg;C)</option>
        </select>
    </div>

    <!-- Urgency & Min Servings -->
    <div class="row g-2 mb-3">
        <div class="col-6">
            <label for="filterExpiring" class="form-label small fw-bold text-uppercase text-muted">Expiring In</label>
            <select class="form-select form-select-sm" id="filterExpiring" name="expiring_within">
                <option value="">Any time</option>
                <option value="2" {{ ($filters['expiring_within'] ?? null) === 2 ? 'selected' : '' }}>&le; 2 hrs</option>
                <option value="6" {{ ($filters['expiring_within'] ?? null) === 6 ? 'selected' : '' }}>&le; 6 hrs</option>
                <option value="12" {{ ($filters['expiring_within'] ?? null) === 12 ? 'selected' : '' }}>&le; 12 hrs</option>
                <option value="24" {{ ($filters['expiring_within'] ?? null) === 24 ? 'selected' : '' }}>&le; 24 hrs</option>
                <option value="48" {{ ($filters['expiring_within'] ?? null) === 48 ? 'selected' : '' }}>&le; 48 hrs</option>
            </select>
        </div>
        <div class="col-6">
            <label for="filterServings" class="form-label small fw-bold text-uppercase text-muted">Min Servings</label>
            <input type="number" class="form-control form-control-sm" id="filterServings" name="min_servings"
                   min="1" max="10000" value="{{ $filters['min_servings'] ?? '' }}" placeholder="e.g. 10">
        </div>
    </div>

    <!-- Dietary Tags -->
    <div class="mb-3">
        <label class="form-label small fw-bold text-uppercase text-muted">Dietary Preferences</label>
        <div class="d-flex flex-wrap gap-1">
            @foreach($dietaryTags as $tag)
                @php $checked = in_array($tag->id, $filters['dietary_tags'] ?? [], true); @endphp
                <input type="checkbox" class="btn-check" name="dietary_tags[]" value="{{ $tag->id }}"
                       id="dietTag_{{ $tag->id }}" autocomplete="off" {{ $checked ? 'checked' : '' }}>
                <label class="btn btn-sm rounded-pill {{ $checked ? 'btn-success' : 'btn-outline-secondary' }}"
                       for="dietTag_{{ $tag->id }}">
                    {{ $tag->name }}
                </label>
            @endforeach
        </div>
    </div>

    <!-- Sort Order -->
    <div class="mb-3">
        <label for="filterSort" class="form-label small fw-bold text-uppercase text-muted">Sort By</label>
        <select class="form-select form-select-sm" id="filterSort" name="sort">
            <option value="expiring_soon" {{ ($filters['sort'] ?? 'expiring_soon') === 'expiring_soon' ? 'selected' : '' }}>Expiring Soonest</option>
            <option value="nearest" {{ ($filters['sort'] ?? '') === 'nearest' ? 'selected' : '' }}>Nearest First (GPS)</option>
            <option value="newest" {{ ($filters['sort'] ?? '') === 'newest' ? 'selected' : '' }}>Newest Listed</option>
            <option value="largest" {{ ($filters['sort'] ?? '') === 'largest' ? 'selected' : '' }}>Most Servings</option>
        </select>
    </div>

    <!-- Action Buttons -->
    <div class="d-grid gap-2">
        <button type="submit" class="btn btn-success rounded-pill fw-semibold">
            <i class="bi bi-funnel-fill me-1"></i>Apply Filters
        </button>
        <a href="{{ $resetUrl }}" class="btn btn-light btn-sm rounded-pill text-muted border">
            <i class="bi bi-arrow-counterclockwise me-1"></i>Reset All
        </a>
    </div>
</form>
