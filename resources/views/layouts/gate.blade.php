
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'SAP Gate Entry')</title>
    <link rel="icon" type="image/png"
      href="{{ asset('assets/pnb_logo.JPG') }}?v=1">

<link rel="shortcut icon"
      href="{{ asset('assets/pnb_logo.JPG') }}?v=1">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

          <link rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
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
            background: #f4f7fb;
            color: #243247;
        }

        .app-navbar {
            background: #15385b;
        }

        .app-brand {
            font-weight: 700;
            letter-spacing: .2px;
        }

        .page-card {
            background: #fff;
            border: 1px solid #e5eaf0;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(20, 40, 70, .04);
        }

        .stat-card {
            border: 0;
            border-radius: 14px;
            box-shadow: 0 3px 12px rgba(20, 40, 70, .05);
        }

        .form-label {
            font-weight: 600;
            font-size: .92rem;
        }

        .form-control, .form-select {
            min-height: 44px;
        }

        textarea.form-control {
            min-height: 100px;
        }

        .btn {
            min-height: 42px;
        }

        @media (max-width: 575.98px) {
            .page-title {
                font-size: 1.35rem;
            }

            .page-card {
                border-radius: 10px;
            }

            .mobile-full {
                width: 100%;
            }
        }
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
    </style>

    @stack('styles')
</head>
<body>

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

<main class="container-fluid px-3 px-lg-4 py-4">
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="btn-close"
                    data-bs-dismiss="alert"></button>
        </div>
    @endif

    @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
