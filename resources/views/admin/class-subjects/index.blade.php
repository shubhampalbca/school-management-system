@extends('layouts.app')
@section('title', 'Subject Assignments')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Subject &amp; Teacher Assignments</h1>
        <p class="text-muted small mb-0">Map subjects and assign teachers to classes and sections per session.</p>
    </div>
    <a href="{{ route('admin.class-subjects.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>New Assignment</span>
    </a>
</div>

<!-- Filter Bar -->
<div class="card mb-4">
    <div class="card-body py-3 px-4">
        <form method="GET" class="row g-2 align-items-center">
            <div class="col-auto">
                <label for="session_filter" class="col-form-label fw-semibold text-muted small d-flex align-items-center gap-1">
                    <i class="bi bi-funnel text-primary"></i> Academic Session:
                </label>
            </div>
            <div class="col-12 col-sm-auto" style="min-width: 220px;">
                <select id="session_filter" name="session" class="form-select form-select-sm" onchange="this.form.submit()">
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" @selected($sessionId == $s->id)>
                            {{ $s->name }}{{ $s->is_active ? ' (Active)' : '' }}
                        </option>
                    @endforeach
                </select>
            </div>
        </form>
    </div>
</div>

<!-- Assignments Table -->
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Class</th>
                    <th>Section</th>
                    <th>Subject</th>
                    <th>Assigned Teacher</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td class="ps-4">
                        <span class="fw-semibold text-dark">{{ $item->schoolClass->name }}</span>
                    </td>
                    <td>
                        @if ($item->section)
                            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-medium">
                                {{ $item->section->name }}
                            </span>
                        @else
                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-1 fw-medium">
                                All sections
                            </span>
                        @endif
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 bg-indigo bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 30px; height: 30px; background-color: #eef2ff;">
                                <i class="bi bi-book"></i>
                            </span>
                            <span class="fw-medium text-dark">{{ $item->subject->name }}</span>
                        </div>
                    </td>
                    <td>
                        @if ($item->teacher)
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle bg-success bg-opacity-10 text-success fw-bold d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                    {{ strtoupper(substr($item->teacher->name, 0, 1)) }}
                                </span>
                                <span class="text-dark">{{ $item->teacher->name }}</span>
                            </div>
                        @else
                            <span class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-3 py-1 fw-medium">
                                Unassigned
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('admin.class-subjects.edit', $item) }}">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.class-subjects.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Remove this assignment?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger d-inline-flex align-items-center gap-1 px-2.5">
                                    <i class="bi bi-trash3"></i>
                                    <span>Remove</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted mb-2">
                            <i class="bi bi-journal-x fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No assignments for this session</h6>
                        <p class="text-muted small mb-3">Assign subjects and teachers to classes for the selected academic session.</p>
                        <a href="{{ route('admin.class-subjects.create') }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-plus-lg me-1"></i> Create Assignment
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
