@extends('layouts.app')
@section('title', $item->exists ? 'Edit Teacher' : 'New Teacher')

@section('content')
<div class="mx-auto" style="max-width: 780px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Teacher Profile' : 'Add New Teacher' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update faculty details, qualification, or login credentials.' : 'Create a faculty profile with portal login access.' }}</p>
        </div>
        <a href="{{ route('admin.teachers.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST"
          action="{{ $item->exists ? route('admin.teachers.update', $item) : route('admin.teachers.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <!-- Card 1: Personal & Professional Details -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-person-workspace text-primary"></i>
                <span>Faculty Information</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="teacher_name">Full Name <span class="text-danger">*</span></label>
                        <input id="teacher_name" name="name" class="form-control @error('name') is-invalid @enderror"
                               value="{{ old('name', $item->name) }}" placeholder="e.g. Priya Verma" required>
                        @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="employee_no">Employee No. <span class="text-danger">*</span></label>
                        <input id="employee_no" name="employee_no" class="form-control font-monospace @error('employee_no') is-invalid @enderror"
                               value="{{ old('employee_no', $item->employee_no) }}" placeholder="e.g. EMP-101" required>
                        @error('employee_no') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="teacher_phone">Phone Number</label>
                        <input id="teacher_phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                               value="{{ old('phone', $item->phone) }}" placeholder="e.g. +91 98765 43210">
                        @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="joining_date">Joining Date <span class="text-danger">*</span></label>
                        <input id="joining_date" type="date" name="joining_date" class="form-control @error('joining_date') is-invalid @enderror"
                               value="{{ old('joining_date', $item->joining_date?->format('Y-m-d')) }}" required>
                        @error('joining_date') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="designation">Designation</label>
                        <input id="designation" name="designation" class="form-control @error('designation') is-invalid @enderror"
                               value="{{ old('designation', $item->designation) }}" placeholder="e.g. Senior Mathematics Teacher">
                        @error('designation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="qualification">Qualification</label>
                        <input id="qualification" name="qualification" class="form-control @error('qualification') is-invalid @enderror"
                               value="{{ old('qualification', $item->qualification) }}" placeholder="e.g. M.Sc., B.Ed.">
                        @error('qualification') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Portal Access & Status -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2 py-3">
                <i class="bi bi-shield-lock text-primary"></i>
                <span>Portal Access &amp; Status</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label" for="teacher_email">Login Email <span class="text-danger">*</span></label>
                        <input id="teacher_email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                               value="{{ old('email', $item->email) }}" placeholder="teacher@school.edu" required>
                        @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="teacher_password">
                            Password
                            @if ($item->exists)
                                <span class="text-muted fw-normal small">(Leave blank to keep current)</span>
                            @else
                                <span class="text-danger">*</span>
                            @endif
                        </label>
                        <input id="teacher_password" type="password" name="password" class="form-control @error('password') is-invalid @enderror"
                               minlength="8" autocomplete="new-password" placeholder="Min. 8 characters" {{ $item->exists ? '' : 'required' }}>
                        @error('password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label" for="teacher_status">Employment Status <span class="text-danger">*</span></label>
                        <select id="teacher_status" name="status" class="form-select @error('status') is-invalid @enderror" required>
                            @foreach (\App\Models\Teacher::STATUSES as $st)
                                <option value="{{ $st }}" @selected(old('status', $item->status ?? 'active') === $st)>{{ ucfirst($st) }}</option>
                            @endforeach
                        </select>
                        @error('status') <div class="invalid-feedback">{{ $message }}</div> @enderror
                    </div>
                </div>
            </div>
        </div>

        <!-- Actions Bar -->
        <div class="card">
            <div class="card-body px-4 py-3 d-flex justify-content-end gap-2">
                <a href="{{ route('admin.teachers.index') }}" class="btn btn-light border px-4">Cancel</a>
                <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                    <i class="bi bi-check2-circle"></i>
                    <span>{{ $item->exists ? 'Update Teacher' : 'Save Teacher' }}</span>
                </button>
            </div>
        </div>
    </form>
</div>
@endsection
