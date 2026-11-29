@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold text-dark mb-1">Welcome, {{ auth()->user()->name }}</h1>
    <p class="text-muted small mb-0">Access your student record, class placement, and guardian information.</p>
</div>

<div style="max-width: 560px;">
    @if ($student)
        <div class="card">
            <div class="card-body p-4">
                <div class="d-flex align-items-center gap-3 mb-4">
                    <div class="rounded-3 bg-primary bg-opacity-10 text-primary d-flex align-items-center justify-content-center" style="width: 52px; height: 52px;">
                        <i class="bi bi-mortarboard-fill fs-3"></i>
                    </div>
                    <div>
                        <div class="text-muted small">Admission Number</div>
                        <div class="h5 fw-bold text-dark font-monospace mb-0">{{ $student->admission_no }}</div>
                    </div>
                </div>
                <a href="{{ route('student.profile') }}" class="btn btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-2 py-2">
                    <i class="bi bi-person-badge"></i>
                    <span>View My Profile</span>
                </a>
            </div>
        </div>
    @else
        <div class="card border-warning border-opacity-50">
            <div class="card-body p-4 d-flex align-items-start gap-3">
                <i class="bi bi-exclamation-triangle-fill text-warning fs-4"></i>
                <div>
                    <h6 class="fw-bold text-dark mb-1">Account Not Linked</h6>
                    <p class="text-muted small mb-0">Your account is not linked to a student record yet. Please contact the school office.</p>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
