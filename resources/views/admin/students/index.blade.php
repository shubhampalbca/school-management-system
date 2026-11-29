@extends('layouts.app')
@section('title', 'Students')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <div class="d-flex align-items-center gap-2 mb-1">
            <h1 class="h4 fw-bold text-dark mb-0">Students</h1>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-semibold">
                <i class="bi bi-calendar-range me-1"></i>{{ $session?->name ?? 'No active session' }}
            </span>
        </div>
        <p class="text-muted small mb-0">View enrolled students, filter by class or status, and manage admissions.</p>
    </div>
    <a href="{{ route('admin.students.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-person-plus-fill"></i>
        <span>New Admission</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body py-3 px-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-12 col-md-3">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search"></i>
                    </span>
                    <input name="q" value="{{ $filters['q'] ?? '' }}" class="form-control border-start-0 ps-0" placeholder="Admission no. or name...">
                </div>
            </div>
            <div class="col-6 col-md-2">
                <select name="class_id" class="form-select form-select-sm">
                    <option value="">All classes</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected(($filters['class_id'] ?? '') == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="section_id" class="form-select form-select-sm">
                    <option value="">All sections</option>
                    @foreach ($sections as $sec)
                        <option value="{{ $sec->id }}" @selected(($filters['section_id'] ?? '') == $sec->id)>{{ $sec->schoolClass->name }} {{ $sec->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-2">
                <select name="status" class="form-select form-select-sm">
                    <option value="">All statuses</option>
                    @foreach (\App\Models\Student::STATUSES as $st)
                        <option value="{{ $st }}" @selected(($filters['status'] ?? '') === $st)>{{ ucfirst($st) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-6 col-md-auto d-flex gap-2">
                <button type="submit" class="btn btn-sm btn-primary px-3 d-inline-flex align-items-center gap-1">
                    <i class="bi bi-funnel"></i> Filter
                </button>
                <a href="{{ route('admin.students.index') }}" class="btn btn-sm btn-light border px-3">Reset</a>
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
                    <th>Student</th>
                    <th>Class &amp; Section</th>
                    <th>Roll No.</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($students as $student)
                @php($enrollment = $student->enrollments->first())
                <tr>
                    <td class="ps-4">
                        <span class="badge bg-light text-dark border font-monospace px-2.5 py-1">
                            {{ $student->admission_no }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('admin.students.show', $student) }}" class="fw-semibold text-dark text-decoration-none">
                            {{ $student->full_name }}
                        </a>
                    </td>
                    <td>
                        @if ($enrollment)
                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 fw-semibold">
                                {{ $enrollment->schoolClass->name }} – {{ $enrollment->section->name }}
                            </span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        @if ($enrollment?->roll_number)
                            <span class="fw-semibold text-dark">#{{ $enrollment->roll_number }}</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-{{ $student->status === 'active' ? 'success' : 'secondary' }} bg-opacity-10 text-{{ $student->status === 'active' ? 'success' : 'secondary' }} border px-2 py-1">
                            {{ ucfirst($student->status) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('admin.students.edit', $student) }}">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.students.destroy', $student) }}" class="d-inline" onsubmit="return confirm('Archive this student?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger d-inline-flex align-items-center gap-1 px-2.5">
                                    <i class="bi bi-archive"></i>
                                    <span>Archive</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted mb-2">
                            <i class="bi bi-mortarboard fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No students found</h6>
                        <p class="text-muted small mb-3">Try changing your filters or add a new admission.</p>
                        <a href="{{ route('admin.students.create') }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-person-plus-fill me-1"></i> New Admission
                        </a>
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
