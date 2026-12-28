@extends('layouts.app')

@section('title', 'SurplusBite – Food Donation & Waste Management Platform')

@push('styles')
<style>
    .sb-hero {
        background: linear-gradient(110deg, rgba(255, 255, 255, 0.52) 0%, rgba(240, 253, 244, 0.30) 60%, rgba(255, 255, 255, 0.20) 100%);
        border-bottom: 1px solid rgba(255, 255, 255, 0.65);
        min-height: calc(100vh - 68px);
        display: flex;
        align-items: center;
    }
    .sb-hero-glass {
        background: rgba(255, 255, 255, 0.80);
        backdrop-filter: blur(14px);
        -webkit-backdrop-filter: blur(14px);
        border: 1px solid rgba(255, 255, 255, 0.78);
        border-radius: 24px;
        box-shadow: 0 20px 44px -18px rgba(15, 23, 42, 0.16);
    }
    .sb-section-pill {
        display: inline-block;
        background: rgba(255, 255, 255, 0.84);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.75);
        border-radius: 20px;
        padding: 1.25rem 2rem;
        box-shadow: 0 10px 26px -12px rgba(15, 23, 42, 0.12);
    }
    .sb-hero-title {
        font-size: clamp(2.25rem, 4.4vw, 3.6rem);
        font-weight: 800;
        letter-spacing: -0.04em;
        line-height: 1.08;
    }
    .sb-impact-panel {
        background: linear-gradient(160deg, #064e3b 0%, #065f46 58%, #047857 100%);
        border-radius: 24px;
        color: #fff;
        box-shadow: 0 26px 48px -18px rgba(6, 78, 59, 0.45);
        position: relative;
        overflow: hidden;
    }
    .sb-impact-panel::before {
        content: '';
        position: absolute;
        inset: 0;
        background: radial-gradient(circle at 90% 10%, rgba(110, 231, 183, 0.25), transparent 55%);
        pointer-events: none;
    }
    .sb-impact-tile {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 16px;
        backdrop-filter: blur(8px);
        transition: background-color 0.2s ease, transform 0.2s ease;
    }
    .sb-impact-tile:hover {
        background: rgba(255, 255, 255, 0.16);
        transform: translateY(-2px);
    }
    .sb-step-num {
        width: 44px;
        height: 44px;
        border-radius: 14px;
        background: var(--sb-primary-soft);
        color: var(--sb-primary-dark);
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: 1px solid #a7f3d0;
    }
    .sb-cta-band {
        background: linear-gradient(125deg, #064e3b 0%, #047857 100%);
        border-radius: 24px;
        box-shadow: 0 20px 40px -16px rgba(6, 78, 59, 0.4);
    }
</style>
@endpush

@section('content')
<!-- Hero Section -->
<section class="sb-hero py-5">
    <div class="container py-lg-5">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <div class="sb-hero-glass p-4 p-md-5">
                    <div class="d-inline-flex align-items-center gap-2 px-3 py-2 rounded-pill bg-success bg-opacity-10 border border-success-subtle text-success fw-bold small mb-4">
                        <i class="bi bi-patch-check-fill"></i>
                        <span>Sustainable Surplus Food Redistribution</span>
                    </div>

                    <h1 class="sb-hero-title text-dark mb-4">
                        Rescue Surplus Food,<br>
                        <span style="color: var(--sb-primary);">Nourish Communities.</span>
                    </h1>

                    <p class="lead text-secondary mb-4" style="max-width: 580px; line-height: 1.7;">
                        SurplusBite connects commercial food donors with verified charities through live Leaflet maps, concurrency-safe claiming, automated expiry tracking, and two-stage QR handover verification.
                    </p>

                    <div class="d-flex flex-wrap gap-3 mb-4">
                        @guest
                            <a href="{{ route('register') }}" class="btn btn-success btn-lg px-4 py-3 rounded-pill">
                                <i class="bi bi-box2-heart me-2"></i>Join the Movement
                            </a>
                            <a href="{{ route('discover.index') }}" class="btn btn-outline-success btn-lg px-4 py-3 rounded-pill">
                                <i class="bi bi-search me-2"></i>Browse Donations
                            </a>
                            <a href="{{ route('login') }}" class="btn btn-light border btn-lg px-4 py-3 rounded-pill text-dark">
                                Sign In
                            </a>
                        @else
                            <a href="{{ route('dashboard') }}" class="btn btn-success btn-lg px-4 py-3 rounded-pill">
                                <i class="bi bi-speedometer2 me-2"></i>Open Dashboard
                            </a>
                            <a href="{{ route('discover.map') }}" class="btn btn-outline-success btn-lg px-4 py-3 rounded-pill">
                                <i class="bi bi-map me-2"></i>Open Food Map
                            </a>
                        @endguest
                    </div>

                    <div class="d-flex flex-wrap gap-4 small text-secondary fw-medium pt-1">
                        <span><i class="bi bi-shield-check text-success me-1"></i>Verified Partners</span>
                        <span><i class="bi bi-qr-code-scan text-success me-1"></i>QR Handover Security</span>
                        <span><i class="bi bi-clock-history text-success me-1"></i>Auto-Expiry Guard</span>
                    </div>
                </div>
            </div>

            <!-- Live Impact Glass Card -->
            <div class="col-lg-5">
                <div class="sb-impact-panel p-4 p-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-4 position-relative">
                        <div>
                            <div class="small text-uppercase fw-bold" style="color: #a7f3d0; letter-spacing: 0.08em;">Live Metrics</div>
                            <h5 class="fw-bold mb-0 text-white">Platform Impact</h5>
                        </div>
                        <a href="{{ route('impact.index') }}" class="btn btn-sm rounded-pill px-3 text-white" style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.22);">
                            Charts &rarr;
                        </a>
                    </div>

                    <div class="row g-3 position-relative">
                        <div class="col-6">
                            <div class="sb-impact-tile p-3">
                                <small class="text-uppercase fw-semibold d-block mb-1" style="color: #a7f3d0; font-size: 0.68rem; letter-spacing: 0.06em;">Food Saved</small>
                                <div class="fs-3 fw-extrabold text-white" style="font-variant-numeric: tabular-nums;">{{ number_format($stats['total_kg_saved'] ?? 0, 1) }} <span class="fs-6 fw-normal opacity-75">kg</span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="sb-impact-tile p-3">
                                <small class="text-uppercase fw-semibold d-block mb-1" style="color: #a7f3d0; font-size: 0.68rem; letter-spacing: 0.06em;">Meals Provided</small>
                                <div class="fs-3 fw-extrabold text-white" style="font-variant-numeric: tabular-nums;">{{ number_format($stats['total_meals'] ?? 0) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="sb-impact-tile p-3">
                                <small class="text-uppercase fw-semibold d-block mb-1" style="color: #a7f3d0; font-size: 0.68rem; letter-spacing: 0.06em;">Completed Drops</small>
                                <div class="fs-3 fw-extrabold text-white" style="font-variant-numeric: tabular-nums;">{{ number_format($stats['completed_donations'] ?? 0) }}</div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="sb-impact-tile p-3">
                                <small class="text-uppercase fw-semibold d-block mb-1" style="color: #a7f3d0; font-size: 0.68rem; letter-spacing: 0.06em;">Active Listings</small>
                                <div class="fs-3 fw-extrabold text-white" style="font-variant-numeric: tabular-nums;">{{ number_format($stats['available_listings'] ?? 0) }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 pt-3 d-flex align-items-center justify-content-between small position-relative" style="border-top: 1px solid rgba(255,255,255,0.14); color: #d1fae5;">
                        <span><i class="bi bi-broadcast me-1"></i>Updated from verified deliveries</span>
                        <a href="{{ route('discover.map') }}" class="text-white fw-semibold text-decoration-none">View Map &rarr;</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- How It Works -->
<section class="py-5">
    <div class="container py-lg-3">
        <div class="text-center mb-5">
            <div class="sb-section-pill">
                <span class="badge bg-success bg-opacity-10 text-success rounded-pill px-3 py-2 fw-bold small mb-2">Simple Workflow</span>
                <h2 class="fw-bold text-dark mb-2" style="letter-spacing: -0.025em;">How SurplusBite Works</h2>
                <p class="text-secondary mb-0 mx-auto" style="max-width: 560px;">From kitchen surplus to community meals in four transparent, verified steps.</p>
            </div>
        </div>

        <div class="row g-3">
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-4 h-100">
                    <div class="sb-step-num mb-3">01</div>
                    <h6 class="fw-bold text-dark mb-2">Donors List Surplus</h6>
                    <p class="text-muted small mb-0">Verified restaurants &amp; bakeries post quantities, storage conditions, map pin, and expiry deadline.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-4 h-100">
                    <div class="sb-step-num mb-3">02</div>
                    <h6 class="fw-bold text-dark mb-2">NGOs Discover &amp; Claim</h6>
                    <p class="text-muted small mb-0">Charities filter by dietary tags &amp; distance on the live map and submit atomic claim requests.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-4 h-100">
                    <div class="sb-step-num mb-3">03</div>
                    <h6 class="fw-bold text-dark mb-2">QR-Verified Delivery</h6>
                    <p class="text-muted small mb-0">Volunteers accept runs and scan unique Pickup &amp; Dropoff QR codes to confirm every handover.</p>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="card stat-card p-4 h-100">
                    <div class="sb-step-num mb-3">04</div>
                    <h6 class="fw-bold text-dark mb-2">Impact Tracked Live</h6>
                    <p class="text-muted small mb-0">Completed rescues automatically log kg saved, meals delivered, and CO<sub>2</sub> emissions prevented.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- 3 Ecosystem Pillars -->
<section class="py-4">
    <div class="container">
        <div class="text-center mb-5">
            <div class="sb-section-pill">
                <h2 class="fw-bold text-dark mb-2" style="letter-spacing: -0.025em;">Three Roles, One Sustainable Mission</h2>
                <p class="text-secondary mb-0">Purpose-built portals for every participant in the food rescue ecosystem.</p>
            </div>
        </div>

        <div class="row g-4">
            <!-- Food Donors -->
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 rounded-4 stat-card">
                    <div class="sb-icon-tile bg-success bg-opacity-10 text-success mb-3" style="width: 54px; height: 54px; font-size: 1.5rem;">
                        <i class="bi bi-shop"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Food Donors</h5>
                    <p class="text-muted small mb-4">Restaurants, hotels, supermarkets, and banquet halls list surplus meals with safety checklists and pickup windows.</p>
                    <ul class="list-unstyled small text-secondary d-grid gap-2 mb-0 mt-auto">
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Automated expiry protection</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Food safety declaration</li>
                        <li><i class="bi bi-check-circle-fill text-success me-2"></i>Unique Pickup QR codes</li>
                    </ul>
                </div>
            </div>

            <!-- NGOs / Food Banks -->
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 rounded-4 stat-card">
                    <div class="sb-icon-tile bg-warning bg-opacity-10 text-warning mb-3" style="width: 54px; height: 54px; font-size: 1.5rem;">
                        <i class="bi bi-heart-pulse"></i>
                    </div>
                    <h5 class="fw-bold mb-2">NGOs &amp; Charities</h5>
                    <p class="text-muted small mb-4">Verified charities discover nearby donations on interactive maps, filter by dietary needs, and claim securely.</p>
                    <ul class="list-unstyled small text-secondary d-grid gap-2 mb-0 mt-auto">
                        <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Map-based food discovery</li>
                        <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Dietary &amp; allergen filters</li>
                        <li><i class="bi bi-check-circle-fill text-warning me-2"></i>Verified Dropoff QR codes</li>
                    </ul>
                </div>
            </div>

            <!-- Volunteers -->
            <div class="col-md-4">
                <div class="card h-100 p-4 border-0 rounded-4 stat-card">
                    <div class="sb-icon-tile bg-info bg-opacity-10 text-info mb-3" style="width: 54px; height: 54px; font-size: 1.5rem;">
                        <i class="bi bi-bicycle"></i>
                    </div>
                    <h5 class="fw-bold mb-2">Volunteer Drivers</h5>
                    <p class="text-muted small mb-4">Community couriers claim open runs, follow pickup-to-dropoff route maps, and confirm handovers with QR scanning.</p>
                    <ul class="list-unstyled small text-secondary d-grid gap-2 mb-0 mt-auto">
                        <li><i class="bi bi-check-circle-fill text-info me-2"></i>Live route &amp; job board</li>
                        <li><i class="bi bi-check-circle-fill text-info me-2"></i>Camera QR scanner support</li>
                        <li><i class="bi bi-check-circle-fill text-info me-2"></i>Proof photo confirmation</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Bottom CTA Band -->
<section class="py-5">
    <div class="container">
        <div class="sb-cta-band p-4 p-md-5 text-white d-flex flex-wrap justify-content-between align-items-center gap-4">
            <div>
                <h3 class="fw-bold mb-2" style="letter-spacing: -0.02em;">Ready to Turn Surplus Into Hope?</h3>
                <p class="mb-0" style="color: #d1fae5; max-width: 560px;">Explore live food rescues on the map, review our safety standards, or create an account to start contributing today.</p>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('food-safety.guidelines') }}" class="btn btn-lg rounded-pill px-4 text-white" style="background: rgba(255,255,255,0.14); border: 1px solid rgba(255,255,255,0.28);">
                    Safety Guidelines
                </a>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold text-success shadow">
                        Get Started Free &rarr;
                    </a>
                @else
                    <a href="{{ route('discover.index') }}" class="btn btn-light btn-lg rounded-pill px-4 fw-bold text-success shadow">
                        Explore Food &rarr;
                    </a>
                @endguest
            </div>
        </div>
    </div>
</section>
@endsection
