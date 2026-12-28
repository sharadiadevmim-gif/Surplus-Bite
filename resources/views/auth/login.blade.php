@extends('layouts.auth')

@section('title', 'Log In – SurplusBite')
@section('column-class', 'col-md-7 col-lg-5')

@section('content')
<h3 class="fw-bold mb-1 text-center">Welcome Back</h3>
<p class="text-muted text-center mb-4 small">Sign in to your SurplusBite portal</p>

<form method="POST" action="{{ route('login') }}">
    @csrf

    <!-- Email Field -->
    <div class="mb-3">
        <label for="email" class="form-label fw-semibold small">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Password Field -->
    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label for="password" class="form-label fw-semibold small mb-0">Password</label>
            <a href="{{ route('password.request') }}" class="text-decoration-none small text-success">Forgot password?</a>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-lock text-muted"></i></span>
            <input type="password" class="form-control border-start-0 border-end-0 @error('password') is-invalid @enderror" 
                   id="password" name="password" required placeholder="••••••••">
            <button class="btn btn-outline-secondary border-start-0 bg-light" type="button" id="toggleLoginPassword" tabindex="-1" title="Show/Hide password">
                <i class="bi bi-eye text-muted"></i>
            </button>
        </div>
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <!-- Remember Me Checkbox -->
    <div class="mb-4 form-check">
        <input type="checkbox" class="form-check-input" id="remember" name="remember" {{ old('remember') ? 'checked' : '' }}>
        <label class="form-check-label small text-muted" for="remember">Keep me logged in on this device</label>
    </div>

    <!-- Submit Button -->
    <button type="submit" class="btn btn-success w-100 rounded-pill py-2 shadow-sm mb-3">
        <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
    </button>

    <!-- Register Link -->
    <div class="text-center small text-muted">
        Don't have an account yet? 
        <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Create an Account</a>
    </div>
</form>

@push('scripts')
<script>
    // Toggle password visibility on login
    const toggleBtn = document.getElementById('toggleLoginPassword');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function() {
            const input = document.getElementById('password');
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
    }
</script>
@endpush
@endsection
