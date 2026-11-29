@extends('layouts.app')
@section('title', 'Change Password')

@section('content')
<div class="mx-auto" style="max-width: 540px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">Change Password</h1>
            <p class="text-muted small mb-0">Ensure your account stays secure with a strong password.</p>
        </div>
        <a href="{{ route('dashboard') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Dashboard</span>
        </a>
    </div>

    <form method="POST" action="{{ route('profile.password.update') }}" class="card">
        @csrf
        @method('PUT')

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-shield-lock text-primary"></i>
            <span>Security Credentials</span>
        </div>

        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="current_password">Current Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-key"></i>
                    </span>
                    <input id="current_password" type="password" name="current_password"
                           class="form-control border-start-0 border-end-0 ps-1 @error('current_password') is-invalid @enderror"
                           placeholder="Enter current password" required>
                    <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="toggleProfilePass('current_password', this)" aria-label="Toggle current password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('current_password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <hr class="my-3">

            <div class="mb-3">
                <label class="form-label" for="password">New Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input id="password" type="password" name="password"
                           class="form-control border-start-0 border-end-0 ps-1 @error('password') is-invalid @enderror"
                           minlength="8" placeholder="Min. 8 characters" required>
                    <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="toggleProfilePass('password', this)" aria-label="Toggle new password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
                @error('password') <div class="text-danger small mt-1">{{ $message }}</div> @enderror
            </div>

            <div class="mb-1">
                <label class="form-label" for="password_confirmation">Confirm New Password <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-lock-fill"></i>
                    </span>
                    <input id="password_confirmation" type="password" name="password_confirmation"
                           class="form-control border-start-0 border-end-0 ps-1"
                           placeholder="Re-enter new password" required>
                    <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="toggleProfilePass('password_confirmation', this)" aria-label="Toggle confirm password">
                        <i class="bi bi-eye"></i>
                    </button>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('dashboard') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>Update Password</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    function toggleProfilePass(inputId, btn) {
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
@endpush
