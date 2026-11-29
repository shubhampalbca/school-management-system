@extends('layouts.app')
@section('title', 'Classes')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Classes</h1>
        <p class="text-muted small mb-0">Manage school grades, standards, and their display order.</p>
    </div>
    <a href="{{ route('admin.classes.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>New Class</span>
    </a>
</div>

<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Class Name</th>
                    <th>Sort Order</th>
                    <th>Sections</th>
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
                            <span class="fw-semibold text-dark">{{ $item->name }}</span>
                        </div>
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-light text-dark border px-3 py-1 fw-medium">
                            #{{ $item->sort_order }}
                        </span>
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 fw-semibold">
                            <i class="bi bi-diagram-3 me-1"></i>{{ $item->sections_count }} {{ Str::plural('Section', $item->sections_count) }}
                        </span>
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('admin.classes.edit', $item) }}">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.classes.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this class?')">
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
                            <i class="bi bi-building-x fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No classes added yet</h6>
                        <p class="text-muted small mb-3">Create classes like Grade 1, Class 5, or Class 10 to get started.</p>
                        <a href="{{ route('admin.classes.create') }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-plus-lg me-1"></i> Create Class
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
