@extends('layouts.app')
@section('title', 'My Students')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h4 fw-bold text-dark mb-0">My Students</h1>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-semibold">
                <i class="bi bi-calendar-range me-1"></i>{{ $session?->name ?? 'No active session' }}
            </span>
        </div>
        <p class="text-muted small mb-0">View students enrolled in your assigned classes and sections.</p>
    </div>
    <a href="{{ route('dashboard') }}" class="btn btn-light border d-inline-flex align-items-center gap-2 px-3">
        <i class="bi bi-arrow-left"></i>
        <span>Dashboard</span>
    </a>
</div>

<!-- Search Filter Bar -->
<div class="card mb-4">
    <div class="card-body py-3 px-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-5 col-lg-4">
                <div class="input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input name="q" value="{{ $q }}" class="form-control border-start-0 ps-0" placeholder="Search admission no. or name...">
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">Search</button>
                @if (!empty($q))
                    <a href="{{ route('teacher.students.index') }}" class="btn btn-light border px-3">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Students Table -->
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Adm. No</th>
                    <th>Student Name</th>
                    <th>Class &amp; Section</th>
                    <th>Roll No.</th>
                    <th class="text-end pe-4">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($students as $s)
                @php($en = $s->enrollments->first())
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-light text-dark border font-monospace px-2.5 py-1">
                            {{ $s->admission_no }}
                        </span>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.82rem;">
                                {{ strtoupper(substr($s->full_name, 0, 1)) }}
                            </span>
                            <div>
                                <a href="{{ route('teacher.students.show', $s) }}" class="fw-semibold text-dark text-decoration-none">
                                    {{ $s->full_name }}
                                </a>
                            </div>
                        </div>
                    </td>
                    <td>
                        @if ($en)
                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 fw-semibold">
                                {{ $en->schoolClass->name }} – {{ $en->section->name }}
                            </span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($en?->roll_number)
                            <span class="fw-semibold text-dark">#{{ $en->roll_number }}</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('teacher.students.show', $s) }}">
                            <i class="bi bi-eye"></i>
                            <span>View Profile</span>
                        </a>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted mb-2">
                            <i class="bi bi-mortarboard fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No students found</h6>
                        <p class="text-muted small mb-0">No students are currently assigned to your classes for this session.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($students->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $students->links() }}
    </div>
@endif
@endsection
