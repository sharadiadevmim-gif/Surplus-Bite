@extends('layouts.auth')

@section('title', 'Register – SurplusBite')
@section('column-class', 'col-md-9 col-lg-8')

@section('content')
<h3 class="fw-bold mb-1 text-center">Join SurplusBite</h3>
<p class="text-muted text-center mb-4 small">Select your role to start rescuing surplus food and reducing waste</p>

<form method="POST" action="{{ route('register') }}" enctype="multipart/form-data">
    @csrf

    <!-- Step 1: Role Selector Cards -->
    <div class="mb-4">
        <label class="form-label fw-bold small text-uppercase text-secondary mb-2">1. Choose Your Account Type</label>
        <div class="row g-2">
            <!-- Donor Option -->
            <div class="col-md-4">
                <input type="radio" class="btn-check" name="role_slug" id="role_donor" value="donor" 
                       {{ old('role_slug', 'donor') === 'donor' ? 'checked' : '' }} required>
                <label class="card h-100 p-3 text-center border role-card cursor-pointer" for="role_donor">
                    <i class="bi bi-shop fs-2 text-success mb-2"></i>
                    <div class="fw-bold">Food Donor</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Restaurants, bakeries, hotels, caterers listing surplus</small>
                </label>
            </div>

            <!-- NGO Option -->
            <div class="col-md-4">
                <input type="radio" class="btn-check" name="role_slug" id="role_ngo" value="ngo" 
                       {{ old('role_slug') === 'ngo' ? 'checked' : '' }} required>
                <label class="card h-100 p-3 text-center border role-card cursor-pointer" for="role_ngo">
                    <i class="bi bi-heart-pulse fs-2 text-warning mb-2"></i>
                    <div class="fw-bold">NGO / Charity</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Food banks, shelters, and relief foundations</small>
                </label>
            </div>

            <!-- Volunteer Option -->
            <div class="col-md-4">
                <input type="radio" class="btn-check" name="role_slug" id="role_volunteer" value="volunteer" 
                       {{ old('role_slug') === 'volunteer' ? 'checked' : '' }} required>
                <label class="card h-100 p-3 text-center border role-card cursor-pointer" for="role_volunteer">
                    <i class="bi bi-bicycle fs-2 text-info mb-2"></i>
                    <div class="fw-bold">Volunteer</div>
                    <small class="text-muted" style="font-size: 0.75rem;">Deliver food from donors to designated distribution sites</small>
                </label>
            </div>
        </div>
        @error('role_slug')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Step 2: Account Information -->
    <div class="mb-4">
        <label class="form-label fw-bold small text-uppercase text-secondary mb-2">2. Personal & Account Details</label>
        <div class="row g-3">
            <div class="col-md-6">
                <label for="name" class="form-label small fw-semibold">Full Name / Contact Person</label>
                <input type="text" class="form-control @error('name') is-invalid @enderror" 
                       id="name" name="name" value="{{ old('name') }}" required placeholder="e.g. John Doe">
                @error('name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="email" class="form-label small fw-semibold">Email Address</label>
                <input type="email" class="form-control @error('email') is-invalid @enderror" 
                       id="email" name="email" value="{{ old('email') }}" required placeholder="name@example.com">
                @error('email')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                       id="phone" name="phone" value="{{ old('phone') }}" placeholder="+1-555-0100">
                @error('phone')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="city" class="form-label small fw-semibold">City</label>
                <input type="text" class="form-control @error('city') is-invalid @enderror" 
                       id="city" name="city" value="{{ old('city') }}" required placeholder="e.g. Metropolis">
                @error('city')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="address" class="form-label small fw-semibold">Street Address / Facility Location</label>
                <input type="text" class="form-control @error('address') is-invalid @enderror" 
                       id="address" name="address" value="{{ old('address') }}" placeholder="123 Green Way, Suite 400">
                @error('address')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password" class="form-label small fw-semibold">Password</label>
                <div class="input-group">
                    <input type="password" class="form-control @error('password') is-invalid @enderror" 
                           id="password" name="password" required placeholder="min 6 characters">
                    <button class="btn btn-outline-secondary toggle-password-btn" type="button" data-target="password" tabindex="-1" title="Show/Hide password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="form-text text-muted" style="font-size: 0.72rem;">Accepts any password (e.g. 12345678, Password@123)</div>
                @error('password')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="password_confirmation" class="form-label small fw-semibold">Confirm Password</label>
                <div class="input-group">
                    <input type="password" class="form-control" 
                           id="password_confirmation" name="password_confirmation" required placeholder="re-type password">
                    <button class="btn btn-outline-secondary toggle-password-btn" type="button" data-target="password_confirmation" tabindex="-1" title="Show/Hide password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                <div class="form-text text-muted" style="font-size: 0.72rem;">Must match the password exactly</div>
            </div>
        </div>
    </div>

    <!-- Step 3: Organization & Verification Details (For Donors and NGOs) -->
    <div id="organizationSection" class="p-3 mb-4 rounded-3 border bg-light">
        <div class="d-flex align-items-center gap-2 mb-2">
            <i class="bi bi-shield-check text-success fs-5"></i>
            <span class="form-label fw-bold small text-uppercase text-secondary mb-0">3. Organization Verification (Feature 2)</span>
        </div>
        <p class="text-muted small mb-3">Donors and NGOs require verification before listing or claiming surplus food.</p>

        <div class="row g-3">
            <div class="col-md-6">
                <label for="organization_name" class="form-label small fw-semibold">Registered Organization Name</label>
                <input type="text" class="form-control @error('organization_name') is-invalid @enderror" 
                       id="organization_name" name="organization_name" value="{{ old('organization_name') }}" 
                       placeholder="e.g. Grand Plaza Hospitality / Hope Shelter">
                @error('organization_name')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6">
                <label for="registration_number" class="form-label small fw-semibold">Registration / License / Tax ID</label>
                <input type="text" class="form-control @error('registration_number') is-invalid @enderror" 
                       id="registration_number" name="registration_number" value="{{ old('registration_number') }}" 
                       placeholder="e.g. REG-2026-98124">
                @error('registration_number')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-12">
                <label for="document_type" class="form-label small fw-semibold">Document / License Type</label>
                <select class="form-select @error('document_type') is-invalid @enderror" id="document_type" name="document_type">
                    <option value="Food Hygiene / Safety Certificate">Food Hygiene / Safety Certificate</option>
                    <option value="Trade / Business License">Commercial Trade / Business License</option>
                    <option value="NGO Registration Certificate">Charity / NGO Registration Certificate</option>
                    <option value="Tax Exemption Certificate (501c3)">Tax Exemption Certificate</option>
                    <option value="Government Issued Business ID">Government Issued Business ID</option>
                </select>
                @error('document_type')
                    <div class="text-danger small mt-1">{{ $message }}</div>
                @enderror
            </div>
        </div>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-success w-100 rounded-pill py-2 shadow-sm mb-3">
        <i class="bi bi-check2-circle me-1"></i>Create Account
    </button>

    <!-- Login Link -->
    <div class="text-center small text-muted">
        Already registered? 
        <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Sign In Here</a>
    </div>
</form>

@push('styles')
<style>
    .role-card {
        transition: all 0.2s ease;
        border-radius: 12px;
    }
    .btn-check:checked + .role-card {
        border-color: #059669 !important;
        background-color: #ecfdf5 !important;
        box-shadow: 0 4px 6px -1px rgba(5, 150, 105, 0.15);
    }
    .cursor-pointer { cursor: pointer; }
</style>
@endpush

@push('scripts')
<script>
    function toggleOrganizationSection() {
        const selectedRole = document.querySelector('input[name="role_slug"]:checked')?.value;
        const orgSection = document.getElementById('organizationSection');
        if (selectedRole === 'volunteer') {
            orgSection.style.display = 'none';
        } else {
            orgSection.style.display = 'block';
        }
    }

    document.querySelectorAll('input[name="role_slug"]').forEach(radio => {
        radio.addEventListener('change', toggleOrganizationSection);
    });

    // Run on initial page load
    toggleOrganizationSection();

    // Toggle password visibility (show/hide password)
    document.querySelectorAll('.toggle-password-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const targetId = this.getAttribute('data-target');
            const input = document.getElementById(targetId);
            const icon = this.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('bi-eye');
                icon.classList.add('bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('bi-eye-slash');
                icon.classList.add('bi-eye');
            }
        });
    });
</script>
@endpush
@endsection
