@extends('layouts.app')
@section('title', $item->exists ? 'Edit Class' : 'New Class')

@section('content')
<div class="mx-auto" style="max-width: 560px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Class' : 'Create Class' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update class name or display sequence.' : 'Add a new class or grade level to the school.' }}</p>
        </div>
        <a href="{{ route('admin.classes.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" class="card"
          action="{{ $item->exists ? route('admin.classes.update', $item) : route('admin.classes.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-building text-primary"></i>
            <span>Class Information</span>
        </div>

        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="class_name">Class Name <span class="text-danger">*</span></label>
                <input id="class_name" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $item->name) }}" placeholder="e.g. Class 5" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-1">
                <label class="form-label" for="sort_order">Sort Order</label>
                <input id="sort_order" type="number" min="0" name="sort_order" class="form-control @error('sort_order') is-invalid @enderror"
                       value="{{ old('sort_order', $item->sort_order ?? 0) }}">
                <div class="form-text small text-muted">Lower numbers appear first in dropdowns and lists.</div>
                @error('sort_order') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.classes.index') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $item->exists ? 'Update Class' : 'Save Class' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
