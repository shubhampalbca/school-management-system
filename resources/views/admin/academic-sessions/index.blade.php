@extends('layouts.app')
@section('title', 'Academic Sessions')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Academic Sessions</h1>
        <p class="text-muted small mb-0">Manage school academic years and set the active session.</p>
    </div>
    <a href="{{ route('admin.academic-sessions.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>New Session</span>
    </a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Session Name</th>
                    <th>Start Date</th>
                    <th>End Date</th>
                    <th>Status</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                <i class="bi bi-calendar-range"></i>
                            </span>
                            <span class="fw-semibold text-dark">{{ $item->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="text-muted small">
                            <i class="bi bi-calendar-event me-1"></i>{{ $item->start_date->format('d M Y') }}
                        </span>
                    </td>
                    <td>
                        <span class="text-muted small">
                            <i class="bi bi-calendar-check me-1"></i>{{ $item->end_date->format('d M Y') }}
                        </span>
                    </td>
                    <td>
                        @if ($item->is_active)
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1 fw-semibold">
                                <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem; vertical-align: middle;"></i> Active
                            </span>
                        @else
                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-1 fw-medium">
                                Inactive
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('admin.academic-sessions.edit', $item) }}">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.academic-sessions.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this session?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger d-inline-flex align-items-center gap-1 px-2.5">
                                    <i class="bi bi-trash3"></i>
                                    <span>Delete</span>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <div class="text-muted mb-2">
                            <i class="bi bi-calendar-x fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No academic sessions yet</h6>
                        <p class="text-muted small mb-3">Create your first academic session to organize classes and admissions.</p>
                        <a href="{{ route('admin.academic-sessions.create') }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-plus-lg me-1"></i> Create Session
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
