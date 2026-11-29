@extends('layouts.app')
@section('title', $student->full_name)

@section('content')
@php($isAdmin = auth()->user()->isAdmin())

<!-- Top Header Bar -->
<div class="d-flex flex-column flex-sm-row justify-content-between align-items-sm-center gap-3 mb-4">
    <div class="d-flex align-items-center gap-3">
        <div class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px; font-size: 1.15rem;">
            {{ strtoupper(substr($student->full_name, 0, 1)) }}
        </div>
        <div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <h1 class="h4 fw-bold text-dark mb-0">{{ $student->full_name }}</h1>
                @if ($student->status === 'active')
                    <span class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-1 fw-semibold">
                        <i class="bi bi-circle-fill me-1" style="font-size: 0.45rem; vertical-align: middle;"></i> Active
                    </span>
                @else
                    <span class="badge rounded-pill bg-secondary bg-opacity-10 text-secondary border border-secondary border-opacity-25 px-3 py-1 fw-medium">
                        {{ ucfirst($student->status) }}
                    </span>
                @endif
            </div>
            <div class="text-muted small mt-1">
                Admission No: <span class="badge bg-light text-dark border font-monospace">{{ $student->admission_no }}</span>
            </div>
        </div>
    </div>

    @if ($isAdmin)
        <div class="d-flex align-items-center gap-2">
            <a href="{{ route('admin.students.edit', $student) }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 shadow-sm">
                <i class="bi bi-pencil-square"></i>
                <span>Edit Profile</span>
            </a>
            <a href="{{ route('admin.students.index') }}" class="btn btn-light border d-inline-flex align-items-center gap-2 px-3">
                <i class="bi bi-arrow-left"></i>
                <span>Back</span>
            </a>
        </div>
    @endif
</div>

<div class="row g-4">
    <!-- Left Column: Profile Details & Enrollment History -->
    <div class="col-lg-8">
        <!-- Student Profile Card -->
        <div class="card mb-4">
            <div class="card-header d-flex align-items-center gap-2 py-3 px-4">
                <i class="bi bi-person-vcard text-primary"></i>
                <span class="fw-bold text-dark">Student Profile</span>
            </div>
            <div class="card-body p-4">
                <div class="row g-4 align-items-start">
                    @if ($student->photo_path)
                        <div class="col-md-3 text-center text-md-start">
                            <img src="{{ route('students.photo', $student) }}"
                                 alt="Photo of {{ $student->full_name }}"
                                 class="rounded-3 border shadow-sm object-fit-cover"
                                 style="width: 150px; height: 170px;">
                        </div>
                    @endif

                    <div class="col">
                        <div class="row g-3">
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle h-100">
                                    <div class="text-muted small mb-1"><i class="bi bi-hash me-1"></i>Admission Number</div>
                                    <div class="fw-bold text-dark font-monospace">{{ $student->admission_no }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle h-100">
                                    <div class="text-muted small mb-1"><i class="bi bi-person me-1"></i>Gender</div>
                                    <div class="fw-semibold text-dark">{{ ucfirst($student->gender) }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle h-100">
                                    <div class="text-muted small mb-1"><i class="bi bi-cake2 me-1"></i>Date of Birth</div>
                                    <div class="fw-semibold text-dark">{{ $student->date_of_birth->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle h-100">
                                    <div class="text-muted small mb-1"><i class="bi bi-calendar-check me-1"></i>Admission Date</div>
                                    <div class="fw-semibold text-dark">{{ $student->admission_date->format('d M Y') }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle h-100">
                                    <div class="text-muted small mb-1"><i class="bi bi-telephone me-1"></i>Phone</div>
                                    <div class="fw-semibold text-dark">{{ $student->phone ?? '—' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle h-100">
                                    <div class="text-muted small mb-1"><i class="bi bi-envelope me-1"></i>Email</div>
                                    <div class="fw-semibold text-dark text-break">{{ $student->email ?? '—' }}</div>
                                </div>
                            </div>
                            <div class="col-12">
                                <div class="p-3 rounded-3 bg-light border border-light-subtle">
                                    <div class="text-muted small mb-1"><i class="bi bi-geo-alt me-1"></i>Residential Address</div>
                                    <div class="fw-semibold text-dark">{{ $student->address ?? '—' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enrollment History Card -->
        <div class="card overflow-hidden">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-mortarboard text-primary"></i>
                    <span class="fw-bold text-dark">Enrollment History</span>
                </div>
                <span class="badge rounded-pill bg-light text-dark border px-3 py-1">
                    {{ $student->enrollments->count() }} {{ Str::plural('Record', $student->enrollments->count()) }}
                </span>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0 align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Session</th>
                            <th>Class</th>
                            <th>Section</th>
                            <th>Roll No.</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                    @forelse ($student->enrollments->sortByDesc('academic_session_id') as $en)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark">{{ $en->academicSession->name }}</td>
                            <td>{{ $en->schoolClass->name }}</td>
                            <td>
                                <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-3 py-1 fw-semibold">
                                    {{ $en->section->name }}
                                </span>
                            </td>
                            <td>
                                @if ($en->roll_number)
                                    <span class="fw-semibold text-dark">#{{ $en->roll_number }}</span>
                                @else
                                    <span class="text-muted small">—</span>
                                @endif
                            </td>
                            <td class="pe-4">
                                <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 fw-medium">
                                    {{ ucfirst($en->status) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5">
                                <div class="text-muted mb-2"><i class="bi bi-calendar-x fs-2 opacity-50"></i></div>
                                <div class="fw-semibold text-dark small mb-1">No enrollment records</div>
                                <p class="text-muted small mb-0">This student is not enrolled in any academic session yet.</p>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Right Column: Parents / Guardians -->
    <div class="col-lg-4">
        <div class="card overflow-hidden">
            <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
                <div class="d-flex align-items-center gap-2">
                    <i class="bi bi-people-fill text-primary"></i>
                    <span class="fw-bold text-dark">Parents / Guardians</span>
                </div>
                <span class="badge rounded-pill bg-light text-dark border px-2.5 py-1">
                    {{ $student->guardians->count() }}
                </span>
            </div>

            <div class="list-group list-group-flush">
                @forelse ($student->guardians as $g)
                    <div class="list-group-item p-3 px-4 d-flex justify-content-between align-items-start gap-2">
                        <div class="d-flex align-items-start gap-2.5">
                            <span class="rounded-circle bg-primary bg-opacity-10 text-primary fw-bold d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1" style="width: 34px; height: 34px; font-size: 0.8rem;">
                                {{ strtoupper(substr($g->name, 0, 1)) }}
                            </span>
                            <div>
                                <div class="fw-semibold text-dark">{{ $g->name }}</div>
                                <span class="badge rounded-pill bg-light text-secondary border mb-1" style="font-size: 0.7rem;">
                                    {{ ucfirst($g->pivot->relationship) }}
                                </span>
                                <div class="small text-muted">
                                    <i class="bi bi-telephone me-1"></i>{{ $g->phone }}
                                </div>
                            </div>
                        </div>

                        @if ($isAdmin)
                            <form method="POST" action="{{ route('admin.students.guardians.detach', [$student, $g]) }}" onsubmit="return confirm('Unlink this guardian?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-light border text-danger px-2 py-1" title="Unlink guardian">
                                    <i class="bi bi-x-lg"></i>
                                </button>
                            </form>
                        @endif
                    </div>
                @empty
                    <div class="list-group-item text-center py-4 text-muted small">
                        <i class="bi bi-person-x d-block fs-4 opacity-50 mb-1"></i>
                        No guardian linked yet.
                    </div>
                @endforelse
            </div>

            @if ($isAdmin)
                <div class="card-body bg-light bg-opacity-75 border-top p-3 px-4">
                    <div class="fw-semibold text-dark small mb-2">
                        <i class="bi bi-link-45deg text-primary"></i> Link Another Parent
                    </div>
                    <form method="POST" action="{{ route('admin.students.guardians.attach', $student) }}">
                        @csrf
                        <div class="mb-2">
                            <select name="guardian_id" class="form-select form-select-sm bg-white" required>
                                <option value="">Select parent / guardian…</option>
                                @foreach ($allGuardians as $g)
                                    <option value="{{ $g->id }}">{{ $g->name }} ({{ $g->phone }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mb-2">
                            <select name="relationship" class="form-select form-select-sm bg-white" required>
                                @foreach (['father', 'mother', 'guardian', 'other'] as $r)
                                    <option value="{{ $r }}">{{ ucfirst($r) }}</option>
                                @endforeach
                            </select>
                        </div>
                        <button type="submit" class="btn btn-sm btn-primary w-100 d-inline-flex align-items-center justify-content-center gap-1">
                            <i class="bi bi-plus-lg"></i>
                            <span>Link Guardian</span>
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
