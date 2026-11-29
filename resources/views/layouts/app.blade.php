<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') · {{ config('app.name') }}</title>

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap"
        rel="stylesheet">

    <!-- Bootstrap 5.3.3 & Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --sidebar-width: 260px;
            --primary-color: #4f46e5;
            --primary-hover: #4338ca;
            --sidebar-bg: #0f172a;
            --sidebar-hover: #1e293b;
            --body-bg: #f1f5f9;
        }

        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: var(--body-bg);
            color: #1e293b;
            overflow-x: hidden;
        }

        /* Sidebar Styling */
        .app-sidebar {
            width: var(--sidebar-width);
            background: var(--sidebar-bg);
            min-height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1030;
            transition: transform 0.25s ease-in-out;
            border-right: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sidebar-brand {
            height: 68px;
            display: flex;
            align-items: center;
            padding: 0 1.35rem;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            text-decoration: none;
            color: #fff;
            font-weight: 700;
            font-size: 1.1rem;
            letter-spacing: -0.02em;
        }

        .brand-icon {
            width: 36px;
            height: 36px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            margin-right: 12px;
            font-size: 1.15rem;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.35);
        }

        .sidebar-section-title {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.08em;
            color: #64748b;
            font-weight: 700;
            padding: 1.25rem 1.25rem 0.5rem;
        }

        .app-sidebar .nav-link {
            color: #94a3b8;
            font-weight: 500;
            font-size: 0.9rem;
            padding: 0.65rem 1rem;
            margin: 0.15rem 0.75rem;
            border-radius: 0.6rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            transition: all 0.18s ease;
        }

        .app-sidebar .nav-link i {
            font-size: 1.1rem;
            opacity: 0.85;
        }

        .app-sidebar .nav-link:hover {
            background: var(--sidebar-hover);
            color: #f8fafc;
        }

        .app-sidebar .nav-link.active {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            color: #ffffff;
            box-shadow: 0 4px 12px rgba(79, 70, 229, 0.3);
        }

        .app-sidebar .nav-link.active i {
            opacity: 1;
        }

        /* Main Wrapper & Topbar */
        .app-wrapper {
            margin-left: var(--sidebar-width);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }

        .app-topbar {
            height: 68px;
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(10px);
            border-bottom: 1px solid #e2e8f0;
            position: sticky;
            top: 0;
            z-index: 1020;
            padding: 0 1.75rem;
        }

        .user-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background: #e0e7ff;
            color: #4f46e5;
            font-weight: 700;
            font-size: 0.875rem;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        /* Global Component Upgrades (Auto-styles existing views) */
        .card {
            border: 1px solid #e2e8f0;
            border-radius: 0.85rem;
            box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04), 0 1px 2px rgba(15, 23, 42, 0.02);
            background: #fff;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid #f1f5f9;
            padding: 1rem 1.25rem;
            font-weight: 600;
            border-top-left-radius: 0.85rem !important;
            border-top-right-radius: 0.85rem !important;
        }

        .stat-card {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
        }

        .stat-card .display-6 {
            font-weight: 700;
            color: #0f172a;
        }

        /* Modern Tables */
        .table {
            margin-bottom: 0;
            vertical-align: middle;
        }

        .table thead th {
            background-color: #f8fafc;
            color: #475569;
            font-size: 0.78rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.04em;
            border-bottom: 1px solid #e2e8f0;
            padding: 0.85rem 1rem;
        }

        .table tbody td {
            padding: 0.85rem 1rem;
            border-bottom: 1px solid #f1f5f9;
            color: #334155;
            font-size: 0.92rem;
        }

        .table tbody tr:hover {
            background-color: #f8fafc;
        }

        /* Modern Buttons & Inputs */
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
            font-weight: 500;
            border-radius: 0.5rem;
        }

        .btn-primary:hover {
            background-color: var(--primary-hover);
            border-color: var(--primary-hover);
        }

        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
        }

        .form-control,
        .form-select {
            border-radius: 0.55rem;
            border-color: #cbd5e1;
            padding: 0.55rem 0.85rem;
            font-size: 0.92rem;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }

        .form-label {
            font-weight: 600;
            font-size: 0.85rem;
            color: #334155;
        }

        .alert {
            border: none;
            border-radius: 0.75rem;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.04);
        }

        /* Responsive Mobile Sidebar */
        @media (max-width: 991.98px) {
            .app-sidebar {
                transform: translateX(-100%);
            }

            .app-sidebar.show {
                transform: translateX(0);
            }

            .app-wrapper {
                margin-left: 0;
            }

            .sidebar-backdrop {
                position: fixed;
                inset: 0;
                background: rgba(15, 23, 42, 0.5);
                z-index: 1025;
                display: none;
            }

            .sidebar-backdrop.show {
                display: block;
            }
        }
    </style>
    @stack('styles')
</head>

<body>
    @php
        $user = auth()->user();
        $nav = [];
        if ($user->isAdmin()) {
            $nav = [
                ['Dashboard', 'dashboard', 'dashboard', 'bi-grid-1x2-fill'],
                [
                    'Academic Sessions',
                    'admin.academic-sessions.index',
                    'admin.academic-sessions.*',
                    'bi-calendar-range',
                ],
                ['Classes', 'admin.classes.index', 'admin.classes.*', 'bi-building'],
                ['Sections', 'admin.sections.index', 'admin.sections.*', 'bi-diagram-3'],
                ['Subjects', 'admin.subjects.index', 'admin.subjects.*', 'bi-book'],
                ['Subject Assignments', 'admin.class-subjects.index', 'admin.class-subjects.*', 'bi-journal-check'],
                ['Students', 'admin.students.index', 'admin.students.*', 'bi-mortarboard'],
                ['Parents', 'admin.guardians.index', 'admin.guardians.*', 'bi-people'],
                ['Teachers', 'admin.teachers.index', 'admin.teachers.*', 'bi-person-workspace'],
            ];
        } elseif ($user->hasRole('teacher')) {
            $nav = [
                ['Dashboard', 'dashboard', 'dashboard', 'bi-grid-1x2-fill'],
                ['My Students', 'teacher.students.index', 'teacher.students.*', 'bi-mortarboard'],
            ];
        } elseif ($user->hasRole('student')) {
            $nav = [
                ['Dashboard', 'dashboard', 'dashboard', 'bi-grid-1x2-fill'],
                ['My Profile', 'student.profile', 'student.profile', 'bi-person-badge'],
            ];
        } else {
            $nav = [['Dashboard', 'dashboard', 'dashboard', 'bi-grid-1x2-fill']];
        }

        $initials = collect(explode(' ', $user->name))
            ->map(fn($part) => strtoupper(substr($part, 0, 1)))
            ->take(2)
            ->join('');
    @endphp

    <!-- Mobile Backdrop -->
    <div class="sidebar-backdrop" id="sidebarBackdrop" onclick="toggleSidebar()"></div>

    <!-- Sidebar -->
    <aside class="app-sidebar d-flex flex-column" id="appSidebar">
        <a class="sidebar-brand" href="{{ route('dashboard') }}">
            <span class="brand-icon"><i class="bi bi-mortarboard-fill text-white"></i></span>
            <span class="text-truncate">{{ config('app.name') }}</span>
        </a>

        <div class="sidebar-section-title">Main Menu</div>
        <ul class="nav flex-column flex-grow-1 pb-4">
            @foreach ($nav as [$label, $routeName, $pattern, $icon])
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs($pattern) ? 'active' : '' }}"
                        href="{{ route($routeName) }}">
                        <i class="bi {{ $icon }}"></i>
                        <span>{{ $label }}</span>
                    </a>
                </li>
            @endforeach
        </ul>

        <div class="p-3 border-top border-secondary border-opacity-25">
            <div class="d-flex align-items-center gap-2 text-white-50 small px-2">
                <i class="bi bi-shield-check text-success"></i>
                <span>Logged in as <strong class="text-white">{{ $user->role->label() }}</strong></span>
            </div>
        </div>
    </aside>

    <!-- Main Content Wrapper -->
    <div class="app-wrapper">
        <!-- Top Navbar -->
        <header class="app-topbar d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-light border d-lg-none" type="button" onclick="toggleSidebar()">
                    <i class="bi bi-list fs-5"></i>
                </button>
                <div>
                    <h1 class="h6 mb-0 fw-bold text-dark">@yield('title', 'Dashboard')</h1>
                </div>
            </div>

            <div class="dropdown">
                <button
                    class="btn btn-light bg-white border d-flex align-items-center gap-2 py-1 px-2 rounded-pill shadow-sm"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <span class="user-avatar">{{ $initials }}</span>
                    <div class="text-start d-none sm-block d-sm-block pe-1">
                        <div class="fw-semibold text-dark" style="font-size: 0.85rem; line-height: 1.1;">
                            {{ $user->name }}</div>
                        <div class="text-muted" style="font-size: 0.72rem;">{{ $user->role->label() }}</div>
                    </div>
                    <i class="bi bi-chevron-down text-muted small me-1"></i>
                </button>
                <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2"
                    style="min-width: 210px; border-radius: 0.75rem;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="fw-semibold text-dark small">{{ $user->name }}</div>
                        <div class="text-muted" style="font-size: 0.75rem;">{{ $user->email }}</div>
                    </li>
                    <li>
                        <a class="dropdown-item py-2 d-flex align-items-center gap-2 small"
                            href="{{ route('profile.password') }}">
                            <i class="bi bi-key text-primary"></i> Change Password
                        </a>
                    </li>
                    <li>
                        <hr class="dropdown-divider my-1">
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}" class="m-0">
                            @csrf
                            <button type="submit"
                                class="dropdown-item py-2 d-flex align-items-center gap-2 small text-danger">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </button>
                        </form>
                    </li>
                </ul>
            </div>
        </header>

        <!-- Main Content -->
        <main class="p-3 p-md-4 flex-grow-1">
            <div class="container-fluid px-0">
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
                        role="alert">
                        <i class="bi bi-check-circle-fill fs-5"></i>
                        <div>{{ session('success') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session('status'))
                    <div class="alert alert-info alert-dismissible fade show d-flex align-items-center gap-2 mb-4"
                        role="alert">
                        <i class="bi bi-info-circle-fill fs-5"></i>
                        <div>{{ session('status') }}</div>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="alert alert-danger mb-4" role="alert">
                        <div class="d-flex align-items-center gap-2 fw-semibold mb-1">
                            <i class="bi bi-exclamation-triangle-fill"></i>
                            <span>Please fix the following errors:</span>
                        </div>
                        <ul class="mb-0 ps-4 small">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>

        <!-- Subtle Footer -->
        <footer
            class="py-3 px-4 border-top bg-white text-muted small d-flex justify-content-between align-items-center">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}. All rights reserved.</span>
            <span>School Management Portal</span>
        </footer>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.getElementById('appSidebar').classList.toggle('show');
            document.getElementById('sidebarBackdrop').classList.toggle('show');
        }
    </script>
    @stack('scripts')
</body>

</html>
