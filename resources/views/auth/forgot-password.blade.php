@extends('layouts.auth')

@section('title', 'Forgot Password – SurplusBite')
@section('column-class', 'col-md-6 col-lg-5')

@section('content')
<h3 class="fw-bold mb-1 text-center">Reset Password</h3>
<p class="text-muted text-center mb-4 small">Enter your email and we will send you a password reset link.</p>

@if (session('status'))
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
        <i class="bi bi-envelope-check me-2"></i>{{ session('status') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-4">
        <label for="email" class="form-label fw-semibold small">Registered Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0"><i class="bi bi-envelope text-muted"></i></span>
            <input type="email" class="form-control border-start-0 @error('email') is-invalid @enderror" 
                   id="email" name="email" value="{{ old('email') }}" required autofocus placeholder="name@example.com">
        </div>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <button type="submit" class="btn btn-success w-100 rounded-pill py-2 shadow-sm mb-3">
        <i class="bi bi-send me-2"></i>Send Reset Link
    </button>

    <div class="text-center small text-muted">
        Remember your password? 
        <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Back to Log In</a>
    </div>
</form>
@endsection
