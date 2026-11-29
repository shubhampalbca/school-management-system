@extends('layouts.app')
@section('title', 'Parents')

@section('content')
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Parents / Guardians</h1>
        <p class="text-muted small mb-0">Manage guardian contact records, linked students, and parent portal access.</p>
    </div>
    <a href="{{ route('admin.guardians.create') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-plus-lg"></i>
        <span>New Parent</span>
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
                    <input name="q" value="{{ $q }}" class="form-control border-start-0 ps-0" placeholder="Search by name or phone...">
                </div>
            </div>
            <div class="col-auto d-flex gap-2">
                <button type="submit" class="btn btn-primary px-3">Search</button>
                @if (!empty($q))
                    <a href="{{ route('admin.guardians.index') }}" class="btn btn-light border px-3">Clear</a>
                @endif
            </div>
        </form>
    </div>
</div>

<!-- Guardians Table -->
<div class="card overflow-hidden">
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Parent / Guardian</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Students</th>
                    <th>Portal Login</th>
                    <th class="text-end pe-4">Actions</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($items as $item)
                <tr>
                    <td class="ps-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 34px; height: 34px; font-size: 0.82rem;">
                                {{ strtoupper(substr($item->name, 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-semibold text-dark">{{ $item->name }}</div>
                                @if ($item->occupation)
                                    <div class="text-muted" style="font-size: 0.76rem;">{{ $item->occupation }}</div>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td>
                        <span class="text-dark small">
                            <i class="bi bi-telephone text-muted me-1"></i>{{ $item->phone }}
                        </span>
                    </td>
                    <td>
                        @if ($item->email)
                            <span class="text-muted small">{{ $item->email }}</span>
                        @else
                            <span class="text-muted small">—</span>
                        @endif
                    </td>
                    <td>
                        <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 fw-semibold">
                            <i class="bi bi-mortarboard me-1"></i>{{ $item->students_count }} {{ Str::plural('Student',$item->students_count) }}
                        </span>
                    </td>
                    <td>
                        @if ($item->user_id)
                            <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1 fw-semibold">
                                <i class="bi bi-check-circle-fill me-1"></i> Active
                            </span>
                        @else
                            <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-1 fw-medium">
                                No Login
                            </span>
                        @endif
                    </td>
                    <td class="text-end pe-4">
                        <div class="d-inline-flex align-items-center gap-2">
                            <a class="btn btn-sm btn-light border text-primary d-inline-flex align-items-center gap-1 px-2.5" href="{{ route('admin.guardians.edit', $item) }}">
                                <i class="bi bi-pencil-square"></i>
                                <span>Edit</span>
                            </a>
                            <form method="POST" action="{{ route('admin.guardians.destroy', $item) }}" class="d-inline" onsubmit="return confirm('Delete this parent?')">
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
                    <td colspan="6" class="text-center py-5">
                        <div class="text-muted mb-2">
                            <i class="bi bi-people fs-1 opacity-50"></i>
                        </div>
                        <h6 class="fw-semibold text-dark mb-1">No parents or guardians found</h6>
                        <p class="text-muted small mb-3">Try adjusting your search or add a new parent record.</p>
                        <a href="{{ route('admin.guardians.create') }}" class="btn btn-sm btn-primary px-3">
                            <i class="bi bi-plus-lg me-1"></i> Add Parent
                        </a>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>

@if ($items->hasPages())
    <div class="mt-4 d-flex justify-content-end">
        {{ $items->links() }}
    </div>
@endif
@endsection
