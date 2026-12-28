@extends('layouts.app')

@section('title', 'Report Safety Violation or Incident – SurplusBite')

@section('content')
<div class="container py-4">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="d-flex align-items-center gap-2 mb-4">
                <a href="{{ route('reports.index') }}" class="btn btn-sm btn-outline-secondary rounded-circle">
                    <i class="bi bi-arrow-left"></i>
                </a>
                <div>
                    <h2 class="fw-bold mb-0">Report a Food Safety or Delivery Issue</h2>
                    <p class="text-muted small mb-0">Administrators are alerted immediately upon submission.</p>
                </div>
            </div>

            @if($errors->any())
                <div class="alert alert-danger rounded-4 shadow-sm mb-4">
                    <ul class="mb-0 small ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="card border-0 rounded-4 shadow-sm p-4 p-md-5">
                <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
                    @csrf

                    @if($listing)
                        <input type="hidden" name="food_listing_id" value="{{ $listing->id }}">
                        <div class="alert alert-light border rounded-3 small mb-3">
                            <i class="bi bi-box2 text-success me-1"></i>
                            Linked Food Listing: <strong>{{ $listing->title }}</strong> (#{{ $listing->id }})
                        </div>
                    @endif

                    @if($delivery)
                        <input type="hidden" name="delivery_id" value="{{ $delivery->id }}">
                        @if(!$listing)
                            <input type="hidden" name="food_listing_id" value="{{ $delivery->food_listing_id }}">
                        @endif
                        <div class="alert alert-light border rounded-3 small mb-3">
                            <i class="bi bi-truck text-primary me-1"></i>
                            Linked Delivery: <strong>#{{ $delivery->id }}</strong> &mdash; {{ $delivery->listing?->title }}
                        </div>
                    @endif

                    <div class="mb-3">
                        <label for="report_type" class="form-label small fw-semibold">Incident / Violation Type <span class="text-danger">*</span></label>
                        <select class="form-select @error('report_type') is-invalid @enderror" id="report_type" name="report_type" required>
                            <option value="" disabled {{ old('report_type') ? '' : 'selected' }}>Select issue category...</option>
                            <option value="safety_violation" {{ old('report_type') === 'safety_violation' ? 'selected' : '' }}>Food Safety / Hygiene Violation</option>
                            <option value="damaged_food" {{ old('report_type') === 'damaged_food' ? 'selected' : '' }}>Damaged, Spoiled, or Compromised Food</option>
                            <option value="inaccurate_listing" {{ old('report_type') === 'inaccurate_listing' ? 'selected' : '' }}>Inaccurate Quantity, Allergen, or Expiry Info</option>
                            <option value="no_show" {{ old('report_type') === 'no_show' ? 'selected' : '' }}>Donor / NGO / Volunteer No-Show</option>
                            <option value="unprofessional_behavior" {{ old('report_type') === 'unprofessional_behavior' ? 'selected' : '' }}>Unprofessional Conduct</option>
                            <option value="other" {{ old('report_type') === 'other' ? 'selected' : '' }}>Other Platform Issue</option>
                        </select>
                        @error('report_type')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label small fw-semibold">Detailed Description <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description"
                                  rows="5" required minlength="15" maxlength="2000"
                                  placeholder="Explain what happened, including packaging/temperature condition, timing, and people involved...">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-4">
                        <label for="evidence_photo" class="form-label small fw-semibold">Evidence Photo (Optional, Max 5 MB)</label>
                        <input type="file" class="form-control @error('evidence_photo') is-invalid @enderror"
                               id="evidence_photo" name="evidence_photo" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text small">Upload a clear photo of damaged packaging, wrong labels, or safety issues.</div>
                        @error('evidence_photo')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-danger rounded-pill px-4 fw-semibold shadow-sm">
                            <i class="bi bi-send-fill me-1"></i>Submit Report to Admin
                        </button>
                        <a href="{{ route('reports.index') }}" class="btn btn-light border rounded-pill px-4">Cancel</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
