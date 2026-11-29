@extends('layouts.app')
@section('title', $item->exists ? 'Edit Assignment' : 'New Assignment')

@section('content')
<div class="mx-auto" style="max-width: 680px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Subject Assignment' : 'New Subject Assignment' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Modify the class, section, subject, or assigned teacher.' : 'Link a subject and teacher to a class for a session.' }}</p>
        </div>
        <a href="{{ route('admin.class-subjects.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" class="card"
          action="{{ $item->exists ? route('admin.class-subjects.update', $item) : route('admin.class-subjects.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-journal-check text-primary"></i>
            <span>Assignment Details</span>
        </div>

        <div class="card-body p-4">
            <div class="mb-3">
                <label class="form-label" for="academic_session_id">Academic Session <span class="text-danger">*</span></label>
                <select id="academic_session_id" name="academic_session_id" class="form-select @error('academic_session_id') is-invalid @enderror" required>
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" @selected(old('academic_session_id', $item->academic_session_id ?? ($s->is_active ? $s->id : null)) == $s->id)>
                            {{ $s->name }}{{ $s->is_active ? ' (Active)' : '' }}
                        </option>
                    @endforeach
                </select>
                @error('academic_session_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="class_id">Class <span class="text-danger">*</span></label>
                    <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                        <option value="">Select class</option>
                        @foreach ($classes as $c)
                            <option value="{{ $c->id }}" @selected(old('class_id', $item->class_id) == $c->id)>{{ $c->name }}</option>
                        @endforeach
                    </select>
                    @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="section_id">Section</label>
                    <select name="section_id" id="section_id" class="form-select @error('section_id') is-invalid @enderror">
                        <option value="">All sections</option>
                        @foreach ($sections as $sec)
                            <option value="{{ $sec->id }}" data-class="{{ $sec->class_id }}" @selected(old('section_id', $item->section_id) == $sec->id)>{{ $sec->name }}</option>
                        @endforeach
                    </select>
                    <div class="form-text small text-muted">Leave blank to apply to all sections.</div>
                    @error('section_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="subject_id">Subject <span class="text-danger">*</span></label>
                    <select id="subject_id" name="subject_id" class="form-select @error('subject_id') is-invalid @enderror" required>
                        <option value="">Select subject</option>
                        @foreach ($subjects as $sub)
                            <option value="{{ $sub->id }}" @selected(old('subject_id', $item->subject_id) == $sub->id)>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                    @error('subject_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="teacher_id">Teacher</label>
                    <select id="teacher_id" name="teacher_id" class="form-select @error('teacher_id') is-invalid @enderror">
                        <option value="">— Unassigned —</option>
                        @foreach ($teachers as $t)
                            <option value="{{ $t->id }}" @selected(old('teacher_id', $item->teacher_id) == $t->id)>{{ $t->name }}</option>
                        @endforeach
                    </select>
                    <div class="form-text small text-muted">Optional — can be assigned later.</div>
                    @error('teacher_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.class-subjects.index') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $item->exists ? 'Update Assignment' : 'Save Assignment' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    // Show only the sections that belong to the chosen class.
    const classSelect = document.getElementById('class_id');
    const sectionSelect = document.getElementById('section_id');
    function filterSections() {
        Array.from(sectionSelect.options).forEach(function (opt) {
            if (!opt.dataset.class) { return; }
            const show = opt.dataset.class === classSelect.value;
            opt.hidden = !show;
            opt.disabled = !show;
            if (!show && opt.selected) { sectionSelect.value = ''; }
        });
    }
    classSelect.addEventListener('change', filterSections);
    filterSections();
</script>
@endpush
