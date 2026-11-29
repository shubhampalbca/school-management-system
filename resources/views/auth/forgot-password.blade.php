@extends('layouts.guest')
@section('title', 'Reset your password')

@section('content')
<div class="text-center mb-4">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
         style="width: 44px; height: 44px; background: #eef2ff; color: #4f46e5;">
        <i class="bi bi-key fs-5"></i>
    </div>
    <p class="text-muted small mb-0">
        Enter your registered email address and we’ll send you a password reset link.
    </p>
</div>

<form method="POST" action="{{ route('password.email') }}">
    @csrf

    <div class="mb-4">
        <label class="form-label fw-semibold small text-dark" for="email">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-envelope"></i>
            </span>
            <input id="email" type="email" name="email" value="{{ old('email') }}"
                   class="form-control border-start-0 ps-1 @error('email') is-invalid @enderror"
                   placeholder="you@school.edu" required autofocus>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
        <i class="bi bi-send"></i>
        <span>Send Reset Link</span>
    </button>

    <div class="text-center mt-4 pt-2 border-top">
        <a href="{{ route('login') }}" class="text-decoration-none small fw-medium text-muted d-inline-flex align-items-center gap-1">
            <i class="bi bi-arrow-left"></i>
            <span>Back to sign in</span>
        </a>
    </div>
</form>
@endsection
