@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center gap-3 mb-4">
    <div>
        <h1 class="h4 fw-bold text-dark mb-1">Welcome, {{ auth()->user()->name }}</h1>
        <div class="d-flex align-items-center gap-2 text-muted small">
            <span>Active Session:</span>
            <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 px-2.5 py-1 fw-semibold">
                <i class="bi bi-calendar-range me-1"></i>{{ $session?->name ?? 'No active session' }}
            </span>
        </div>
    </div>
    <a href="{{ route('teacher.students.index') }}" class="btn btn-primary d-inline-flex align-items-center gap-2 px-3 py-2 shadow-sm">
        <i class="bi bi-mortarboard-fill"></i>
        <span>View My Students</span>
    </a>
</div>

@if ($ownSections->isNotEmpty())
    <div class="card mb-4">
        <div class="card-header d-flex align-items-center gap-2 py-3 px-4">
            <i class="bi bi-award-fill text-primary"></i>
            <span class="fw-bold text-dark">Class Teacher Responsibilities</span>
        </div>
        <div class="card-body p-4">
            <div class="d-flex flex-wrap gap-2">
                @foreach ($ownSections as $sec)
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-3 bg-primary bg-opacity-10 border border-primary border-opacity-25 text-primary fw-semibold small">
                        <i class="bi bi-diagram-3-fill"></i>
                        <span>{{ $sec->schoolClass->name }} – Section {{ $sec->name }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

<div class="card overflow-hidden">
    <div class="card-header d-flex align-items-center justify-content-between py-3 px-4">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-journal-check text-primary"></i>
            <span class="fw-bold text-dark">My Subject Assignments</span>
        </div>
        <span class="badge rounded-pill bg-light text-dark border px-3 py-1">
            {{ $assignments->count() }} {{ Str::plural('Subject', $assignments->count()) }}
        </span>
    </div>
    <div class="table-responsive">
        <table class="table table-hover mb-0 align-middle">
            <thead>
                <tr>
                    <th class="ps-4">Class</th>
                    <th>Section</th>
                    <th class="pe-4">Subject</th>
                </tr>
            </thead>
            <tbody>
            @forelse ($assignments as $a)
                <tr>
                    <td class="ps-4 fw-semibold text-dark">{{ $a->schoolClass->name }}</td>
                    <td>
                        @if ($a->section)
                            <span class="badge rounded-pill bg-info bg-opacity-10 text-info border border-info border-opacity-25 px-3 py-1 fw-semibold">
                                Section {{ $a->section->name }}
                            </span>
                        @else
                            <span class="badge rounded-pill bg-light text-secondary border px-3 py-1 fw-medium">
                                All sections
                            </span>
                        @endif
                    </td>
                    <td class="pe-4">
                        <div class="d-flex align-items-center gap-2">
                            <span class="rounded-2 d-inline-flex align-items-center justify-content-center" style="width: 28px; height: 28px; background: #eef2ff; color: #4f46e5;">
                                <i class="bi bi-book"></i>
                            </span>
                            <span class="fw-medium text-dark">{{ $a->subject->name }}</span>
                        </div>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="3" class="text-center py-5">
                        <div class="text-muted mb-2"><i class="bi bi-journal-x fs-2 opacity-50"></i></div>
                        <div class="fw-semibold text-dark small mb-1">No subject assignments</div>
                        <p class="text-muted small mb-0">You have no subjects assigned for the active academic session.</p>
                    </td>
                </tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
