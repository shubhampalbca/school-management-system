@extends('layouts.app')
@section('title', $item->exists ? 'Edit Student' : 'New Admission')

@section('content')
<div class="mx-auto" style="max-width: 940px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Student Profile' : 'New Student Admission' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update personal information and current class placement.' : 'Complete student details, class assignment, and guardian information.' }}</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" enctype="multipart/form-data"
          action="{{ $item->exists ? route('admin.students.update', $item) : route('admin.students.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <!-- Section 1: Student Details -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-person-badge text-primary"></i>
                <span>Student Details</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label" for="admission_no">Admission No. <span class="text-danger">*</span></label>
                        <input id="admission_no" name="admission_no" class="form-control @error('admission_no') is-invalid @enderror"
                               value="{{ old('admission_no', $item->admission_no) }}" placeholder="e.g. ADM-2026-001" required>
                        @error('admission_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="first_name">First Name <span class="text-danger">*</span></label>
                        <input id="first_name" name="first_name" class="form-control @error('first_name') is-invalid @enderror"
                               value="{{ old('first_name', $item->first_name) }}" required>
                        @error('first_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="last_name">Last Name</label>
                        <input id="last_name" name="last_name" class="form-control @error('last_name') is-invalid @enderror"
                               value="{{ old('last_name', $item->last_name) }}">
                        @error('last_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label" for="gender">Gender <span class="text-danger">*</span></label>
                        <select id="gender" name="gender" class="form-select @error('gender') is-invalid @enderror" required>
                            <option value="">Select</option>
                            @foreach (\App\Models\Student::GENDERS as $g)
                                <option value="{{ $g }}" @selected(old('gender', $item->gender) === $g)>{{ ucfirst($g) }}</option>
                            @endforeach
                        </select>
                        @error('gender') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="date_of_birth">Date of Birth <span class="text-danger">*</span></label>
                        <input id="date_of_birth" type="date" name="date_of_birth" class="form-control @error('date_of_birth') is-invalid @enderror"
                               value="{{ old('date_of_birth', $item->date_of_birth?->format('Y-m-d')) }}" required>
                        @error('date_of_birth') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="admission_date">Admission Date <span class="text-danger">*</span></label>
                        <input id="admission_date" type="date" name="admission_date" class="form-control @error('admission_date') is-invalid @enderror"
                               value="{{ old('admission_date', $item->admission_date?->format('Y-m-d') ?? now()->format('Y-m-d')) }}" required>
                        @error('admission_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="status">Status <span class="text-danger">*</span></label>
                        <select id="status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (\App\Models\Student::STATUSES as $st)
                                <option value="{{ $st }}" @selected(old('status', $item->status ?? 'active') === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-4">
                        <label class="form-label" for="phone">Phone</label>
                        <input id="phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $item->phone) }}" placeholder="Optional contact number">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="email">Email</label>
                        <input id="email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $item->email) }}" placeholder="student@example.com">
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-4">
                        <label class="form-label" for="photo">Photo <span class="text-muted fw-normal">(JPG/PNG, max 2 MB)</span></label>
                        <input id="photo" type="file" name="photo" class="form-control @error('photo') is-invalid @enderror" accept=".jpg,.jpeg,.png">
                        @error('photo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-12">
                        <label class="form-label" for="address">Residential Address</label>
                        <input id="address" name="address" class="form-control @error('address') is-invalid @enderror"
                               value="{{ old('address', $item->address) }}" placeholder="Street address, city, postal code">
                        @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Section 2: Class Placement -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-building text-primary"></i>
                <span>Class Placement</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label" for="academic_session_id">Session <span class="text-danger">*</span></label>
                        <select id="academic_session_id" name="academic_session_id" class="form-select @error('academic_session_id') is-invalid @enderror" required>
                            @foreach ($sessions as $s)
                                <option value="{{ $s->id }}" @selected(old('academic_session_id', $enrollment?->academic_session_id ?? $currentSession?->id) == $s->id)>
                                    {{ $s->name }}{{ $s->is_active ? ' (Active)' : '' }}
                                </option>
                            @endforeach
                        </select>
                        @error('academic_session_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="class_id">Class <span class="text-danger">*</span></label>
                        <select name="class_id" id="class_id" class="form-select @error('class_id') is-invalid @enderror" required>
                            <option value="">Select class</option>
                            @foreach ($classes as $c)
                                <option value="{{ $c->id }}" @selected(old('class_id', $enrollment?->class_id) == $c->id)>{{ $c->name }}</option>
                            @endforeach
                        </select>
                        @error('class_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="section_id">Section <span class="text-danger">*</span></label>
                        <select name="section_id" id="section_id" class="form-select @error('section_id') is-invalid @enderror" required>
                            <option value="">Select section</option>
                            @foreach ($sections as $sec)
                                <option value="{{ $sec->id }}" data-class="{{ $sec->class_id }}" @selected(old('section_id', $enrollment?->section_id) == $sec->id)>{{ $sec->name }}</option>
                            @endforeach
                        </select>
                        @error('section_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                    <div class="col-md-3">
                        <label class="form-label" for="roll_number">Roll Number</label>
                        <input id="roll_number" type="number" min="1" name="roll_number" class="form-control @error('roll_number') is-invalid @enderror"
                               value="{{ old('roll_number', $enrollment?->roll_number) }}" placeholder="e.g. 12">
                        @error('roll_number') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        @unless ($item->exists)
            <!-- Section 3: Parent / Guardian -->
            <div class="card mb-4">
                <div class="card-header d-flex align-items-center gap-2 py-3">
                    <i class="bi bi-people text-primary"></i>
                    <span>Parent / Guardian</span>
                </div>
                <div class="card-body p-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="guardian_id">Link Existing Parent</label>
                            <select name="guardian_id" id="guardian_id" class="form-select @error('guardian_id') is-invalid @enderror">
                                <option value="">— Create a new parent below —</option>
                                @foreach ($guardians as $guardian)
                                    <option value="{{ $guardian->id }}" @selected(old('guardian_id') == $guardian->id)>
                                        {{ $guardian->name }}{{ $guardian->phone ? ' ('.$guardian->phone.')' : '' }}
                                    </option>
                                @endforeach
                            </select>
                            @error('guardian_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="relationship">Relationship <span class="text-danger">*</span></label>
                            <select name="relationship" id="relationship" class="form-select @error('relationship') is-invalid @enderror" required>
                                @foreach (['father', 'mother', 'guardian', 'other'] as $relationship)
                                    <option value="{{ $relationship }}" @selected(old('relationship') === $relationship)>{{ ucfirst($relationship) }}</option>
                                @endforeach
                            </select>
                            @error('relationship') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="guardian_name">New Parent Name</label>
                            <input id="guardian_name" name="guardian_name" class="form-control @error('guardian_name') is-invalid @enderror" value="{{ old('guardian_name') }}">
                            @error('guardian_name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="guardian_phone">New Parent Phone</label>
                            <input id="guardian_phone" name="guardian_phone" class="form-control @error('guardian_phone') is-invalid @enderror" value="{{ old('guardian_phone') }}">
                            @error('guardian_phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-4">
                            <label class="form-label" for="guardian_email">New Parent Email</label>
                            <input id="guardian_email" type="email" name="guardian_email" class="form-control @error('guardian_email') is-invalid @enderror" value="{{ old('guardian_email') }}">
                            @error('guardian_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mb-4">
                <div class="card-header d-flex align-items-center gap-2 py-3">
                    <i class="bi bi-shield-lock text-primary"></i>
                    <span>Student Portal Login (Optional)</span>
                </div>
                <div class="card-body p-4">
                    <div class="form-check form-switch mb-3">
                        <input class="form-check-input" type="checkbox" name="create_login" id="create_login" value="1" @checked(old('create_login'))>
                        <label class="form-check-label" for="create_login">Create a login for this student</label>
                    </div>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label" for="login_email">Login Email</label>
                            <input id="login_email" type="email" name="login_email" class="form-control @error('login_email') is-invalid @enderror" value="{{ old('login_email') }}">
                            @error('login_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                        <div class="col-md-6">
                            <label class="form-label" for="login_password">Login Password</label>
                            <input id="login_password" type="password" name="login_password" class="form-control @error('login_password') is-invalid @enderror" minlength="8" autocomplete="new-password">
                            @error('login_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                        </div>
                    </div>
                </div>
            </div>
        @endunless

        <div class="d-flex justify-content-end gap-2 mb-4">
            <a href="{{ route('admin.students.index') }}" class="btn btn-light border">Cancel</a>
            <button type="submit" class="btn btn-primary">{{ $item->exists ? 'Save Changes' : 'Admit Student' }}</button>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
    const classSelect = document.getElementById('class_id');
    const sectionSelect = document.getElementById('section_id');

    function filterSections() {
        Array.from(sectionSelect.options).forEach((option) => {
            if (!option.dataset.class) return;
            const belongsToClass = option.dataset.class === classSelect.value;
            option.hidden = !belongsToClass;
            option.disabled = !belongsToClass;
            if (!belongsToClass && option.selected) sectionSelect.value = '';
        });
    }

    classSelect.addEventListener('change', filterSections);
    filterSections();
</script>
@endpush
