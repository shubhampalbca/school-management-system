@extends('layouts.app')
@section('title', $item->exists ? 'Edit Session' : 'New Session')

@section('content')
<div class="mx-auto" style="max-width: 620px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Academic Session' : 'Create Academic Session' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update the session timeline or active status.' : 'Set up a new academic year for the school.' }}</p>
        </div>
        <a href="{{ route('admin.academic-sessions.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" class="card"
          action="{{ $item->exists ? route('admin.academic-sessions.update', $item) : route('admin.academic-sessions.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-calendar-range text-primary"></i>
            <span>Session Details</span>
        </div>

        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="session_name">Session Name <span class="text-danger">*</span></label>
                <input id="session_name" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $item->name) }}" placeholder="e.g. 2026-27" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label" for="start_date">Start Date <span class="text-danger">*</span></label>
                    <input id="start_date" type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror"
                           value="{{ old('start_date', $item->start_date?->format('Y-m-d')) }}" required>
                    @error('start_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="end_date">End Date <span class="text-danger">*</span></label>
                    <input id="end_date" type="date" name="end_date" class="form-control @error('end_date') is-invalid @enderror"
                           value="{{ old('end_date', $item->end_date?->format('Y-m-d')) }}" required>
                    @error('end_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="p-3 rounded-3 bg-light border d-flex align-items-start gap-3">
                <div class="form-check form-switch m-0 pt-1">
                    <input class="form-check-input" type="checkbox" role="switch" name="is_active" id="is_active" value="1"
                           style="width: 2.5em; height: 1.25em;" @checked(old('is_active', $item->is_active))>
                </div>
                <div>
                    <label class="form-check-label fw-semibold text-dark d-block" for="is_active" style="cursor: pointer;">
                        Set as Active Session
                    </label>
                    <span class="text-muted small">Enabling this will automatically mark all other sessions as inactive.</span>
                </div>
            </div>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.academic-sessions.index') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $item->exists ? 'Update Session' : 'Save Session' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
