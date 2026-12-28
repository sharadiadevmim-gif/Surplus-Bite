@extends('layouts.app')

@section('title', 'My Profile – SurplusBite')

@section('content')
<div class="container py-4">
    <div class="row g-4 justify-content-center">
        <!-- Sidebar Summary -->
        <div class="col-lg-4">
            <div class="card border-0 rounded-4 shadow-sm p-4 text-center">
                <div class="mb-3">
                    <span class="rounded-circle bg-success text-white d-inline-flex justify-content-center align-items-center fs-2 fw-bold shadow-sm" 
                          style="width: 80px; height: 80px;">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </span>
                </div>
                <h5 class="fw-bold mb-1">{{ $user->name }}</h5>
                <p class="text-muted small mb-2">{{ $user->email }}</p>
                <div class="mb-3">
                    <span class="badge badge-role badge-{{ $user->role?->slug }}">
                        {{ $user->role?->name }}
                    </span>
                    @if($user->is_verified)
                        <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-2 py-1 small">
                            <i class="bi bi-patch-check-fill me-1"></i>Verified
                        </span>
                    @elseif($user->isDonor() || $user->isNgo())
                        <span class="badge bg-warning bg-opacity-10 text-warning rounded-pill px-2 py-1 small">
                            <i class="bi bi-hourglass-split me-1"></i>Pending Verification
                        </span>
                    @endif
                </div>
                <hr class="my-3">
                <div class="small text-muted text-start space-y-2">
                    <div><i class="bi bi-telephone me-2"></i>{{ $user->phone ?? 'Not provided' }}</div>
                    <div><i class="bi bi-geo-alt me-2"></i>{{ $user->city ?? 'Not specified' }}</div>
                    <div><i class="bi bi-calendar-check me-2"></i>Member since {{ $user->created_at?->format('M Y') }}</div>
                </div>
            </div>
        </div>

        <!-- Forms Column -->
        <div class="col-lg-8">
            <!-- Profile Info Form -->
            <div class="card border-0 rounded-4 shadow-sm p-4 mb-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-person-lines-fill me-2 text-success"></i>Profile Information</h5>
                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="name" class="form-label small fw-semibold">Full Name</label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name', $user->name) }}" required>
                            @error('name')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label small fw-semibold">Email Address</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="phone" class="form-label small fw-semibold">Phone Number</label>
                            <input type="text" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone', $user->phone) }}">
                            @error('phone')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="city" class="form-label small fw-semibold">City</label>
                            <input type="text" class="form-control @error('city') is-invalid @enderror" 
                                   id="city" name="city" value="{{ old('city', $user->city) }}" required>
                            @error('city')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="address" class="form-label small fw-semibold">Street Address / Facility</label>
                            <input type="text" class="form-control @error('address') is-invalid @enderror" 
                                   id="address" name="address" value="{{ old('address', $user->address) }}">
                            @error('address')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <button type="submit" class="btn btn-success rounded-pill px-4">
                        <i class="bi bi-save me-1"></i>Save Changes
                    </button>
                </form>
            </div>

            <!-- Password Change Form -->
            <div class="card border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold mb-3"><i class="bi bi-shield-lock me-2 text-primary"></i>Change Password</h5>
                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PUT')

                    <div class="row g-3 mb-3">
                        <div class="col-md-12">
                            <label for="current_password" class="form-label small fw-semibold">Current Password</label>
                            <input type="password" class="form-control @error('current_password') is-invalid @enderror" 
                                   id="current_password" name="current_password" required placeholder="••••••••">
                            @error('current_password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="new_password" class="form-label small fw-semibold">New Password (min 8 chars)</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" 
                                   id="new_password" name="password" required placeholder="••••••••">
                            @error('password')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label small fw-semibold">Confirm New Password</label>
                            <input type="password" class="form-control" 
                                   id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
                        </div>
                    </div>

                    <button type="submit" class="btn btn-primary rounded-pill px-4">
                        <i class="bi bi-key me-1"></i>Update Password
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
