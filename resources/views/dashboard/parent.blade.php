@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold text-dark mb-1">Welcome, {{ auth()->user()->name }}</h1>
    <p class="text-muted small mb-0">Select a linked student below to view their academic profile and enrollment details.</p>
</div>

<div class="card overflow-hidden" style="max-width: 760px;">
    <div class="card-header d-flex align-items-center gap-2 py-3 px-4">
        <i class="bi bi-people-fill text-primary"></i>
        <span class="fw-bold text-dark">My Children</span>
    </div>

    @if ($children->isNotEmpty())
        <div class="list-group list-group-flush">
            @foreach ($children as $child)
                <div class="list-group-item p-3 px-4 d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3">
                    <div class="d-flex align-items-center gap-3">
                        <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 42px; height: 42px;">
                            {{ strtoupper(substr($child->full_name, 0, 1)) }}
                        </span>
                        <div>
                            <div class="fw-bold text-dark">{{ $child->full_name }}</div>
                            <div class="text-muted small">
                                Admission No: <span class="badge bg-light text-dark border font-monospace">{{ $child->admission_no }}</span>
                            </div>
                        </div>
                    </div>
                    <a class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-3 py-2" href="{{ route('parent.children.show', $child) }}">
                        <i class="bi bi-person-badge"></i>
                        <span>View Profile</span>
                    </a>
                </div>
            @endforeach
        </div>
    @else
        <div class="card-body text-center py-5">
            <div class="text-muted mb-2"><i class="bi bi-person-exclamation fs-1 opacity-50"></i></div>
            <h6 class="fw-semibold text-dark mb-1">No linked students yet</h6>
            <p class="text-muted small mb-0">No students are linked to your account yet. Please contact the school office.</p>
        </div>
    @endif
</div>
@endsection
