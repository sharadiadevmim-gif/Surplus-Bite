@extends('layouts.app')

@section('title', 'Food Safety Guidelines – SurplusBite')

@section('content')
<div class="container py-4">
    <!-- Hero -->
    <div class="sb-glass-header p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4">
            <div class="col-lg-8">
                <h1 class="fw-bold text-dark mb-2">SurplusBite Food Safety &amp; Hygiene Guidelines</h1>
                <p class="text-secondary mb-0">
                    Every donor, charity, and volunteer on SurplusBite follows strict temperature, packaging, allergen, and transit protocols to ensure rescued food remains safe and wholesome.
                </p>
            </div>
            <div class="col-lg-4 text-lg-end">
                @auth
                    <a href="{{ route('reports.create') }}" class="btn btn-danger rounded-pill px-4 shadow-sm">
                        <i class="bi bi-shield-exclamation me-1"></i>Report a Safety Concern
                    </a>
                @else
                    <a href="{{ route('login') }}" class="btn btn-success rounded-pill px-4 shadow-sm">
                        Sign In to Report Issue
                    </a>
                @endauth
            </div>
        </div>
    </div>

    <!-- Temperature Control Cards -->
    <div class="sb-glass-header px-3 py-2 d-inline-block mb-3">
        <h4 class="fw-bold mb-0"><i class="bi bi-thermometer-half text-info me-2"></i>1. Safe Storage Temperature Thresholds</h4>
    </div>
    <div class="row g-3 mb-4">
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 border-top border-4 border-info">
                <div class="fs-2 text-info mb-2"><i class="bi bi-snow2"></i></div>
                <h6 class="fw-bold">Frozen Foods</h6>
                <div class="fs-4 fw-bold text-info mb-2">&le; &minus;18&deg;C</div>
                <p class="small text-muted mb-0">Keep solidly frozen until handover. Do not refreeze thawed items without reheating safely.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 border-top border-4 border-primary">
                <div class="fs-2 text-primary mb-2"><i class="bi bi-thermometer-snow"></i></div>
                <h6 class="fw-bold">Refrigerated</h6>
                <div class="fs-4 fw-bold text-primary mb-2">&le; 4&deg;C</div>
                <p class="small text-muted mb-0">Dairy, cooked meats, salads, and fresh prepared meals must stay chilled during storage &amp; transport.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 border-top border-4 border-danger">
                <div class="fs-2 text-danger mb-2"><i class="bi bi-fire"></i></div>
                <h6 class="fw-bold">Hot Holding</h6>
                <div class="fs-4 fw-bold text-danger mb-2">&ge; 60&deg;C</div>
                <p class="small text-muted mb-0">Freshly cooked hot dishes should be delivered inside insulated thermal bags within 2 hours.</p>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4 border-top border-4 border-warning">
                <div class="fs-2 text-warning mb-2"><i class="bi bi-box-seam"></i></div>
                <h6 class="fw-bold">Room Temperature</h6>
                <div class="fs-4 fw-bold text-warning mb-2">Sealed &amp; Dry</div>
                <p class="small text-muted mb-0">Bakery items, unpeeled produce, and canned goods. Avoid direct sunlight or damp storage.</p>
            </div>
        </div>
    </div>

    <!-- Role Checklists -->
    <div class="row g-4 mb-4">
        <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold text-success mb-3"><i class="bi bi-shop me-2"></i>2. Donor Checklist</h5>
                <ul class="small text-secondary ps-3 mb-0">
                    <li class="mb-2">Only list surplus food that was never served directly to customers' plates.</li>
                    <li class="mb-2">Declare accurate preparation times, strict expiry deadlines, and storage conditions.</li>
                    <li class="mb-2">Use food-grade sealed, boxed, or hygienically wrapped containers.</li>
                    <li class="mb-2">Tag common allergens (nuts, dairy, gluten, shellfish) accurately in dietary tags &amp; notes.</li>
                    <li>Confirm the mandatory safety declaration on every listing.</li>
                </ul>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold text-info mb-3"><i class="bi bi-bicycle me-2"></i>3. Volunteer Transport Rules</h5>
                <ul class="small text-secondary ps-3 mb-0">
                    <li class="mb-2">Verify donor pickup QR code (<code>PU-...</code>) before leaving the pickup point.</li>
                    <li class="mb-2">Keep refrigerated and hot items separated using insulated cooler or thermal bags.</li>
                    <li class="mb-2">Minimize transit time and never leave food unattended in warm vehicles.</li>
                    <li class="mb-2">If delayed (e.g., flat tire), report a recoverable issue immediately for reassignment.</li>
                    <li>Verify NGO dropoff QR code (<code>DO-...</code>) upon handover.</li>
                </ul>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card h-100 border-0 rounded-4 shadow-sm p-4">
                <h5 class="fw-bold text-primary mb-3"><i class="bi bi-house-heart me-2"></i>4. NGO Inspection Rules</h5>
                <ul class="small text-secondary ps-3 mb-0">
                    <li class="mb-2">Inspect packaging integrity, temperature, smell, and expiry timestamp upon arrival.</li>
                    <li class="mb-2">Only display your Dropoff QR code once food passes visual &amp; safety inspection.</li>
                    <li class="mb-2">Move chilled or frozen donations immediately into cold storage.</li>
                    <li class="mb-2">Clearly communicate allergen information to beneficiaries before serving.</li>
                    <li>Submit a safety violation report with evidence photo if food arrives compromised.</li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Danger Zone Banner -->
    <div class="alert alert-danger border-0 rounded-4 shadow-sm p-4 d-flex flex-wrap align-items-center justify-content-between gap-3 mb-0">
        <div>
            <h6 class="fw-bold mb-1"><i class="bi bi-exclamation-octagon-fill me-2"></i>Temperature Danger Zone: 5&deg;C &ndash; 60&deg;C</h6>
            <p class="small mb-0">Perishable food left inside the danger zone for more than <strong>2 hours</strong> must not be redistributed or consumed. SurplusBite's automated expiry scheduler (Feature 4) archives expired listings every minute.</p>
        </div>
        @auth
            <a href="{{ route('reports.index') }}" class="btn btn-outline-danger rounded-pill px-4 flex-shrink-0">
                View My Reports
            </a>
        @endauth
    </div>
</div>
@endsection
