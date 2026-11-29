@extends('layouts.guest')
@section('title', 'Sign in to your account')

@section('content')
<form method="POST" action="{{ route('login.store') }}">
    @csrf

    <div class="mb-3">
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

    <div class="mb-3">
        <div class="d-flex justify-content-between align-items-center mb-1">
            <label class="form-label fw-semibold small text-dark mb-0" for="password">Password</label>
            <a href="{{ route('password.request') }}" class="text-decoration-none small fw-medium" style="color: #4f46e5;">
                Forgot password?
            </a>
        </div>
        <div class="input-group">
            <span class="input-group-text bg-light border-end-0 text-muted">
                <i class="bi bi-lock"></i>
            </span>
            <input id="password" type="password" name="password"
                   class="form-control border-start-0 border-end-0 ps-1 @error('password') is-invalid @enderror"
                   placeholder="••••••••" required>
            <button class="btn btn-light border border-start-0 text-muted" type="button" onclick="togglePasswordVisibility('password', this)" aria-label="Toggle password visibility">
                <i class="bi bi-eye"></i>
            </button>
        </div>
    </div>

    <div class="form-check mb-4">
        <input class="form-check-input" type="checkbox" name="remember" id="remember" value="1" @checked(old('remember'))>
        <label class="form-check-label small text-muted" for="remember">Keep me signed in</label>
    </div>

    <button type="submit" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 shadow-sm">
        <span>Sign in</span>
        <i class="bi bi-arrow-right"></i>
    </button>
</form>

<script>
    function togglePasswordVisibility(inputId, btn) {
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
