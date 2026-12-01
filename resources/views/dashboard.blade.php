
@extends('layouts.app')

@section('title', 'Dashboard | PNB Kitchenmate')

@section('content')
<style>
    /* Statistics Header */

.stats-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    gap: 15px;
    flex-wrap: wrap;
}

.stats-header h5 {
    color: var(--pnb-navy);
    font-size: 17px;
}

.stats-header p {
    font-size: 12px;
}

.period-filter {
    display: flex;
    align-items: center;
    gap: 9px;
    background: #fff;
    padding: 5px 10px;
    border: 1px solid #e5eaf0;
    border-radius: 9px;
    color: var(--pnb-navy);
}

.period-filter select {
    border: none;
    box-shadow: none;
    font-size: 12px;
    font-weight: 600;
    min-width: 125px;
    cursor: pointer;
}

/* Statistics Cards */

.stat-card {
    background: #fff;
    padding: 20px;
    border-radius: 13px;
    border: 1px solid #e9edf2;
    box-shadow: 0 4px 15px rgba(20,40,70,.04);
    height: 100%;
    min-height: 190px;
    transition: all .25s ease;
    position: relative;
    overflow: hidden;
}

.stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 12px 25px rgba(20,40,70,.09);
}

.stat-top {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 17px;
}

.stat-icon {
    width: 44px;
    height: 44px;
    border-radius: 11px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 21px;
}

.stat-label {
    font-size: 10px;
    font-weight: 700;
    letter-spacing: 1px;
    color: #8995a5;
}

.stat-card h2 {
    font-size: 32px;
    font-weight: 800;
    color: var(--pnb-text);
    margin-bottom: 3px;
}

.stat-card p {
    font-size: 12px;
    color: var(--pnb-muted);
    margin-bottom: 14px;
}

.stat-footer {
    border-top: 1px solid #edf0f4;
    padding-top: 11px;
    font-size: 11px;
    font-weight: 600;
    color: #778494;
}

.stat-footer i {
    margin-right: 5px;
}

/* Card Colors */

.incoming-stat {
    border-left: 4px solid #c51f32;
}

.incoming-stat .stat-icon {
    background: #fcebed;
    color: #c51f32;
}

.inside-stat {
    border-left: 4px solid #2475b9;
}

.inside-stat .stat-icon {
    background: #e9f2fc;
    color: #2475b9;
}

.exited-stat {
    border-left: 4px solid #20976b;
}

.exited-stat .stat-icon {
    background: #e6f6ef;
    color: #20976b;
}

.pending-stat {
    border-left: 4px solid #dc9231;
}

.pending-stat .stat-icon {
    background: #fff3e2;
    color: #dc9231;
}

@media(max-width: 767px) {
    .stats-header {
        align-items: flex-start;
        flex-direction: column;
    }

    .period-filter {
        width: 100%;
    }

    .period-filter select {
        flex: 1;
    }
}
    </style>

<nav class="navbar pnb-navbar">
    <div class="container-fluid px-3 px-md-4">

        <a class="navbar-brand d-flex align-items-center gap-3"
           href="{{ route('dashboard') }}">

            <img src="{{ asset('assets/pnb_logo.JPG') }}"
                 alt="PNB Kitchenmate"
                 class="pnb-logo">

            <div class="brand-text">
                <h5 class="mb-0 fw-bold">PNB KITCHENMATE</h5>
                <small>Gate Management System</small>
            </div>
        </a>

        <div class="d-flex align-items-center gap-2 gap-md-3">

            @if(auth()->user()->isAdmin())
                <a href="{{ route('admin.users.index') }}"
                   class="nav-action d-none d-sm-inline-flex">
                    <i class="bi bi-gear"></i>
                    Settings
                </a>

                <a href="{{ route('admin.grpo-series.index') }}"
                class="nav-action d-none d-sm-inline-flex">
                    <i class="bi bi-list-ol"></i>
                    GRPO Series Master
                </a>
            @endif

            <div class="user-info d-none d-md-flex align-items-center gap-2">
                <div class="user-avatar">
                    {{ strtoupper(substr(auth()->user()->name, 0, 1)) }}
                </div>
                <div>
                    <div class="user-name">
                        {{ auth()->user()->name }}
                    </div>
                    <small>Logged In</small>
                </div>
            </div>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="logout-btn" type="submit">
                    <i class="bi bi-box-arrow-right"></i>
                    <span class="d-none d-sm-inline">Logout</span>
                </button>
            </form>

        </div>
    </div>
</nav>

<div class="dashboard-wrapper">

    <div class="container-fluid px-3 px-md-4 py-4">

        {{-- Welcome Section --}}
        {{-- <div class="welcome-section mb-4">

            <div>
                <div class="welcome-label">
                    <span class="status-dot"></span>
                    GATE OPERATIONS
                </div>

                <h2 class="welcome-title">
                    Welcome back, {{ auth()->user()->name }}!
                </h2>

                <p class="welcome-description">
                    Manage vehicle movements, gate entries and exit
                    operations from one centralized dashboard.
                </p>
            </div>

            <div class="dashboard-date">
                <div class="date-icon">
                    <i class="bi bi-calendar3"></i>
                </div>
                <div>
                    <small>Today's Date</small>
                    <strong>{{ now()->format('d M Y') }}</strong>
                </div>
            </div>

        </div> --}}
        {{-- Gate Statistics Dashboard --}}

<div class="stats-header mb-3">

    <div>
        <h5 class="fw-bold mb-1">Gate Entry Overview</h5>
        <p class="text-muted mb-0">
            Monitor incoming and outgoing vehicle movements.
        </p>
    </div>

    <form method="GET" action="{{ route('dashboard') }}"
          class="period-filter">

        <i class="bi bi-calendar-range"></i>

        <select name="period"
                class="form-select"
                onchange="this.form.submit()">

            <option value="today"
                {{ $period == 'today' ? 'selected' : '' }}>
                Today
            </option>

            <option value="week"
                {{ $period == 'week' ? 'selected' : '' }}>
                This Week
            </option>

            <option value="month"
                {{ $period == 'month' ? 'selected' : '' }}>
                This Month
            </option>

            <option value="year"
                {{ $period == 'year' ? 'selected' : '' }}>
                This Year
            </option>

        </select>
    </form>

</div>


<div class="row g-3 mb-4">

    {{-- Incoming Entry --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="stat-card incoming-stat">

            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-box-arrow-in-right"></i>
                </div>

                <span class="stat-label">TOTAL VEHICLES</span>
            </div>

            <h2>{{ $stats['incoming'] }}</h2>

            <p>Total Vehicle Entries</p>

            <div class="stat-footer">
                <i class="bi bi-arrow-down-circle"></i>
                Total Vehicles Entered
            </div>

        </div>

    </div>


    {{-- Vehicles Inside --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="stat-card inside-stat">

            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-truck"></i>
                </div>

                <span class="stat-label">INSIDE</span>
            </div>

            <h2>{{ $stats['inside'] }}</h2>

            <p>Vehicles Currently Inside</p>

            <div class="stat-footer">
                <i class="bi bi-building"></i>
                Vehicles Within Premises
            </div>

        </div>

    </div>


    {{-- Vehicles Exited --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="stat-card exited-stat">

            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-box-arrow-up-right"></i>
                </div>

                <span class="stat-label">EXITED</span>
            </div>

            <h2>{{ $stats['exited'] }}</h2>

            <p>Vehicle Exit Completed</p>

            <div class="stat-footer">
                <i class="bi bi-check-circle"></i>
                Completed Exits
            </div>

        </div>

    </div>


    {{-- Pending Out Entry --}}
    <div class="col-12 col-sm-6 col-xl-3">

        <div class="stat-card pending-stat">

            <div class="stat-top">
                <div class="stat-icon">
                    <i class="bi bi-clock-history"></i>
                </div>

                <span class="stat-label">PENDING OUT</span>
            </div>

            <h2>{{ $stats['pending_out'] }}</h2>

            <p>Pending Vehicle Exit Entries</p>

            <div class="stat-footer">
                <i class="bi bi-hourglass-split"></i>
                Waiting For Exit
            </div>

        </div>

    </div>

</div>

        {{-- Dashboard Heading --}}
        <div class="section-heading mb-3">
            <div>
                <h5>Operations Overview</h5>
                <p>Select a module to continue</p>
            </div>
            <span class="module-count">03 MODULES</span>
        </div>

        {{-- Main Dashboard Cards --}}
        <div class="row g-4">

            {{-- New Gate Entry --}}
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('gate-entries.index') }}"
                   class="module-link">

                    <div class="module-card entry-card">

                        <div class="card-top">
                            <div class="module-icon red-icon">
                                <i class="bi bi-box-arrow-in-right"></i>
                            </div>
                            <span class="module-number">01</span>
                        </div>

                        <div class="module-content">
                            <span class="module-tag">ENTRY MANAGEMENT</span>

                            <h4>New Gate Entry</h4>

                            <p>
                                Register incoming vehicles, vendor details,
                                purchase orders and SAP document information.
                            </p>
                        </div>

                        <div class="module-footer">
                            <span>Manage Gate Entry</span>
                            <span class="arrow-icon">
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>

                    </div>
                </a>
            </div>

            {{-- Gate Exit --}}
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('gate-entries.exit.index') }}"
                   class="module-link">

                    <div class="module-card exit-card">

                        <div class="card-top">
                            <div class="module-icon orange-icon">
                                <i class="bi bi-box-arrow-up-right"></i>
                            </div>
                            <span class="module-number">02</span>
                        </div>

                        <div class="module-content">
                            <span class="module-tag">EXIT MANAGEMENT</span>

                            <h4>Gate Exit</h4>

                            <p>
                                Search existing gate entries, record vehicle
                                exit details and complete exit operations.
                            </p>
                        </div>

                        <div class="module-footer">
                            <span>Manage Gate Exit</span>
                            <span class="arrow-icon">
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>

                    </div>
                </a>
            </div>

            {{-- Gate Entry History --}}
            <div class="col-12 col-md-6 col-xl-4">
                <a href="{{ route('gate-entries.history') }}"
                   class="module-link">

                    <div class="module-card history-card">

                        <div class="card-top">
                            <div class="module-icon blue-icon">
                                <i class="bi bi-clock-history"></i>
                            </div>
                            <span class="module-number">03</span>
                        </div>

                        <div class="module-content">
                            <span class="module-tag">RECORD MANAGEMENT</span>

                            <h4>Gate Entry History</h4>

                            <p>
                                View previous vehicle entries, search records,
                                apply filters and export gate history.
                            </p>
                        </div>

                        <div class="module-footer">
                            <span>View Entry History</span>
                            <span class="arrow-icon">
                                <i class="bi bi-arrow-right"></i>
                            </span>
                        </div>

                    </div>
                </a>
            </div>

        </div>

        {{-- Bottom Information Section --}}
        <div class="bottom-panel mt-4">

            <div class="row align-items-center g-3">

                <div class="col-md-8">
                    <div class="d-flex align-items-center gap-3">
                        <div class="sap-icon">
                            <i class="bi bi-database-check"></i>
                        </div>
                        <div>
                            <h6 class="mb-1 fw-bold">
                                SAP Business One Integration
                            </h6>
                            <p class="mb-0">
                                Centralized gate operations with SAP document
                                synchronization and tracking.
                            </p>
                        </div>
                    </div>
                </div>

                <div class="col-md-4 text-md-end">
                    <span class="system-label">
                        <span class="status-dot"></span>
                        GATE MANAGEMENT PORTAL
                    </span>
                </div>

            </div>

        </div>

        {{-- Footer --}}
        <div class="dashboard-footer">
            <span>© {{ date('Y') }} PNB Kitchenmate Limited.</span>
            <span>Gate Management System</span>
        </div>

    </div>
</div>

<style>
    :root {
        --pnb-red: #c51f32;
        --pnb-red-dark: #a91829;
        --pnb-navy: #173c65;
        --pnb-text: #25364b;
        --pnb-muted: #788697;
        --pnb-bg: #f4f6f9;
    }

    body {
        background: var(--pnb-bg);
        color: var(--pnb-text);
        font-family: 'Inter', 'Segoe UI', sans-serif;
    }

    /* Navbar */
    .pnb-navbar {
        background: #fff;
        min-height: 82px;
        border-bottom: 1px solid #e8ebf0;
        box-shadow: 0 3px 15px rgba(20, 40, 70, .04);
    }

    .pnb-logo {
        width: 60px;
        height: 60px;
        object-fit: contain;
    }

    .brand-text h5 {
        color: var(--pnb-navy);
        font-size: 16px;
        letter-spacing: .5px;
    }

    .brand-text small {
        color: var(--pnb-muted);
        font-size: 11px;
        letter-spacing: .4px;
    }

    .nav-action {
        text-decoration: none;
        color: var(--pnb-navy);
        background: #f1f4f8;
        border: 1px solid #e5eaf0;
        padding: 9px 14px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
        align-items: center;
        gap: 7px;
    }

    .nav-action:hover {
        background: #e8edf5;
        color: var(--pnb-red);
    }

    .user-avatar {
        width: 38px;
        height: 38px;
        background: #fce8eb;
        color: var(--pnb-red);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
    }

    .user-name {
        font-size: 13px;
        font-weight: 700;
        color: var(--pnb-text);
    }

    .user-info small {
        color: var(--pnb-muted);
        font-size: 11px;
    }

    .logout-btn {
        border: 0;
        background: var(--pnb-red);
        color: #fff;
        padding: 9px 15px;
        border-radius: 8px;
        font-size: 13px;
        font-weight: 600;
    }

    .logout-btn:hover {
        background: var(--pnb-red-dark);
    }

    /* Dashboard */
    .dashboard-wrapper {
        min-height: calc(100vh - 82px);
    }

    .welcome-section {
        background: linear-gradient(115deg, #173c65, #244e79);
        color: white;
        border-radius: 16px;
        padding: 30px 32px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 20px;
        position: relative;
        overflow: hidden;
    }

    .welcome-section::after {
        content: '';
        position: absolute;
        width: 260px;
        height: 260px;
        border: 35px solid rgba(255,255,255,.05);
        border-radius: 50%;
        right: 17%;
        top: -150px;
        pointer-events: none;
    }

    .welcome-label {
        color: #f5c5ca;
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 1.5px;
        margin-bottom: 12px;
    }

    .status-dot {
        display: inline-block;
        width: 7px;
        height: 7px;
        background: #2dbd78;
        border-radius: 50%;
        margin-right: 5px;
    }

    .welcome-title {
        font-size: clamp(22px, 3vw, 30px);
        font-weight: 700;
        margin-bottom: 9px;
    }

    .welcome-description {
        color: #d1dce8;
        font-size: 13px;
        margin-bottom: 0;
        max-width: 600px;
        line-height: 1.7;
    }

    .dashboard-date {
        background: rgba(255,255,255,.11);
        border: 1px solid rgba(255,255,255,.17);
        padding: 13px 17px;
        border-radius: 10px;
        display: flex;
        align-items: center;
        gap: 12px;
        min-width: 165px;
        z-index: 1;
    }

    .date-icon {
        font-size: 24px;
        color: #fff;
    }

    .dashboard-date small {
        display: block;
        color: #d1dce8;
        font-size: 11px;
    }

    .dashboard-date strong {
        font-size: 14px;
    }

    /* Section heading */
    .section-heading {
        display: flex;
        justify-content: space-between;
        align-items: center;
    }

    .section-heading h5 {
        font-size: 17px;
        font-weight: 700;
        margin-bottom: 4px;
    }

    .section-heading p {
        font-size: 12px;
        color: var(--pnb-muted);
        margin: 0;
    }

    .module-count {
        background: #fff;
        border: 1px solid #e8ebf0;
        color: var(--pnb-navy);
        padding: 7px 12px;
        border-radius: 7px;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .6px;
    }

    /* Cards */
    .module-link {
        display: block;
        height: 100%;
        color: inherit;
        text-decoration: none;
    }

    .module-card {
        height: 100%;
        min-height: 285px;
        background: #fff;
        padding: 24px;
        border-radius: 13px;
        border: 1px solid #e9edf2;
        box-shadow: 0 4px 15px rgba(20, 40, 70, .035);
        display: flex;
        flex-direction: column;
        transition: all .25s ease;
        position: relative;
        overflow: hidden;
    }

    .module-card::before {
        content: '';
        height: 3px;
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        background: var(--accent);
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .25s ease;
    }

    .entry-card { --accent: var(--pnb-red); }
    .exit-card { --accent: #df8730; }
    .history-card { --accent: #2869a5; }

    .module-link:hover .module-card {
        transform: translateY(-5px);
        border-color: #dfe5ec;
        box-shadow: 0 14px 30px rgba(20, 40, 70, .10);
    }

    .module-link:hover .module-card::before {
        transform: scaleX(1);
    }

    .card-top {
        display: flex;
        align-items: center;
        justify-content: space-between;
        margin-bottom: 25px;
    }

    .module-icon {
        width: 55px;
        height: 55px;
        display: flex;
        align-items: center;
        justify-content: center;
        border-radius: 12px;
        font-size: 25px;
    }

    .red-icon {
        background: #fcebed;
        color: var(--pnb-red);
    }

    .orange-icon {
        background: #fff1e3;
        color: #d77c24;
    }

    .blue-icon {
        background: #e9f1fa;
        color: #2869a5;
    }

    .module-number {
        font-size: 29px;
        font-weight: 700;
        color: #edf0f4;
    }

    .module-tag {
        font-size: 10px;
        letter-spacing: 1px;
        font-weight: 700;
        color: var(--accent);
    }

    .module-content h4 {
        font-size: 19px;
        font-weight: 700;
        margin: 9px 0 10px;
        color: var(--pnb-text);
    }

    .module-content p {
        color: var(--pnb-muted);
        font-size: 12px;
        line-height: 1.8;
        margin-bottom: 22px;
    }

    .module-footer {
        margin-top: auto;
        padding-top: 15px;
        border-top: 1px solid #edf0f4;
        display: flex;
        justify-content: space-between;
        align-items: center;
        color: var(--accent);
        font-size: 12px;
        font-weight: 700;
    }

    .arrow-icon {
        width: 30px;
        height: 30px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        background: #f3f5f8;
        transition: all .2s ease;
    }

    .module-link:hover .arrow-icon {
        background: var(--accent);
        color: #fff;
        transform: translateX(3px);
    }

    /* Bottom panel */
    .bottom-panel {
        background: #fff;
        padding: 21px 24px;
        border: 1px solid #e9edf2;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(20, 40, 70, .03);
    }

    .sap-icon {
        width: 45px;
        height: 45px;
        background: #eaf1f8;
        color: var(--pnb-navy);
        display: flex;
        justify-content: center;
        align-items: center;
        border-radius: 10px;
        font-size: 21px;
        flex-shrink: 0;
    }

    .bottom-panel h6 {
        font-size: 13px;
        color: var(--pnb-navy);
    }

    .bottom-panel p {
        font-size: 11px;
        color: var(--pnb-muted);
        line-height: 1.6;
    }

    .system-label {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: .7px;
        color: var(--pnb-navy);
    }

    /* Footer */
    .dashboard-footer {
        display: flex;
        justify-content: space-between;
        gap: 10px;
        padding: 22px 2px 5px;
        color: #929daa;
        font-size: 11px;
    }

    @media(max-width: 767px) {
        .welcome-section {
            padding: 23px 19px;
            align-items: flex-start;
            flex-direction: column;
        }

        .dashboard-date {
            min-width: 100%;
        }

        .module-card {
            min-height: 265px;
        }

        .pnb-logo {
            width: 48px;
            height: 48px;
        }

        .brand-text h5 {
            font-size: 13px;
        }

        .brand-text small {
            font-size: 10px;
        }

        .dashboard-footer {
            flex-direction: column;
            text-align: center;
        }
    }
</style>

@endsection
