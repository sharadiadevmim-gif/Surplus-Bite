<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SurplusBite') – Food Donation & Waste Management</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/surplusbite-mark.svg') }}">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Leaflet 1.9.4 CSS -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        :root {
            --sb-primary: #059669;
            --sb-primary-dark: #047857;
            --sb-primary-soft: #ecfdf5;
            --sb-forest: #064e3b;
            --sb-ink: #0f172a;
            --sb-text: #334155;
            --sb-muted: #64748b;
            --sb-surface: #f4f7f5;
            --sb-border: #e5ebe7;
            --sb-card-bg: #ffffff;
            --sb-shadow-xs: 0 1px 2px rgba(15, 23, 42, 0.04);
            --sb-shadow-sm: 0 4px 12px -2px rgba(15, 23, 42, 0.06), 0 1px 3px rgba(15, 23, 42, 0.04);
            --sb-shadow-md: 0 14px 28px -8px rgba(15, 23, 42, 0.1), 0 4px 10px -4px rgba(15, 23, 42, 0.04);
            --sb-radius: 16px;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
            background-color: var(--sb-surface);
            color: var(--sb-ink);
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            -webkit-font-smoothing: antialiased;
        }

        /* Glass Sticky Navbar */
        .sb-navbar {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(14px);
            -webkit-backdrop-filter: blur(14px);
            border-bottom: 1px solid var(--sb-border);
            box-shadow: var(--sb-shadow-xs);
            padding: 0.6rem 0;
        }

        .navbar-brand {
            font-weight: 800;
            color: var(--sb-ink) !important;
            letter-spacing: -0.6px;
            font-size: 1.25rem;
        }

        .sb-logo-mark {
            width: 38px;
            height: 38px;
            border-radius: 11px;
            background: linear-gradient(135deg, #10b981 0%, #047857 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 6px 14px -4px rgba(5, 150, 105, 0.45);
            font-size: 1.15rem;
        }

        .sb-navbar .nav-link {
            font-weight: 600;
            font-size: 0.875rem;
            color: var(--sb-text);
            padding: 0.48rem 0.78rem !important;
            border-radius: 999px;
            transition: background-color 0.16s ease, color 0.16s ease;
            white-space: nowrap;
        }

        .sb-navbar .nav-link:hover {
            background-color: var(--sb-primary-soft);
            color: var(--sb-primary-dark);
        }

        .sb-navbar .nav-link.active {
            background-color: var(--sb-primary-soft);
            color: var(--sb-primary-dark) !important;
            font-weight: 700;
        }

        .sb-icon-btn {
            width: 38px;
            height: 38px;
            border-radius: 999px;
            background: #f1f5f3;
            color: var(--sb-text);
            display: inline-flex !important;
            align-items: center;
            justify-content: center;
            padding: 0 !important;
            border: 1px solid var(--sb-border);
            transition: all 0.16s ease;
        }

        .sb-icon-btn:hover {
            background: var(--sb-primary-soft);
            color: var(--sb-primary-dark);
            border-color: #a7f3d0;
        }

        .sb-avatar {
            width: 34px;
            height: 34px;
            border-radius: 999px;
            background: linear-gradient(135deg, #059669 0%, #064e3b 100%);
            color: #fff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 0.85rem;
            box-shadow: 0 2px 6px rgba(5, 150, 105, 0.3);
        }

        .sb-user-pill {
            background: #f8faf9;
            border: 1px solid var(--sb-border);
            border-radius: 999px;
            padding: 0.2rem 0.7rem 0.2rem 0.22rem !important;
        }

        .sb-user-pill:hover {
            background: var(--sb-primary-soft);
            border-color: #a7f3d0;
        }

        /* Buttons & Forms */
        .btn {
            font-weight: 600;
            letter-spacing: -0.01em;
            transition: transform 0.14s ease, box-shadow 0.14s ease, background-color 0.14s ease;
        }

        .btn-success {
            background: linear-gradient(135deg, #059669 0%, #047857 100%);
            border-color: #047857;
            box-shadow: 0 4px 12px -4px rgba(5, 150, 105, 0.45);
        }

        .btn-success:hover {
            background: linear-gradient(135deg, #047857 0%, #065f46 100%);
            border-color: #065f46;
            transform: translateY(-1px);
            box-shadow: 0 8px 16px -6px rgba(5, 150, 105, 0.55);
        }

        .btn-outline-success {
            color: var(--sb-primary-dark);
            border-color: #6ee7b7;
            background: #fff;
        }

        .btn-outline-success:hover {
            background-color: var(--sb-primary);
            border-color: var(--sb-primary);
            color: #fff;
        }

        .form-control, .form-select {
            border-color: #dce4df;
            border-radius: 10px;
        }

        .form-control:focus, .form-select:focus {
            border-color: #10b981;
            box-shadow: 0 0 0 0.2rem rgba(16, 185, 129, 0.16);
        }

        /* Cards & Portal Banners */
        .card {
            border-color: var(--sb-border);
            box-shadow: var(--sb-shadow-sm);
        }

        .stat-card {
            border: 1px solid var(--sb-border) !important;
            border-radius: var(--sb-radius);
            background: var(--sb-card-bg);
            box-shadow: var(--sb-shadow-xs);
            transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-3px);
            box-shadow: var(--sb-shadow-md);
            border-color: #b7e4c7 !important;
        }

        .stat-card .fs-2, .stat-card .fs-3, .stat-card .fs-4 {
            font-variant-numeric: tabular-nums;
            letter-spacing: -0.02em;
        }

        .sb-icon-tile {
            width: 44px;
            height: 44px;
            border-radius: 12px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
            flex-shrink: 0;
        }

        .sb-portal-hero {
            background: linear-gradient(125deg, #064e3b 0%, #065f46 48%, #047857 100%);
            border-radius: 20px;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: 0 18px 34px -14px rgba(6, 78, 59, 0.42);
        }

        .sb-portal-hero::after {
            content: '';
            position: absolute;
            top: -40%;
            right: -8%;
            width: 340px;
            height: 340px;
            background: radial-gradient(circle, rgba(167, 243, 208, 0.22) 0%, transparent 70%);
            pointer-events: none;
        }

        .sb-portal-hero .btn-hero-light {
            background: rgba(255, 255, 255, 0.14);
            border: 1px solid rgba(255, 255, 255, 0.28);
            color: #fff;
            backdrop-filter: blur(6px);
        }

        .sb-portal-hero .btn-hero-light:hover {
            background: rgba(255, 255, 255, 0.24);
            color: #fff;
        }

        /* Role Badges */
        .badge-role {
            font-size: 0.7rem;
            text-transform: uppercase;
            font-weight: 700;
            letter-spacing: 0.05em;
            padding: 0.35em 0.7em;
            border-radius: 999px;
            white-space: nowrap;
        }
        .badge-admin { background-color: #e0e7ff; color: #3730a3; }
        .badge-donor { background-color: #d1fae5; color: #065f46; }
        .badge-ngo { background-color: #fef3c7; color: #92400e; }
        .badge-volunteer { background-color: #ede9fe; color: #5b21b6; }

        /* Tables */
        .table > thead > tr > th {
            font-size: 0.72rem;
            font-weight: 700;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            color: var(--sb-muted);
            background-color: #f8faf9;
            border-bottom: 1px solid var(--sb-border);
            padding-top: 0.85rem;
            padding-bottom: 0.85rem;
        }

        .table > tbody > tr > td {
            border-color: #eef2ef;
            padding-top: 0.9rem;
            padding-bottom: 0.9rem;
        }

        .table-hover > tbody > tr:hover > * {
            background-color: #f7fbf9;
        }

        /* Dropdown Menus */
        .dropdown-menu {
            border: 1px solid var(--sb-border) !important;
            border-radius: 14px !important;
            box-shadow: var(--sb-shadow-md) !important;
            padding: 0.45rem;
        }

        .dropdown-item {
            border-radius: 9px;
            font-size: 0.875rem;
            font-weight: 500;
        }

        .dropdown-item:hover {
            background-color: var(--sb-primary-soft);
            color: var(--sb-primary-dark);
        }

        /* Alerts */
        .sb-alert {
            border: 1px solid transparent;
            border-radius: 14px;
            box-shadow: var(--sb-shadow-sm);
            font-weight: 500;
            font-size: 0.92rem;
        }

        .sb-alert-success { background: #ecfdf5; border-color: #a7f3d0; color: #065f46; }
        .sb-alert-danger  { background: #fef2f2; border-color: #fecaca; color: #991b1b; }
        .sb-alert-warning { background: #fffbeb; border-color: #fde68a; color: #92400e; }
        .sb-alert-info    { background: #eff6ff; border-color: #bfdbfe; color: #1e40af; }

        /* Shared Photo Background (Home, Explore Food, Food Map, Food Safety, Impact) */
        body.sb-photo-bg {
            background-image:
                linear-gradient(135deg, rgba(255, 253, 249, 0.56) 0%, rgba(240, 253, 244, 0.54) 52%, rgba(255, 255, 255, 0.62) 100%),
                url("{{ asset('images/food-sharing-bg.jpg') }}");
            background-size: cover;
            background-position: center;
            background-attachment: fixed;
            background-repeat: no-repeat;
        }

        body.sb-photo-bg .sb-glass-header {
            background: rgba(255, 255, 255, 0.84);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.72);
            border-radius: 18px;
            box-shadow: 0 10px 26px -10px rgba(15, 23, 42, 0.14);
        }

        body.sb-photo-bg .card {
            background: rgba(255, 255, 255, 0.92);
            backdrop-filter: blur(10px);
            -webkit-backdrop-filter: blur(10px);
        }

        /* Full-Page Edge-to-Edge Fluid Layout */
        body > .sb-navbar > .container,
        body > main .container,
        body > .sb-footer > .container,
        body > .container {
            max-width: 100% !important;
            width: 100% !important;
            padding-left: clamp(1rem, 2.8vw, 3.25rem) !important;
            padding-right: clamp(1rem, 2.8vw, 3.25rem) !important;
        }

        /* Modern Dark Forest Footer */
        .sb-footer {
            margin-top: auto;
            background: #0b1f18;
            color: #cbd5e1;
            border-top: 1px solid rgba(255, 255, 255, 0.06);
        }

        .sb-footer a {
            color: #94a3b8;
            text-decoration: none;
            transition: color 0.15s ease;
        }

        .sb-footer a:hover {
            color: #6ee7b7;
        }
    </style>
    @stack('styles')
</head>
<body class="{{ request()->routeIs('home', 'discover.index', 'discover.map', 'food-safety.guidelines', 'impact.index') ? 'sb-photo-bg' : '' }}">
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg sticky-top sb-navbar">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center gap-2 me-lg-3" href="{{ route('home') }}">
                <img src="{{ asset('images/surplusbite-mark.svg') }}" alt="SurplusBite" width="36" height="36" class="d-block flex-shrink-0">
                <span class="d-flex flex-column lh-1">
                    <span class="fw-extrabold" style="color: #0f3d2e; font-size: 1.32rem; letter-spacing: -0.03em;">SurplusBite</span>
                    <span class="text-uppercase fw-semibold d-none d-sm-block" style="font-size: 0.48rem; letter-spacing: 0.14em; color: #2f8f5b; margin-top: 2px;">Rescue Surplus Food &bull; Nourish Communities</span>
                </span>
            </a>

            <button class="navbar-toggler border-0 shadow-none" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNavbar">
                <ul class="navbar-nav me-auto mb-2 mb-lg-0 gap-lg-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">
                            <i class="bi bi-house me-1"></i>Home
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('discover.index') || request()->routeIs('discover.show') ? 'active' : '' }}" href="{{ route('discover.index') }}">
                            <i class="bi bi-search me-1"></i>Explore Food
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('discover.map') ? 'active' : '' }}" href="{{ route('discover.map') }}">
                            <i class="bi bi-map me-1"></i>Food Map
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('food-safety.*') ? 'active' : '' }}" href="{{ route('food-safety.guidelines') }}">
                            <i class="bi bi-shield-check me-1"></i>Food Safety
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('impact.*') ? 'active' : '' }}" href="{{ route('impact.index') }}">
                            <i class="bi bi-tree me-1"></i>Impact
                        </a>
                    </li>
                    @auth
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('*.dashboard') || request()->routeIs('dashboard') ? 'active' : '' }}" href="{{ route('dashboard') }}">
                                <i class="bi bi-speedometer2 me-1"></i>Dashboard
                            </a>
                        </li>
                        @if(Auth::user()->isAdmin())
                            <li class="nav-item dropdown">
                                <a class="nav-link dropdown-toggle {{ request()->routeIs('admin.*') && !request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                   href="#" role="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-gear me-1"></i>Admin
                                </a>
                                <ul class="dropdown-menu mt-2">
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.analytics.index') }}">
                                            <i class="bi bi-bar-chart-line me-2 text-primary"></i>Analytics
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.verifications.index') }}">
                                            <i class="bi bi-shield-check me-2 text-warning"></i>Verifications
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.listings.index') }}">
                                            <i class="bi bi-hourglass-bottom me-2 text-danger"></i>Expired &amp; Food Listings
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.deliveries.index') }}">
                                            <i class="bi bi-truck me-2 text-info"></i>Deliveries
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.reports.index') }}">
                                            <i class="bi bi-shield-exclamation me-2 text-danger"></i>Safety Reports
                                        </a>
                                    </li>
                                    <li><hr class="dropdown-divider my-1"></li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.users.index') }}">
                                            <i class="bi bi-people me-2 text-success"></i>User Management
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item py-2" href="{{ route('admin.audit-logs.index') }}">
                                            <i class="bi bi-journal-code me-2 text-secondary"></i>Audit Logs
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        @endif
                        @if(Auth::user()->isDonor())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('donor.listings.*') ? 'active' : '' }}" href="{{ route('donor.listings.index') }}">
                                    <i class="bi bi-box2 me-1"></i>My Listings
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('donor.claims.*') ? 'active' : '' }}" href="{{ route('donor.claims.index') }}">
                                    <i class="bi bi-inbox me-1"></i>Claims
                                </a>
                            </li>
                        @endif
                        @if(Auth::user()->isNgo())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('ngo.claims.*') ? 'active' : '' }}" href="{{ route('ngo.claims.index') }}">
                                    <i class="bi bi-bag-heart me-1"></i>My Claims
                                </a>
                            </li>
                        @endif
                        @if(Auth::user()->isVolunteer())
                            <li class="nav-item">
                                <a class="nav-link {{ request()->routeIs('volunteer.deliveries.*') ? 'active' : '' }}" href="{{ route('volunteer.deliveries.index') }}">
                                    <i class="bi bi-bicycle me-1"></i>Job Board
                                </a>
                            </li>
                        @endif
                    @endauth
                </ul>

                <ul class="navbar-nav ms-auto align-items-lg-center gap-2 mt-2 mt-lg-0">
                    @guest
                        <li class="nav-item">
                            <a class="nav-link" href="{{ route('login') }}">
                                Log In
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="btn btn-success btn-sm px-4 py-2 rounded-pill" href="{{ route('register') }}">
                                <i class="bi bi-person-plus me-1"></i>Get Started
                            </a>
                        </li>
                    @else
                        @if(Auth::user()->isDonor() && Auth::user()->is_verified)
                            <li class="nav-item d-none d-xl-block">
                                <a class="btn btn-sm btn-success rounded-pill px-3 py-2" href="{{ route('donor.listings.create') }}">
                                    <i class="bi bi-plus-circle me-1"></i>List Food
                                </a>
                            </li>
                        @endif

                        <!-- Notification Bell Dropdown -->
                        @php
                            $sbUnreadCount = Auth::user()->unreadNotifications()->count();
                            $sbRecentNotifications = Auth::user()->notifications()->latest()->take(5)->get();
                        @endphp
                        <li class="nav-item dropdown">
                            <a class="nav-link sb-icon-btn position-relative" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false" title="Notifications">
                                <i class="bi bi-bell-fill"></i>
                                @if($sbUnreadCount > 0)
                                    <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-2 border-white" style="font-size: 0.62rem;">
                                        {{ $sbUnreadCount > 9 ? '9+' : $sbUnreadCount }}
                                    </span>
                                @endif
                            </a>
                            <div class="dropdown-menu dropdown-menu-end mt-2 p-0 overflow-hidden" style="width: 340px; max-width: 92vw;">
                                <div class="px-3 py-2 border-bottom bg-light d-flex justify-content-between align-items-center">
                                    <span class="fw-bold small text-dark">Notifications ({{ $sbUnreadCount }} unread)</span>
                                    @if($sbUnreadCount > 0)
                                        <form method="POST" action="{{ route('notifications.read-all') }}">
                                            @csrf
                                            <button type="submit" class="btn btn-link btn-sm p-0 text-success text-decoration-none small fw-semibold">Mark all read</button>
                                        </form>
                                    @endif
                                </div>
                                <div style="max-height: 310px; overflow-y: auto;">
                                    @forelse($sbRecentNotifications as $n)
                                        @php
                                            $nd = $n->data ?? [];
                                            $nColor = $nd['color'] ?? 'success';
                                        @endphp
                                        <form method="POST" action="{{ route('notifications.read', $n->id) }}">
                                            @csrf
                                            <input type="hidden" name="redirect" value="1">
                                            <button type="submit" class="dropdown-item rounded-0 px-3 py-2 border-bottom text-start {{ $n->read_at === null ? 'bg-success bg-opacity-10' : '' }}" style="white-space: normal;">
                                                <div class="d-flex gap-2 align-items-start">
                                                    <span class="rounded-circle bg-{{ $nColor }} bg-opacity-10 text-{{ $nColor }} d-inline-flex align-items-center justify-content-center flex-shrink-0 mt-1" style="width:30px;height:30px;">
                                                        <i class="bi {{ $nd['icon'] ?? 'bi-bell-fill' }} small"></i>
                                                    </span>
                                                    <div class="small">
                                                        <div class="fw-bold text-dark">{{ $nd['title'] ?? 'Update' }}</div>
                                                        <div class="text-muted">{{ \Illuminate\Support\Str::limit($nd['message'] ?? '', 85) }}</div>
                                                        <div class="text-muted mt-1" style="font-size: 0.7rem;">{{ $n->created_at?->diffForHumans() }}</div>
                                                    </div>
                                                </div>
                                            </button>
                                        </form>
                                    @empty
                                        <div class="p-4 text-center text-muted small">
                                            <i class="bi bi-bell-slash d-block fs-4 mb-1 opacity-50"></i>
                                            No notifications yet.
                                        </div>
                                    @endforelse
                                </div>
                                <a href="{{ route('notifications.index') }}" class="d-block text-center py-2 small fw-semibold text-success text-decoration-none bg-light">
                                    View All Notifications &rarr;
                                </a>
                            </div>
                        </li>

                        <!-- User Profile Pill Dropdown -->
                        <li class="nav-item dropdown">
                            <a class="nav-link sb-user-pill dropdown-toggle d-flex align-items-center gap-2" href="#" role="button" data-bs-toggle="dropdown">
                                <span class="sb-avatar">
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </span>
                                <span class="d-none d-xl-inline fw-semibold text-dark" style="max-width: 130px; overflow: hidden; text-overflow: ellipsis;">
                                    {{ Str::words(Auth::user()->name, 2, '') }}
                                </span>
                                <span class="badge badge-role badge-{{ Auth::user()->role?->slug ?? 'default' }} d-none d-xxl-inline-flex">
                                    {{ Auth::user()->role?->slug }}
                                </span>
                            </a>
                            <ul class="dropdown-menu dropdown-menu-end mt-2" style="min-width: 230px;">
                                <li class="px-3 py-2 border-bottom mb-1">
                                    <div class="fw-bold text-dark">{{ Auth::user()->name }}</div>
                                    <div class="small text-muted text-truncate">{{ Auth::user()->email }}</div>
                                    <span class="badge badge-role badge-{{ Auth::user()->role?->slug ?? 'default' }} mt-2">
                                        {{ Auth::user()->role?->name ?? 'User' }}
                                    </span>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('profile.show') }}">
                                        <i class="bi bi-person-gear me-2 text-secondary"></i>My Profile
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('reports.index') }}">
                                        <i class="bi bi-shield-exclamation me-2 text-danger"></i>My Safety Reports
                                    </a>
                                </li>
                                <li>
                                    <a class="dropdown-item py-2" href="{{ route('notifications.index') }}">
                                        <i class="bi bi-bell me-2 text-success"></i>Notifications
                                    </a>
                                </li>
                                <li><hr class="dropdown-divider my-1"></li>
                                <li>
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <button type="submit" class="dropdown-item text-danger py-2">
                                            <i class="bi bi-box-arrow-right me-2"></i>Log Out
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </li>
                    @endguest
                </ul>
            </div>
        </div>
    </nav>

    <!-- Flash Messages -->
    @if(session('success') || session('error') || session('warning') || session('info'))
        <div class="container mt-3">
            @if(session('success'))
                <div class="alert sb-alert sb-alert-success alert-dismissible fade show d-flex align-items-center mb-2" role="alert">
                    <i class="bi bi-check-circle-fill me-2 fs-5"></i>
                    <div>{{ session('success') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert sb-alert sb-alert-danger alert-dismissible fade show d-flex align-items-center mb-2" role="alert">
                    <i class="bi bi-exclamation-triangle-fill me-2 fs-5"></i>
                    <div>{{ session('error') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('warning'))
                <div class="alert sb-alert sb-alert-warning alert-dismissible fade show d-flex align-items-center mb-2" role="alert">
                    <i class="bi bi-exclamation-circle-fill me-2 fs-5"></i>
                    <div>{{ session('warning') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('info'))
                <div class="alert sb-alert sb-alert-info alert-dismissible fade show d-flex align-items-center mb-2" role="alert">
                    <i class="bi bi-info-circle-fill me-2 fs-5"></i>
                    <div>{{ session('info') }}</div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif
        </div>
    @endif

    <!-- Main Content -->
    <main class="flex-grow-1">
        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="sb-footer pt-5 pb-4 mt-5">
        <div class="container">
            <div class="row g-4 pb-4 border-bottom" style="border-color: rgba(255,255,255,0.08) !important;">
                <div class="col-lg-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <img src="{{ asset('images/surplusbite-mark-dark.svg') }}" alt="SurplusBite" width="38" height="38" class="d-block flex-shrink-0">
                        <span class="d-flex flex-column lh-1">
                            <span class="fs-5 fw-extrabold text-white" style="letter-spacing: -0.03em;">SurplusBite</span>
                            <span class="text-uppercase fw-semibold" style="font-size: 0.48rem; letter-spacing: 0.14em; color: #6ee7b7; margin-top: 3px;">Rescue Surplus Food &bull; Nourish Communities</span>
                        </span>
                    </div>
                    <p class="small text-secondary mb-0" style="max-width: 320px; line-height: 1.65;">
                        Connecting surplus food from donors to charities through safe verification, live maps, and QR-confirmed community logistics.
                    </p>
                </div>
                <div class="col-6 col-lg-2">
                    <h6 class="text-white fw-bold small text-uppercase mb-3">Discover</h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <li><a href="{{ route('discover.index') }}">Explore Food</a></li>
                        <li><a href="{{ route('discover.map') }}">Interactive Map</a></li>
                        <li><a href="{{ route('impact.index') }}">Impact Tracker</a></li>
                    </ul>
                </div>
                <div class="col-6 col-lg-3">
                    <h6 class="text-white fw-bold small text-uppercase mb-3">Trust &amp; Safety</h6>
                    <ul class="list-unstyled small d-grid gap-2 mb-0">
                        <li><a href="{{ route('food-safety.guidelines') }}">Food Safety Guidelines</a></li>
                        @auth
                            <li><a href="{{ route('reports.create') }}">Report Safety Issue</a></li>
                            <li><a href="{{ route('notifications.index') }}">Notifications</a></li>
                        @else
                            <li><a href="{{ route('register') }}">Become a Partner</a></li>
                            <li><a href="{{ route('login') }}">Sign In</a></li>
                        @endauth
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h6 class="text-white fw-bold small text-uppercase mb-3">Mission Metrics</h6>
                    <div class="p-3 rounded-3 small" style="background: rgba(255,255,255,0.04); border: 1px solid rgba(255,255,255,0.08);">
                        <div class="text-white fw-semibold mb-1"><i class="bi bi-patch-check-fill text-success me-1"></i>Two-Stage QR Handover</div>
                        <div class="text-secondary">Every rescue is time-stamped, safety-declared, and logged for transparent CO<sub>2</sub> reporting.</div>
                    </div>
                </div>
            </div>
            <div class="d-flex flex-wrap justify-content-between align-items-center pt-3 small text-secondary gap-2">
                <span>&copy; {{ date('Y') }} <strong class="text-white">SurplusBite</strong>. All rights reserved.</span>
                <span>Built for zero food waste &amp; community care.</span>
            </div>
        </div>
    </footer>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <!-- Leaflet 1.9.4 JS -->
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    @stack('scripts')
</body>
</html>
