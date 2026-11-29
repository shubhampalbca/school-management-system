@extends('layouts.app')
@section('title', $item->exists ? 'Edit Parent' : 'New Parent')

@section('content')
<div class="mx-auto" style="max-width: 760px;">
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h1 class="h4 fw-bold text-dark mb-1">{{ $item->exists ? 'Edit Parent / Guardian' : 'New Parent / Guardian' }}</h1>
            <p class="text-muted small mb-0">{{ $item->exists ? 'Update contact information and view linked students.' : 'Register a new guardian and optionally set up portal login access.' }}</p>
        </div>
        <a href="{{ route('admin.guardians.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2">
            <i class="bi bi-arrow-left"></i>
            <span>Back</span>
        </a>
    </div>

    <form method="POST" class="card"
          action="{{ $item->exists ? route('admin.guardians.update', $item) : route('admin.guardians.store') }}">
        @csrf
        @if ($item->exists) @method('PUT') @endif

        <div class="card-header d-flex align-items-center gap-2 py-3">
            <i class="bi bi-person-vcard text-primary"></i>
            <span>Guardian Information</span>
        </div>

        <div class="card-body p-4">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label" for="guardian_name">Full Name <span class="text-danger">*</span></label>
                    <input id="guardian_name" name="name" class="form-control @error('name') is-invalid @enderror"
                           value="{{ old('name', $item->name) }}" placeholder="e.g. Rajesh Sharma" required>
                    @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="guardian_phone">Phone Number <span class="text-danger">*</span></label>
                    <input id="guardian_phone" name="phone" class="form-control @error('phone') is-invalid @enderror"
                           value="{{ old('phone', $item->phone) }}" placeholder="e.g. +91 98765 43210" required>
                    @error('phone') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="guardian_email">Email Address</label>
                    <input id="guardian_email" type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                           value="{{ old('email', $item->email) }}" placeholder="parent@example.com">
                    @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-md-6">
                    <label class="form-label" for="guardian_occupation">Profession / Designation</label>
                    <input id="guardian_occupation" name="occupation" class="form-control @error('occupation') is-invalid @enderror"
                           value="{{ old('occupation', $item->occupation) }}" placeholder="e.g. Teacher, Engineer, Business Owner">
                    @error('occupation') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="col-12">
                    <label class="form-label" for="guardian_address">Residential Address</label>
                    <input id="guardian_address" name="address" class="form-control @error('address') is-invalid @enderror"
                           value="{{ old('address', $item->address) }}" placeholder="Full street address, city, state">
                    @error('address') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
            </div>

            @unless ($item->exists)
                <hr class="my-4">
                <div class="p-3 rounded-3 bg-light border">
                    <div class="d-flex align-items-start gap-3">
                        <div class="form-check form-switch m-0 pt-1">
                            <input class="form-check-input" type="checkbox" role="switch" name="create_login" id="create_login" value="1"
                                   style="width: 2.5em; height: 1.25em;" @checked(old('create_login'))>
                        </div>
                        <div class="flex-grow-1">
                            <label class="form-check-label fw-semibold text-dark d-block" for="create_login" style="cursor: pointer;">
                                Create Parent Portal Login
                            </label>
                            <span class="text-muted small">Allow this parent to log in and view their children's academic records.</span>

                            <div id="portalLoginFields" class="row g-3 mt-2 {{ old('create_login') ? '' : 'd-none' }}">
                                <div class="col-md-6">
                                    <label class="form-label" for="login_email">Login Email</label>
                                    <input id="login_email" type="email" name="login_email" class="form-control bg-white @error('login_email') is-invalid @enderror"
                                           value="{{ old('login_email') }}" placeholder="login@example.com">
                                    @error('login_email') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label" for="login_password">Login Password</label>
                                    <input id="login_password" type="password" name="login_password" class="form-control bg-white @error('login_password') is-invalid @enderror"
                                           minlength="8" autocomplete="new-password" placeholder="Min. 8 characters">
                                    @error('login_password') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endunless

            @if ($item->exists && $item->students->isNotEmpty())
                <hr class="my-4">
                <div>
                    <label class="form-label d-flex align-items-center gap-2 mb-2">
                        <i class="bi bi-mortarboard text-primary"></i>
                        <span>Linked Students ({{ $item->students->count() }})</span>
                    </label>
                    <div class="d-flex flex-wrap gap-2">
                        @foreach ($item->students as $st)
                            <a href="{{ route('admin.students.show', $st) }}" class="text-decoration-none d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-light border text-dark">
                                <i class="bi bi-person-circle text-primary"></i>
                                <span class="fw-semibold small">{{ $st->full_name }}</span>
                                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary" style="font-size: 0.7rem;">
                                    {{ ucfirst($st->pivot->relationship) }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </div>

        <div class="card-footer bg-light bg-opacity-50 border-top px-4 py-3 d-flex justify-content-end gap-2">
            <a href="{{ route('admin.guardians.index') }}" class="btn btn-light border px-3">Cancel</a>
            <button type="submit" class="btn btn-primary d-inline-flex align-items-center gap-2 px-4">
                <i class="bi bi-check2-circle"></i>
                <span>{{ $item->exists ? 'Update Parent' : 'Save Parent' }}</span>
            </button>
        </div>
    </form>
</div>
@endsection

@unless ($item->exists)
@push('scripts')
<script>
    const createLoginToggle = document.getElementById('create_login');
    const portalLoginFields = document.getElementById('portalLoginFields');
    if (createLoginToggle && portalLoginFields) {
        createLoginToggle.addEventListener('change', function () {
            portalLoginFields.classList.toggle('d-none', !this.checked);
        });
    }
</script>
@endpush
@endunless
