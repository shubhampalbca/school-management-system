@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<!-- Top Welcome & Active Session Header -->
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Welcome back, {{ auth()->user()->name }}</h1>
        <p class="text-muted small mb-0">Here’s an overview of your school’s academic records and recent activity.</p>
    </div>
    <div>
        @if ($session)
            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 fw-semibold">
                <i class="bi bi-calendar-check-fill me-1"></i> Active Session: {{ $session->name }}
            </span>
        @else
            <a href="{{ route('admin.academic-sessions.create') }}" class="btn btn-sm btn-warning d-inline-flex align-items-center gap-2 px-3 py-2 fw-semibold">
                <i class="bi bi-exclamation-triangle-fill"></i>
                <span>No Active Session — Create One</span>
            </a>
        @endif
    </div>
</div>

<!-- KPI Stat Cards -->
@php
    $statStyles = [
        ['bi-mortarboard-fill', '#4f46e5', '#eef2ff'],
        ['bi-person-workspace', '#0ea5e9', '#e0f2fe'],
        ['bi-people-fill', '#10b981', '#d1fae5'],
        ['bi-building', '#f59e0b', '#fef3c7'],
        ['bi-diagram-3-fill', '#8b5cf6', '#ede9fe'],
        ['bi-book-fill', '#ec4899', '#fce7f3'],
    ];
@endphp
<div class="row g-3 mb-4">
    @foreach ($stats as $label => $value)
        @php
            [$icon, $color, $bg] = $statStyles[$loop->index % count($statStyles)];
        @endphp
        <div class="col-6 col-md-4 col-xl-2">
            <div class="card stat-card h-100">
                <div class="card-body p-3 d-flex flex-column justify-content-between">
                    <div class="d-flex align-items-center justify-content-between mb-3">
                        <span class="rounded-3 d-inline-flex align-items-center justify-content-center"
                              style="width: 38px; height: 38px; background-color: {{ $bg }}; color: {{ $color }};">
                            <i class="bi {{ $icon }} fs-5"></i>
                        </span>
                    </div>
                    <div>
                        <div class="h3 fw-bold text-dark mb-0">{{ $value }}</div>
                        <div class="text-muted small fw-medium mt-1">{{ $label }}</div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
</div>

<!-- Recently Added Students -->
<div class="card overflow-hidden">
    <div class="card-header d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-2 py-3 px-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-clock-history text-primary"></i>
            <span class="fw-bold text-dark">Recently Added Students</span>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light border px-3">View All</a>
            <a href="{{ route('admin.students.create') }}" class="btn btn-sm btn-primary d-inline-flex align-items-center gap-1 px-3">
                <i class="bi bi-plus-lg"></i>
                <span>New Admission</span>
            </a>
        </div>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Adm. No</th>
                    <th>Student Name</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($recentStudents as $s)
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-light text-dark border font-monospace px-2.5 py-1">
                            {{ $s->admission_no }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.8rem;">
                                {{ strtoupper(substr($s->full_name, 0, 1)) }}
                            </span>
                            <span class="fw-semibold text-dark">{{ $s->full_name }}</span>
                        </div>
                    </td>
                    <td>
                        @if ($s->status === 'active')
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1 fw-semibold">
                                <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem; vertical-align: middle;"></i> Active
                            </span>
                        @else
                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-1 fw-medium">
                                {{ ucfirst($s->status) }}
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a href="{{ route('admin.students.show', $s) }}" class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5">
                            <i class="bi bi-eye"></i>
                            <span>View</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="4" class="text-center py-5">
                        <div class="text-muted mb-2"><i class="bi bi-mortarboard fs-2 opacity-50"></i></div>
                        <div class="fw-semibold text-dark small mb-1">No students admitted yet</div>
                        <p class="text-muted small mb-0">Click "New Admission" above to enroll your first student.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection