<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Sign in') · {{ config('app.name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', -apple-system, BlinkMacSystemFont, sans-serif;
            min-height: 100vh;
            background: radial-gradient(circle at top left, #eef2ff 0%, #f1f5f9 45%, #e2e8f0 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 1.5rem;
        }
        .auth-wrapper {
            width: 100%;
            max-width: 440px;
        }
        .auth-logo {
            width: 52px;
            height: 52px;
            background: linear-gradient(135deg, #6366f1, #4f46e5);
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1.5rem;
            box-shadow: 0 10px 20px rgba(79, 70, 229, 0.25);
        }
        .auth-card {
            border: 1px solid rgba(226, 232, 240, 0.9);
            border-radius: 1rem;
            box-shadow: 0 20px 35px -10px rgba(15, 23, 42, 0.08);
            background: #ffffff;
        }
        .form-control {
            border-radius: 0.6rem;
            padding: 0.65rem 0.9rem;
            border-color: #cbd5e1;
        }
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
        }
        .btn-primary {
            background: linear-gradient(135deg, #4f46e5, #4338ca);
            border: none;
            border-radius: 0.6rem;
            padding: 0.65rem 1rem;
            font-weight: 600;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #4338ca, #3730a3);
        }
    </style>
</head>
<body>
<div class="auth-wrapper">
    <div class="text-center mb-4">
        <div class="auth-logo mb-3">
            <i class="bi bi-mortarboard-fill"></i>
        </div>
        <h1 class="h4 fw-bold text-dark mb-1">{{ config('app.name') }}</h1>
        <p class="text-muted small mb-0">@yield('title', 'Sign in to your account')</p>
    </div>

    <div class="card auth-card">
        <div class="card-body p-4 p-sm-5">
            @if (session('status'))
                <div class="alert alert-info border-0 rounded-3 small">{{ session('status') }}</div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger border-0 rounded-3 small">
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            @yield('content')
        </div>
    </div>

    <p class="text-center text-muted small mt-4 mb-0">
        &copy; {{ date('Y') }} {{ config('app.name') }}
    </p>
</div>
</body>
</html>