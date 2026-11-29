@extends('layouts.app')
@section('title', 'Sections')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Sections</h1>
        <p class="text-muted small mb-0">Organize class divisions and assign dedicated class teachers.</p>
    </div>
    <a href="{{ route('admin.sections.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>New Section</span>
    </a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Class</th>
                    <th>Section</th>
                    <th>Class Teacher</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 bg-primary bg-opacity-10 text-primary d-inline-flex align-items-center justify-content-center" style="width: 34px; height: 34px;">
                                <i class="bi bi-building"></i>
                            </span>
                            <span class="fw-semibold text-dark">{{ $item->schoolClass->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-semibold">
                            <i class="bi bi-diagram-3 me-1"></i>Section {{ $item->name }}
                        </span>
                    </td>
                    <td>
                        @if ($item->classTeacher)
                            <div class="d-flex align-items-center gap-2">
                                <span class="rounded-circle bg-success bg-opacity-10 text-success fw-bold d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; font-size: 0.75rem;">
                                    {{ strtoupper(substr($item->classTeacher->name, 0, 1)) }}
                                </span>
                                <span class="text-dark">{{ $item->classTeacher->name }}</span>
                            </div>
                        @else
                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-1 fw-medium">
                                Unassigned
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('admin.sections.edit', $item) }}">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.sections.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this section?')">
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
                    <td colspan="4" class="text-center py-5">
                        <div class="text-muted mb-2">
                            <i class="bi bi-diagram-3 fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No sections created yet</h6>
                        <p class="text-muted small mb-3">Create sections like A, B, or C under your classes to group students.</p>
                        <a href="{{ route('admin.sections.create') }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-plus-lg me-1"></i> Create Section
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
