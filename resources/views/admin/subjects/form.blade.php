@extends('layouts.app')
@section('title', $item->exists ? 'Edit Subject' : 'New Subject')

@section('content')
<div class="mx-auto" style="max-width: 560px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Subject' : 'Create Subject' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update the subject title or course code.' : 'Add a new academic subject to the curriculum.' }}</p>
        </div>
        <a href="{{ route('admin.subjects.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" class="card"
          action="{{ $item->exists ? route('admin.subjects.update', $item) : route('admin.subjects.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-book text-primary"></i>
            <span>Subject Details</span>
        </div>

        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="subject_name">Subject Name <span class="text-danger">*</span></label>
                <input id="subject_name" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $item->name) }}" placeholder="e.g. Mathematics" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-1">
                <label class="form-label" for="subject_code">Subject Code <span class="text-danger">*</span></label>
                <input id="subject_code" name="code" class="form-control font-monospace text-uppercase @error('code') is-invalid @enderror"
                       value="{{ old('code', $item->code) }}" placeholder="e.g. MATH" required>
                <div class="form-text small text-muted">Short unique identifier used in timetables and report cards.</div>
                @error('code') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $item->exists ? 'Update Subject' : 'Save Subject' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
