@extends('layouts.auth')

@section('title', 'Set New Password – SurplusBite')
@section('column-class', 'col-md-6 col-lg-5')

@section('content')
<h3 class="fw-bold mb-1 text-center">Set New Password</h3>
<p class="text-muted text-center mb-4 small">Create a secure new password for your account</p>

<form method="POST" action="{{ route('password.update') }}">
    @csrf

    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-3">
        <label for="email" class="form-label fw-semibold small">Email Address</label>
        <input type="email" class="form-control @error('email') is-invalid @enderror" 
               id="email" name="email" value="{{ $email ?? old('email') }}" required autofocus>
        @error('email')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-3">
        <label for="password" class="form-label fw-semibold small">New Password (min 8 chars)</label>
        <input type="password" class="form-control @error('password') is-invalid @enderror" 
               id="password" name="password" required placeholder="••••••••">
        @error('password')
            <div class="text-danger small mt-1">{{ $message }}</div>
        @enderror
    </div>

    <div class="mb-4">
        <label for="password_confirmation" class="form-label fw-semibold small">Confirm New Password</label>
        <input type="password" class="form-control" 
               id="password_confirmation" name="password_confirmation" required placeholder="••••••••">
    </div>

    <button type="submit" class="btn btn-success w-100 rounded-pill py-2 shadow-sm mb-3">
        <i class="bi bi-shield-check me-2"></i>Update Password
    </button>
</form>
@endsection
