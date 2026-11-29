@extends('layouts.app')
@section('title', 'Dashboard')

@section('content')
<div class="mb-4">
    <h1 class="h4 fw-bold text-dark mb-1">Welcome, {{ auth()->user()->name }}</h1>
    <p class="text-muted small mb-0">You are signed in as {{ auth()->user()->role->label() }}.</p>
</div>

<div class="card" style="max-width: 580px;">
    <div class="card-body p-4 d-flex align-items-start gap-3">
        <div class="rounded-3 bg-info bg-opacity-10 text-info d-flex align-items-center justify-content-center flex-shrink-0" style="width: 44px; height: 44px;">
            <i class="bi bi-stars fs-4"></i>
        </div>
        <div>
            <h6 class="fw-bold text-dark mb-1">Modules Coming Soon</h6>
            <p class="text-muted small mb-0">Your role's dedicated modules (fees / library) will arrive in a later release.</p>
        </div>
    </div>
</div>
@endsection
