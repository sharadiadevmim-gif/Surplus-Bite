@extends('layouts.app')

@section('title', 'List Surplus Food – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('donor.listings.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle" title="Back to My Listings">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="fw-bold mb-0">Publish Surplus Food Donation</h2>
            </div>
            <p class="text-muted mb-0 ms-4 ps-2">Create a surplus food listing with photos, pickup window, food safety checklist, and map location.</p>
        </div>
        <a href="{{ route('donor.listings.index') }}" class="btn btn-outline-secondary rounded-pill px-3">
            Cancel
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please correct the following errors before submitting:</div>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('donor.listings.store') }}" enctype="multipart/form-data" id="foodListingForm">
        @csrf

        <div class="row g-4">
            <!-- Left Column: Food Details & Quantities -->
            <div class="col-lg-8">
                <!-- 1. Basic Food Information -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-card-heading me-2 text-success"></i>1. Food Details</h5>

                    <div class="mb-3">
                        <label for="title" class="form-label small fw-semibold">Food Listing Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title') }}" 
                               placeholder="e.g. Surplus Fresh Sandwiches & Artisan Baguettes (50 Portions)" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label small fw-semibold">Food Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                <option value="" disabled {{ old('category_id') ? '' : 'selected' }}>Choose category...</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Dietary & Allergen Tags</label>
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary w-100 text-start d-flex justify-content-between align-items-center" 
                                        type="button" data-bs-toggle="dropdown" data-bs-auto-close="outside">
                                    <span id="dietaryTagsSummary">Select dietary attributes...</span>
                                    <i class="bi bi-chevron-down small"></i>
                                </button>
                                <div class="dropdown-menu p-3 w-100 shadow-sm" style="max-height: 250px; overflow-y: auto;">
                                    @foreach($dietaryTags as $tag)
                                        <div class="form-check mb-2">
                                            <input class="form-check-input dietary-checkbox" type="checkbox" 
                                                   name="dietary_tags[]" value="{{ $tag->id }}" id="tag_{{ $tag->id }}"
                                                   {{ in_array($tag->id, old('dietary_tags', [])) ? 'checked' : '' }}>
                                            <label class="form-check-label small" for="tag_{{ $tag->id }}">
                                                <strong>{{ $tag->name }}</strong>
                                                <span class="text-muted d-block small">{{ $tag->description }}</span>
                                            </label>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="description" class="form-label small fw-semibold">Description & Ingredients <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" 
                                  placeholder="Describe the items, ingredients, preparation method, and any allergen warnings..." required>{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- 2. Quantity & Metrics -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-speedometer me-2 text-primary"></i>2. Quantity & Portions</h5>

                    <div class="row g-3">
                        <div class="col-sm-6 col-md-3">
                            <label for="quantity" class="form-label small fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" min="0.1" class="form-control @error('quantity') is-invalid @enderror" 
                                   id="quantity" name="quantity" value="{{ old('quantity', '10') }}" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label for="unit" class="form-label small fw-semibold">Unit <span class="text-danger">*</span></label>
                            <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit" required>
                                <option value="portions" {{ old('unit') == 'portions' ? 'selected' : '' }}>portions</option>
                                <option value="meals" {{ old('unit') == 'meals' ? 'selected' : '' }}>meals</option>
                                <option value="kg" {{ old('unit') == 'kg' ? 'selected' : '' }}>kg (kilograms)</option>
                                <option value="boxes" {{ old('unit') == 'boxes' ? 'selected' : '' }}>boxes</option>
                                <option value="trays" {{ old('unit') == 'trays' ? 'selected' : '' }}>trays</option>
                                <option value="liters" {{ old('unit') == 'liters' ? 'selected' : '' }}>liters</option>
                                <option value="packages" {{ old('unit') == 'packages' ? 'selected' : '' }}>packages</option>
                            </select>
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label for="estimated_servings" class="form-label small fw-semibold">Est. Servings <span class="text-danger">*</span></label>
                            <input type="number" min="1" class="form-control @error('estimated_servings') is-invalid @enderror" 
                                   id="estimated_servings" name="estimated_servings" value="{{ old('estimated_servings', '10') }}" required>
                            <div class="form-text small">People who can eat</div>
                            @error('estimated_servings')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label for="weight_kg" class="form-label small fw-semibold">Est. Weight (kg)</label>
                            <input type="number" step="0.1" min="0.1" class="form-control @error('weight_kg') is-invalid @enderror" 
                                   id="weight_kg" name="weight_kg" value="{{ old('weight_kg', '4.0') }}" placeholder="Auto-calculated">
                            <div class="form-text small">Used for CO₂ impact</div>
                            @error('weight_kg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 3. Time Windows & Expiry (Feature 4 Scheduler Integration) -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-clock-history me-2 text-warning"></i>3. Pickup Schedule & Expiry Date</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="pickup_start_time" class="form-label small fw-semibold">Pickup Window Opens <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('pickup_start_time') is-invalid @enderror" 
                                   id="pickup_start_time" name="pickup_start_time" 
                                   value="{{ old('pickup_start_time', now()->addHours(1)->format('Y-m-d\TH:i')) }}" required>
                            @error('pickup_start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pickup_end_time" class="form-label small fw-semibold">Pickup Window Closes <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('pickup_end_time') is-invalid @enderror" 
                                   id="pickup_end_time" name="pickup_end_time" 
                                   value="{{ old('pickup_end_time', now()->addHours(5)->format('Y-m-d\TH:i')) }}" required>
                            @error('pickup_end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="prepared_at" class="form-label small fw-semibold">Food Prepared / Cooked At (Optional)</label>
                            <input type="datetime-local" class="form-control @error('prepared_at') is-invalid @enderror" 
                                   id="prepared_at" name="prepared_at" 
                                   value="{{ old('prepared_at', now()->format('Y-m-d\TH:i')) }}">
                            @error('prepared_at')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="expiry_date" class="form-label small fw-semibold text-danger">Strict Expiry Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('expiry_date') is-invalid @enderror" 
                                   id="expiry_date" name="expiry_date" 
                                   value="{{ old('expiry_date', now()->addHours(8)->format('Y-m-d\TH:i')) }}" required>
                            <div class="form-text small text-danger">Scheduler marks listing as expired after this moment.</div>
                            @error('expiry_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 4. Interactive Map & Pickup Location (Leaflet.js) -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>4. Pickup Location (Leaflet Map Pin)</h5>
                        <button type="button" class="btn btn-sm btn-outline-primary rounded-pill" id="locateMeBtn">
                            <i class="bi bi-crosshair me-1"></i>Locate Me
                        </button>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="pickup_address" class="form-label small fw-semibold">Pickup Address / Street <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('pickup_address') is-invalid @enderror" 
                                   id="pickup_address" name="pickup_address" 
                                   value="{{ old('pickup_address', $defaultAddress) }}" 
                                   placeholder="e.g. 742 Evergreen Terrace, Kitchen Loading Dock" required>
                            @error('pickup_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label small fw-semibold">City / District <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city', $defaultCity) }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Interactive Map Container -->
                    <div class="mb-3 position-relative">
                        <div id="listingMap" style="height: 320px; width: 100%;" class="rounded-3 border"></div>
                        <div class="small text-muted mt-2 d-flex justify-content-between">
                            <span><i class="bi bi-info-circle me-1"></i>Click anywhere on the map or drag the green marker to set exact pickup coordinates.</span>
                            <span class="font-monospace small">Lat: <span id="displayLat">{{ old('latitude', $defaultLat) }}</span>, Lng: <span id="displayLng">{{ old('longitude', $defaultLng) }}</span></span>
                        </div>
                    </div>

                    <!-- Lat / Long Hidden Inputs -->
                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $defaultLat) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $defaultLng) }}">

                    <div class="mb-0">
                        <label for="pickup_instructions" class="form-label small fw-semibold">Pickup Instructions for Volunteers / NGOs</label>
                        <textarea class="form-control" id="pickup_instructions" name="pickup_instructions" rows="2" 
                                  placeholder="e.g. Ring back doorbell, ask for chef Marco, parking space available behind the bakery.">{{ old('pickup_instructions') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Food Safety Checklist -->
            <div class="col-lg-4">
                <!-- 5. Food Safety Checklist -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 bg-light border-start border-4 border-success">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-shield-check me-2 text-success"></i>5. Food Safety Checklist</h5>

                    <div class="mb-3">
                        <label for="storage_condition" class="form-label small fw-semibold">Storage Condition <span class="text-danger">*</span></label>
                        <select class="form-select @error('storage_condition') is-invalid @enderror" id="storage_condition" name="storage_condition" required>
                            <option value="room_temperature" {{ old('storage_condition') == 'room_temperature' ? 'selected' : '' }}>Room Temperature (Ambient)</option>
                            <option value="refrigerated" {{ old('storage_condition') == 'refrigerated' ? 'selected' : '' }}>Refrigerated (&le; 4&deg;C)</option>
                            <option value="frozen" {{ old('storage_condition') == 'frozen' ? 'selected' : '' }}>Frozen (&le; -18&deg;C)</option>
                            <option value="heated" {{ old('storage_condition') == 'heated' ? 'selected' : '' }}>Hot Holding (&ge; 60&deg;C)</option>
                        </select>
                        @error('storage_condition')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="packaging_status" class="form-label small fw-semibold">Packaging Status <span class="text-danger">*</span></label>
                        <select class="form-select @error('packaging_status') is-invalid @enderror" id="packaging_status" name="packaging_status" required>
                            <option value="boxed" {{ old('packaging_status') == 'boxed' ? 'selected' : '' }}>Food-grade Boxed / Cater Trays</option>
                            <option value="sealed" {{ old('packaging_status') == 'sealed' ? 'selected' : '' }}>Factory Sealed / Sealed Containers</option>
                            <option value="wrapped" {{ old('packaging_status') == 'wrapped' ? 'selected' : '' }}>Hygienically Wrapped</option>
                            <option value="individual_containers" {{ old('packaging_status') == 'individual_containers' ? 'selected' : '' }}>Individual Meal Containers</option>
                        </select>
                        @error('packaging_status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="safety_notes" class="form-label small fw-semibold">Special Safety or Handling Notes</label>
                        <textarea class="form-control" id="safety_notes" name="safety_notes" rows="2" 
                                  placeholder="e.g. Keep chilled in cool boxes during transit. Contains dairy.">{{ old('safety_notes') }}</textarea>
                    </div>

                    <div class="form-check p-3 bg-white rounded-3 border mb-0">
                        <input class="form-check-input @error('safety_checklist_agreed') is-invalid @enderror" 
                               type="checkbox" value="1" id="safety_checklist_agreed" name="safety_checklist_agreed" required 
                               {{ old('safety_checklist_agreed') ? 'checked' : '' }}>
                        <label class="form-check-label small fw-semibold text-dark" for="safety_checklist_agreed">
                            I declare that this surplus food was safely prepared and maintained under hygienic standards, is safe for consumption, and complies with food safety laws. <span class="text-danger">*</span>
                        </label>
                        @error('safety_checklist_agreed')
                            <div class="invalid-feedback d-block">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- Submit Action -->
                <div class="card border-0 rounded-4 shadow-sm p-4">
                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill py-3 shadow-sm mb-2 fw-bold" id="submitBtn">
                        <i class="bi bi-box2-heart me-2"></i>Publish Donation
                    </button>
                    <a href="{{ route('donor.listings.index') }}" class="btn btn-light w-100 rounded-pill py-2 text-muted">
                        Discard Draft
                    </a>
                </div>
            </div>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // ----------------------------------------------------
    // 1. Dietary Tags Checkbox Summary
    // ----------------------------------------------------
    const checkboxes = document.querySelectorAll('.dietary-checkbox');
    const summarySpan = document.getElementById('dietaryTagsSummary');

    function updateDietarySummary() {
        const checked = Array.from(checkboxes).filter(c => c.checked);
        if (checked.length === 0) {
            summarySpan.textContent = 'Select dietary attributes...';
        } else {
            summarySpan.textContent = `${checked.length} selected`;
        }
    }
    checkboxes.forEach(c => c.addEventListener('change', updateDietarySummary));
    updateDietarySummary();

    // ----------------------------------------------------
    // 2. Interactive Leaflet Map for Pickup Location
    // ----------------------------------------------------
    const initialLat = parseFloat(document.getElementById('latitude').value) || 40.7128;
    const initialLng = parseFloat(document.getElementById('longitude').value) || -74.0060;

    const map = L.map('listingMap').setView([initialLat, initialLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors',
        maxZoom: 19
    }).addTo(map);

    // Draggable Marker
    const marker = L.marker([initialLat, initialLng], {
        draggable: true
    }).addTo(map);

    function updateCoordinates(lat, lng) {
        const fixedLat = lat.toFixed(7);
        const fixedLng = lng.toFixed(7);

        document.getElementById('latitude').value = fixedLat;
        document.getElementById('longitude').value = fixedLng;
        document.getElementById('displayLat').textContent = fixedLat;
        document.getElementById('displayLng').textContent = fixedLng;
    }

    marker.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        updateCoordinates(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });

    // Browser Geolocation Button
    document.getElementById('locateMeBtn').addEventListener('click', function () {
        if (!navigator.geolocation) {
            alert('Geolocation is not supported by your browser.');
            return;
        }

        const btn = this;
        btn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span>Locating...';

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const userLat = position.coords.latitude;
                const userLng = position.coords.longitude;

                map.setView([userLat, userLng], 16);
                marker.setLatLng([userLat, userLng]);
                updateCoordinates(userLat, userLng);

                btn.innerHTML = '<i class="bi bi-check-lg me-1"></i>Found!';
                setTimeout(() => {
                    btn.innerHTML = '<i class="bi bi-crosshair me-1"></i>Locate Me';
                }, 2000);
            },
            function (err) {
                alert('Could not retrieve your location: ' + err.message);
                btn.innerHTML = '<i class="bi bi-crosshair me-1"></i>Locate Me';
            }
        );
    });

    // Auto-calculate weight estimate if unit changed to kg or quantity changed
    const quantityInput = document.getElementById('quantity');
    const unitSelect = document.getElementById('unit');
    const servingsInput = document.getElementById('estimated_servings');
    const weightInput = document.getElementById('weight_kg');

    function syncWeightEstimate() {
        if (unitSelect.value === 'kg') {
            weightInput.value = parseFloat(quantityInput.value || 0).toFixed(1);
        } else {
            const servings = parseInt(servingsInput.value || 0, 10);
            if (servings > 0 && (!weightInput.value || weightInput.dataset.autoModified)) {
                weightInput.value = (servings * 0.40).toFixed(1);
                weightInput.dataset.autoModified = "true";
            }
        }
    }

    quantityInput.addEventListener('input', syncWeightEstimate);
    unitSelect.addEventListener('change', syncWeightEstimate);
    servingsInput.addEventListener('input', syncWeightEstimate);
});
</script>
@endpush
