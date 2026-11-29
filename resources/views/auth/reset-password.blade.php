@extends('layouts.guest')
@section('title', 'Set a new password')

@section('content')
<div class="text-center mb-4">
    <div class="d-inline-flex align-items-center justify-content-center rounded-circle mb-2"
         style="width: 44px; height: 44px; background: #eef2ff; color: #4f46e5;">
        <i class="bi bi-shield-lock fs-5"></i>
    </div>
    <p class="text-muted small mb-0">
        Choose a strong new password (at least 8 characters) for your account.
    </p>
</div>

<form method="POST" action="{{ route('password.update') }}">
    @csrf
    <input type="hidden" name="token" value="{{ $token }}">

    <div class="mb-3">
        <label class="form-label fw-semibold small text-dark" for="email">Email Address</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-envelope"></i>
            </span>
            <input id="email" type="email" name="email" value="{{ old('email', $email) }}"
                   class="form-control border-start-0 ps-1 @error('email') is-invalid @enderror" required>
        </div>
    </div>

    <div class="mb-3">
        <label class="form-label fw-semibold small text-dark" for="password">New Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-lock"></i>
            </span>
            <input id="password" type="password" name="password"
                   class="form-control border-start-0 border-end-0 ps-1 @error('password') is-invalid @enderror"
                   minlength="8" placeholder="Min. 8 characters" required>
            <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="toggleResetPass('password', this)" aria-label="Toggle password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="mb-4">
        <label class="form-label fw-semibold small text-dark" for="password_confirmation">Confirm Password</label>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-lock-fill"></i>
            </span>
            <input id="password_confirmation" type="password" name="password_confirmation"
                   class="form-control border-start-0 border-end-0 ps-1"
                   placeholder="Re-enter new password" required>
            <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="toggleResetPass('password_confirmation', this)" aria-label="Toggle confirm password">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <button type="submit" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
        <i class="bi bi-check2-circle"></i>
        <span>Reset Password</span>
    </button>
</form>

<script>
    function toggleResetPass(inputId, btn) {
        const input = document.getElementById(inputId);
        const icon = btn.querySelector('i');
        if (input.type === 'password') {
            input.type = 'text';
            icon.classList.replace('bi-eye', 'bi-eye-slash');
        } else {
            input.type = 'password';
            icon.classList.replace('bi-eye-slash', 'bi-eye');
        }
    }
</script>
@endsection
