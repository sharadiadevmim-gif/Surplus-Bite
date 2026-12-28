<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Authentication') – SurplusBite</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/surplusbite-mark.svg') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 2.5rem 1rem;
            background-color: #f4f7f5;
            background-image:
                linear-gradient(135deg, rgba(255, 253, 249, 0.60) 0%, rgba(236, 253, 245, 0.56) 50%, rgba(248, 250, 252, 0.66) 100%),
                url("{{ asset('images/food-sharing-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
            color: #0f172a;
        }
        .sb-auth-brand {
            display: inline-block;
            padding: 0.9rem 1.75rem;
            border-radius: 20px;
            background: rgba(255, 255, 255, 0.82);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.75);
            box-shadow: 0 10px 26px -10px rgba(15, 23, 42, 0.14);
        }
        .sb-logo-mark {
            width: 46px;
            height: 46px;
            border-radius: 14px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 20px -6px rgba(5, 150, 105, 0.5);
            font-size: 1.4rem;
        }
        .auth-card {
            border: 1px solid #e2ebe5;
            border-radius: 24px;
            box-shadow: 0 24px 48px -18px rgba(15, 23, 42, 0.12), 0 4px 12px -4px rgba(15, 23, 42, 0.04);
            background: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            overflow: hidden;
        }
        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-color: #047857;
            padding: 0.7rem 1.25rem;
            font-weight: 600;
            box-shadow: 0 6px 16px -6px rgba(5, 150, 105, 0.5);
        }
        .btn-success:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            border-color: #065f46;
        }
        .form-control, .form-select {
            border-color: #dce4df;
            border-radius: 10px;
        }
        .form-control:focus, .form-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.22rem rgba(16, 185, 129, 0.18);
        }
    </style>
    @stack('styles')
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="@yield('column-class', 'col-md-7 col-lg-5')">
                <!-- Branding Header -->
                <div class="text-center mb-4">
                    <div class="sb-auth-brand">
                        <a href="{{ route('home') }}" class="text-decoration-none d-inline-flex align-items-center gap-3">
                            <img src="{{ asset('images/surplusbite-mark.svg') }}" alt="SurplusBite" width="52" height="52" class="d-block flex-shrink-0">
                            <span class="d-flex flex-column text-start lh-1">
                                <span class="fw-extrabold" style="color: #0f3d2e; font-size: 2.05rem; letter-spacing: -0.035em;">SurplusBite</span>
                                <span class="text-uppercase fw-semibold mt-1" style="font-size: 0.62rem; letter-spacing: 0.15em; color: #2f8f5b;">Rescue Surplus Food &bull; Nourish Communities</span>
                            </span>
                        </a>
                    </div>
                </div>

                <!-- Flash Alert Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                        <i class="bi bi-check-circle-fill me-1"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show rounded-3 shadow-sm mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-1"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Auth Card -->
                <div class="card auth-card p-4 p-md-5">
                    @yield('content')
                </div>

                <!-- Back to Home -->
                <div class="text-center mt-4">
                    <a href="{{ route('home') }}" class="text-decoration-none text-muted small fw-medium">
                        <i class="bi bi-arrow-left me-1"></i>Back to SurplusBite Home
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>
