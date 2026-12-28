@extends('layouts.app')

@section('title', 'Edit Food Listing – ' . $listing->title)

@section('content')
<div class="container py-4">
    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <div class="d-flex align-items-center gap-2">
                <a href="{{ route('donor.listings.show', $listing) }}" class="btn btn-sm btn-outline-secondary rounded-circle" title="Back to Details">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <h2 class="fw-bold mb-0">Edit Surplus Food Listing</h2>
            </div>
            <p class="text-muted mb-0 ms-4 ps-2">Update details, pickup windows, photos, or location for #{{ str_pad($listing->id, 5, '0', STR_PAD_LEFT) }}.</p>
        </div>
        <a href="{{ route('donor.listings.show', $listing) }}" class="btn btn-outline-secondary rounded-pill px-3">
            Cancel
        </a>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger rounded-4 shadow-sm mb-4">
            <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-2"></i>Please fix the following validation errors:</div>
            <ul class="mb-0 small ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('donor.listings.update', $listing) }}" enctype="multipart/form-data" id="editListingForm">
        @csrf
        @method('PUT')

        <div class="row g-4">
            <!-- Left Column: Details & Schedule -->
            <div class="col-lg-8">
                <!-- 1. Food Info -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-card-heading me-2 text-success"></i>1. Food Details</h5>

                    <div class="mb-3">
                        <label for="title" class="form-label small fw-semibold">Food Listing Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control form-control-lg @error('title') is-invalid @enderror" 
                               id="title" name="title" value="{{ old('title', $listing->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="category_id" class="form-label small fw-semibold">Food Category <span class="text-danger">*</span></label>
                            <select class="form-select @error('category_id') is-invalid @enderror" id="category_id" name="category_id" required>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id', $listing->category_id) == $category->id ? 'selected' : '' }}>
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
                                                   {{ in_array($tag->id, old('dietary_tags', $selectedTags)) ? 'checked' : '' }}>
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
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="3" required>{{ old('description', $listing->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- 2. Quantities -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-speedometer me-2 text-primary"></i>2. Quantity & Portions</h5>

                    <div class="row g-3">
                        <div class="col-sm-6 col-md-3">
                            <label for="quantity" class="form-label small fw-semibold">Quantity <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" min="0.1" class="form-control @error('quantity') is-invalid @enderror" 
                                   id="quantity" name="quantity" value="{{ old('quantity', $listing->quantity) }}" required>
                            @error('quantity')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label for="unit" class="form-label small fw-semibold">Unit <span class="text-danger">*</span></label>
                            <select class="form-select @error('unit') is-invalid @enderror" id="unit" name="unit" required>
                                <option value="portions" {{ old('unit', $listing->unit) == 'portions' ? 'selected' : '' }}>portions</option>
                                <option value="meals" {{ old('unit', $listing->unit) == 'meals' ? 'selected' : '' }}>meals</option>
                                <option value="kg" {{ old('unit', $listing->unit) == 'kg' ? 'selected' : '' }}>kg (kilograms)</option>
                                <option value="boxes" {{ old('unit', $listing->unit) == 'boxes' ? 'selected' : '' }}>boxes</option>
                                <option value="trays" {{ old('unit', $listing->unit) == 'trays' ? 'selected' : '' }}>trays</option>
                                <option value="liters" {{ old('unit', $listing->unit) == 'liters' ? 'selected' : '' }}>liters</option>
                                <option value="packages" {{ old('unit', $listing->unit) == 'packages' ? 'selected' : '' }}>packages</option>
                            </select>
                            @error('unit')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label for="estimated_servings" class="form-label small fw-semibold">Est. Servings <span class="text-danger">*</span></label>
                            <input type="number" min="1" class="form-control @error('estimated_servings') is-invalid @enderror" 
                                   id="estimated_servings" name="estimated_servings" value="{{ old('estimated_servings', $listing->estimated_servings) }}" required>
                            @error('estimated_servings')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-sm-6 col-md-3">
                            <label for="weight_kg" class="form-label small fw-semibold">Est. Weight (kg)</label>
                            <input type="number" step="0.1" min="0.1" class="form-control @error('weight_kg') is-invalid @enderror" 
                                   id="weight_kg" name="weight_kg" value="{{ old('weight_kg', $listing->weight_kg) }}">
                            @error('weight_kg')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 3. Times & Expiry -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-clock-history me-2 text-warning"></i>3. Pickup Schedule & Expiry</h5>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="pickup_start_time" class="form-label small fw-semibold">Pickup Opens <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('pickup_start_time') is-invalid @enderror" 
                                   id="pickup_start_time" name="pickup_start_time" 
                                   value="{{ old('pickup_start_time', $listing->pickup_start_time?->format('Y-m-d\TH:i')) }}" required>
                            @error('pickup_start_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="pickup_end_time" class="form-label small fw-semibold">Pickup Closes <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('pickup_end_time') is-invalid @enderror" 
                                   id="pickup_end_time" name="pickup_end_time" 
                                   value="{{ old('pickup_end_time', $listing->pickup_end_time?->format('Y-m-d\TH:i')) }}" required>
                            @error('pickup_end_time')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="prepared_at" class="form-label small fw-semibold">Prepared / Cooked At</label>
                            <input type="datetime-local" class="form-control @error('prepared_at') is-invalid @enderror" 
                                   id="prepared_at" name="prepared_at" 
                                   value="{{ old('prepared_at', $listing->prepared_at?->format('Y-m-d\TH:i')) }}">
                        </div>

                        <div class="col-md-6">
                            <label for="expiry_date" class="form-label small fw-semibold text-danger">Strict Expiry Date & Time <span class="text-danger">*</span></label>
                            <input type="datetime-local" class="form-control @error('expiry_date') is-invalid @enderror" 
                                   id="expiry_date" name="expiry_date" 
                                   value="{{ old('expiry_date', $listing->expiry_date?->format('Y-m-d\TH:i')) }}" required>
                            @error('expiry_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- 4. Location & Map -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-geo-alt-fill me-2 text-danger"></i>4. Pickup Location (Map Pin)</h5>

                    <div class="row g-3 mb-3">
                        <div class="col-md-8">
                            <label for="pickup_address" class="form-label small fw-semibold">Pickup Address <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('pickup_address') is-invalid @enderror" 
                                   id="pickup_address" name="pickup_address" 
                                   value="{{ old('pickup_address', $listing->pickup_address) }}" required>
                            @error('pickup_address')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-4">
                            <label for="city" class="form-label small fw-semibold">City <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city', $listing->city) }}" required>
                            @error('city')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Map -->
                    <div class="mb-3 position-relative">
                        <div id="editListingMap" style="height: 300px; width: 100%;" class="rounded-3 border"></div>
                        <div class="small text-muted mt-2 d-flex justify-content-between">
                            <span><i class="bi bi-info-circle me-1"></i>Click on the map or drag the pin to update coordinates.</span>
                            <span class="font-monospace small">Lat: <span id="displayLat">{{ old('latitude', $listing->latitude) }}</span>, Lng: <span id="displayLng">{{ old('longitude', $listing->longitude) }}</span></span>
                        </div>
                    </div>

                    <input type="hidden" name="latitude" id="latitude" value="{{ old('latitude', $listing->latitude) }}">
                    <input type="hidden" name="longitude" id="longitude" value="{{ old('longitude', $listing->longitude) }}">

                    <div class="mb-0">
                        <label for="pickup_instructions" class="form-label small fw-semibold">Pickup Instructions</label>
                        <textarea class="form-control" id="pickup_instructions" name="pickup_instructions" rows="2">{{ old('pickup_instructions', $listing->pickup_instructions) }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Food Safety -->
            <div class="col-lg-4">
                <!-- 5. Safety Checklist -->
                <div class="card border-0 rounded-4 shadow-sm p-4 mb-4 bg-light border-start border-4 border-success">
                    <h5 class="fw-bold mb-3 text-dark"><i class="bi bi-shield-check me-2 text-success"></i>5. Food Safety</h5>

                    <div class="mb-3">
                        <label for="storage_condition" class="form-label small fw-semibold">Storage Condition <span class="text-danger">*</span></label>
                        <select class="form-select" id="storage_condition" name="storage_condition" required>
                            <option value="room_temperature" {{ old('storage_condition', $listing->storage_condition) == 'room_temperature' ? 'selected' : '' }}>Room Temperature (Ambient)</option>
                            <option value="refrigerated" {{ old('storage_condition', $listing->storage_condition) == 'refrigerated' ? 'selected' : '' }}>Refrigerated (&le; 4&deg;C)</option>
                            <option value="frozen" {{ old('storage_condition', $listing->storage_condition) == 'frozen' ? 'selected' : '' }}>Frozen (&le; -18&deg;C)</option>
                            <option value="heated" {{ old('storage_condition', $listing->storage_condition) == 'heated' ? 'selected' : '' }}>Hot Holding (&ge; 60&deg;C)</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="packaging_status" class="form-label small fw-semibold">Packaging Status <span class="text-danger">*</span></label>
                        <select class="form-select" id="packaging_status" name="packaging_status" required>
                            <option value="boxed" {{ old('packaging_status', $listing->packaging_status) == 'boxed' ? 'selected' : '' }}>Food-grade Boxed / Cater Trays</option>
                            <option value="sealed" {{ old('packaging_status', $listing->packaging_status) == 'sealed' ? 'selected' : '' }}>Factory Sealed / Sealed Containers</option>
                            <option value="wrapped" {{ old('packaging_status', $listing->packaging_status) == 'wrapped' ? 'selected' : '' }}>Hygienically Wrapped</option>
                            <option value="individual_containers" {{ old('packaging_status', $listing->packaging_status) == 'individual_containers' ? 'selected' : '' }}>Individual Meal Containers</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="safety_notes" class="form-label small fw-semibold">Handling Notes</label>
                        <textarea class="form-control" id="safety_notes" name="safety_notes" rows="2">{{ old('safety_notes', $listing->safety_notes) }}</textarea>
                    </div>

                    <div class="form-check p-3 bg-white rounded-3 border mb-0">
                        <input class="form-check-input" type="checkbox" value="1" id="safety_checklist_agreed" name="safety_checklist_agreed" required checked>
                        <label class="form-check-label small fw-semibold text-dark" for="safety_checklist_agreed">
                            Food safety standards verified and confirmed. <span class="text-danger">*</span>
                        </label>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="card border-0 rounded-4 shadow-sm p-4">
                    <button type="submit" class="btn btn-success btn-lg w-100 rounded-pill py-3 shadow-sm mb-2 fw-bold">
                        <i class="bi bi-check-lg me-2"></i>Save Changes
                    </button>
                    <a href="{{ route('donor.listings.show', $listing) }}" class="btn btn-light w-100 rounded-pill py-2 text-muted">
                        Cancel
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
    // Dietary Summary
    const checkboxes = document.querySelectorAll('.dietary-checkbox');
    const summarySpan = document.getElementById('dietaryTagsSummary');
    function updateDietarySummary() {
        const checked = Array.from(checkboxes).filter(c => c.checked);
        summarySpan.textContent = checked.length === 0 ? 'Select dietary attributes...' : `${checked.length} selected`;
    }
    checkboxes.forEach(c => c.addEventListener('change', updateDietarySummary));
    updateDietarySummary();

    // Leaflet Map
    const currentLat = parseFloat(document.getElementById('latitude').value);
    const currentLng = parseFloat(document.getElementById('longitude').value);

    const map = L.map('editListingMap').setView([currentLat, currentLng], 14);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19
    }).addTo(map);

    const marker = L.marker([currentLat, currentLng], { draggable: true }).addTo(map);

    function updateCoordinates(lat, lng) {
        document.getElementById('latitude').value = lat.toFixed(7);
        document.getElementById('longitude').value = lng.toFixed(7);
        document.getElementById('displayLat').textContent = lat.toFixed(7);
        document.getElementById('displayLng').textContent = lng.toFixed(7);
    }

    marker.on('dragend', function (e) {
        const pos = e.target.getLatLng();
        updateCoordinates(pos.lat, pos.lng);
    });

    map.on('click', function (e) {
        marker.setLatLng(e.latlng);
        updateCoordinates(e.latlng.lat, e.latlng.lng);
    });
});
</script>
@endpush
