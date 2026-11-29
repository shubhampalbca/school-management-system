@extends('layouts.app')
@section('title', $item->exists ? 'Edit Section' : 'New Section')

@section('content')
<div class="mx-auto" style="max-width: 560px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Section' : 'Create Section' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update section details or reassign its class teacher.' : 'Add a new section to an existing class.' }}</p>
        </div>
        <a href="{{ route('admin.sections.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" class="card"
          action="{{ $item->exists ? route('admin.sections.update', $item) : route('admin.sections.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-diagram-3 text-primary"></i>
            <span>Section Details</span>
        </div>

        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="class_id">Class <span class="text-danger">*</span></label>
                <select id="class_id" name="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                    <option value="">Select class</option>
                    @foreach ($classes as $c)
                        <option value="{{ $c->id }}" @selected(old('class_id', $item->class_id) == $c->id)>{{ $c->name }}</option>
                    @endforeach
                </select>
                @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label" for="section_name">Section Name <span class="text-danger">*</span></label>
                <input id="section_name" name="name" class="form-control @error('name') is-invalid @enderror"
                       value="{{ old('name', $item->name) }}" placeholder="e.g. A" required>
                @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-1">
                <label class="form-label" for="class_teacher_id">Class Teacher <span class="text-muted fw-normal">(Optional)</span></label>
                <select id="class_teacher_id" name="class_teacher_id" class="form-select @error('class_teacher_id') is-invalid @enderror">
                    <option value="">— None —</option>
                    @foreach ($teachers as $t)
                        <option value="{{ $t->id }}" @selected(old('class_teacher_id', $item->class_teacher_id) == $t->id)>{{ $t->name }}</option>
                    @endforeach
                </select>
                <div class="form-text small text-muted">Primary homeroom teacher responsible for this section.</div>
                @error('class_teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.sections.index') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $item->exists ? 'Update Section' : 'Save Section' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection
