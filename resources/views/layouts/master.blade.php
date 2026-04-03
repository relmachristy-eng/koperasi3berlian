<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Sistem Koperasi Simpan Pinjam')</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=DM+Sans:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        :root {
            --red-primary:      #C0392B;
            --red-deep:         #96281B;
            --red-rich:         #A93226;
            --red-light:        #E74C3C;
            --red-pale:         #FDEDEC;
            --red-muted:        #F1948A;
            --red-accent:       #FF6B6B;

            --white-pure:       #FFFFFF;
            --white-soft:       #FAFAFA;
            --white-warm:       #F7F3F2;
            --white-card:       #FFFFFF;
            --white-hover:      #FEF9F9;

            --neutral-100:      #F5F5F5;
            --neutral-200:      #EBEBEB;
            --neutral-300:      #D6D6D6;
            --neutral-400:      #ABABAB;
            --neutral-600:      #555555;
            --neutral-800:      #222222;
            --neutral-900:      #111111;

            --text-primary:     #1A1A1A;
            --text-secondary:   #5A5A5A;
            --text-muted:       #8A8A8A;
            --text-on-red:      #FFFFFF;
            --text-on-red-soft: rgba(255,255,255,0.82);

            --shadow-sm:        0 1px 4px rgba(192,57,43,0.07), 0 1px 2px rgba(0,0,0,0.05);
            --shadow-md:        0 4px 16px rgba(192,57,43,0.1), 0 2px 6px rgba(0,0,0,0.06);
            --shadow-lg:        0 8px 32px rgba(192,57,43,0.14), 0 4px 12px rgba(0,0,0,0.08);
            --shadow-navbar:    0 2px 20px rgba(150,40,27,0.3);

            --border-light:     rgba(192,57,43,0.12);
            --border-card:      #EBEBEB;
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--white-warm);
            color: var(--text-primary);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 0% 0%, rgba(192,57,43,0.04) 0%, transparent 55%),
                radial-gradient(ellipse at 100% 100%, rgba(192,57,43,0.03) 0%, transparent 50%);
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--neutral-100); }
        ::-webkit-scrollbar-thumb { background: var(--red-muted); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--red-primary); }

        /* ── Decorative top-bar ── */
        body::before {
            content: '';
            display: block;
            height: 3px;
            background: linear-gradient(90deg, var(--red-deep), var(--red-primary), var(--red-light), var(--red-primary), var(--red-deep));
            position: fixed;
            top: 0; left: 0; right: 0;
            z-index: 9999;
        }

        /* ── Navbar ── */
        .navbar {
            background: var(--white-pure) !important;
            border-bottom: 1px solid var(--neutral-200);
            box-shadow: var(--shadow-navbar);
            padding: 0.6rem 1.5rem;
            margin-top: 3px;
        }

        .navbar-brand {
            font-family: 'Playfair Display', serif;
            font-size: 1.35rem;
            font-weight: 800;
            color: var(--red-primary) !important;
            letter-spacing: 0.02em;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .navbar-brand .brand-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, var(--red-primary), var(--red-deep));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: #fff;
            box-shadow: 0 2px 8px rgba(192,57,43,0.35);
            flex-shrink: 0;
        }

        .navbar-brand .brand-sub {
            font-family: 'DM Sans', sans-serif;
            font-size: 0.65rem;
            font-weight: 500;
            letter-spacing: 0.12em;
            text-transform: uppercase;
            color: var(--text-muted);
            display: block;
            line-height: 1;
            margin-top: 2px;
        }

        .navbar-brand .brand-text-wrap {
            display: flex;
            flex-direction: column;
        }

        .navbar-nav .nav-link {
            color: var(--text-secondary) !important;
            font-size: 0.78rem;
            font-weight: 500;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            padding: 0.55rem 1rem !important;
            transition: color 0.2s ease;
            position: relative;
            border-radius: 6px;
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            bottom: 4px;
            left: 1rem;
            right: 1rem;
            height: 2px;
            background: var(--red-primary);
            border-radius: 2px;
            transform: scaleX(0);
            transition: transform 0.25s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--red-primary) !important;
            background: var(--red-pale);
        }

        .navbar-nav .nav-link.active {
            color: var(--red-primary) !important;
            background: var(--red-pale);
        }

        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            transform: scaleX(1);
        }

        .navbar-toggler {
            border-color: var(--red-primary);
        }

        .navbar-toggler-icon {
            filter: invert(28%) sepia(60%) saturate(800%) hue-rotate(340deg);
        }

        /* ── Main ── */
        main.py-4 {
            padding-top: 2rem !important;
            padding-bottom: 2rem !important;
        }

        /* ── Page header utility ── */
        .page-header {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 1.5rem;
        }

        .page-header-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--red-primary), var(--red-deep));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 3px 10px rgba(192,57,43,0.3);
            flex-shrink: 0;
        }

        /* ── Alerts ── */
        .alert {
            border-radius: 8px;
            border-width: 1px;
            font-size: 0.875rem;
            font-weight: 400;
            letter-spacing: 0.01em;
        }

        .alert-success {
            background-color: #F0FBF4;
            border-color: #A3D9B1;
            color: #1E7C3A;
        }

        .alert-success .btn-close { filter: invert(35%) sepia(30%) saturate(500%) hue-rotate(100deg); }

        .alert-danger {
            background-color: var(--red-pale);
            border-color: #F1948A;
            color: var(--red-deep);
        }

        .alert-danger .btn-close { filter: invert(28%) sepia(60%) saturate(800%) hue-rotate(340deg); }

        /* ── Cards ── */
        .card {
            background: var(--white-card);
            border: 1px solid var(--border-card);
            border-radius: 10px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--neutral-200);
            font-family: 'Playfair Display', serif;
            font-size: 1.05rem;
            font-weight: 700;
            color: var(--red-primary);
            letter-spacing: 0.02em;
            padding: 1rem 1.25rem;
        }

        /* Stat card variant */
        .card.stat-card {
            border-top: 3px solid var(--red-primary);
            border-radius: 10px;
        }

        .card.stat-card .stat-icon {
            width: 48px;
            height: 48px;
            background: var(--red-pale);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--red-primary);
            font-size: 1.2rem;
        }

        .card.stat-card .stat-value {
            font-family: 'Playfair Display', serif;
            font-size: 1.8rem;
            font-weight: 700;
            color: var(--text-primary);
            line-height: 1.1;
        }

        .card.stat-card .stat-label {
            font-size: 0.73rem;
            font-weight: 600;
            letter-spacing: 0.09em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* ── Tables ── */
        .table {
            color: var(--text-primary);
            border-color: var(--neutral-200);
        }

        .table thead th {
            background: var(--red-pale);
            color: var(--red-deep);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            border-color: var(--neutral-200);
            padding: 0.85rem 1rem;
        }

        .table thead tr th:first-child { border-radius: 8px 0 0 0; }
        .table thead tr th:last-child  { border-radius: 0 8px 0 0; }

        .table tbody tr {
            border-color: var(--neutral-200);
            transition: background 0.15s ease;
        }

        .table tbody tr:hover {
            background: var(--white-hover);
        }

        .table tbody td {
            border-color: var(--neutral-200);
            color: var(--text-secondary);
            vertical-align: middle;
            padding: 0.85rem 1rem;
            font-size: 0.875rem;
        }

        /* ── Buttons ── */
        .btn-primary,
        .btn-red {
            background: linear-gradient(135deg, var(--red-primary), var(--red-deep));
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.07em;
            text-transform: uppercase;
            transition: all 0.25s ease;
            box-shadow: 0 2px 10px rgba(192,57,43,0.3);
            border-radius: 7px;
        }

        .btn-primary:hover,
        .btn-red:hover {
            background: linear-gradient(135deg, var(--red-light), var(--red-primary));
            color: #fff;
            box-shadow: 0 4px 18px rgba(192,57,43,0.45);
            transform: translateY(-1px);
        }

        .btn-primary:active,
        .btn-red:active {
            transform: translateY(0);
            box-shadow: 0 2px 8px rgba(192,57,43,0.3);
        }

        .btn-outline-primary,
        .btn-outline-red {
            background: transparent;
            border: 1.5px solid var(--red-primary);
            color: var(--red-primary);
            font-weight: 500;
            font-size: 0.8rem;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            transition: all 0.2s ease;
            border-radius: 7px;
        }

        .btn-outline-primary:hover,
        .btn-outline-red:hover {
            background: var(--red-pale);
            border-color: var(--red-primary);
            color: var(--red-primary);
        }

        .btn-secondary {
            background: var(--neutral-100);
            border: 1px solid var(--neutral-300);
            color: var(--text-secondary);
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            border-radius: 7px;
        }

        .btn-secondary:hover {
            background: var(--neutral-200);
            color: var(--text-primary);
        }

        .btn-danger {
            background: linear-gradient(135deg, #E74C3C, #C0392B);
            border: none;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 7px;
            color: #fff;
        }

        .btn-danger:hover {
            background: linear-gradient(135deg, #F15A4A, #E74C3C);
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(135deg, #27AE60, #1E8449);
            border: none;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 7px;
            color: #fff;
        }

        .btn-sm {
            padding: 0.3rem 0.75rem;
            font-size: 0.73rem;
        }

        /* ── Forms ── */
        .form-control,
        .form-select {
            background: var(--white-pure);
            border: 1.5px solid var(--neutral-200);
            color: var(--text-primary);
            font-size: 0.875rem;
            border-radius: 7px;
            transition: border-color 0.2s ease, box-shadow 0.2s ease;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--white-pure);
            border-color: var(--red-primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
        }

        .form-control::placeholder { color: var(--text-muted); }

        .form-label {
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            color: var(--text-secondary);
            margin-bottom: 0.4rem;
        }

        .form-check-input:checked {
            background-color: var(--red-primary);
            border-color: var(--red-primary);
        }

        .input-group-text {
            background: var(--neutral-100);
            border-color: var(--neutral-200);
            color: var(--text-secondary);
            font-size: 0.875rem;
        }

        /* ── Badges ── */
        .badge {
            font-weight: 600;
            font-size: 0.68rem;
            letter-spacing: 0.06em;
            border-radius: 5px;
            padding: 0.32em 0.65em;
        }

        .badge.bg-success  { background: #E8F8ED !important; color: #1E7C3A; border: 1px solid #A3D9B1; }
        .badge.bg-warning  { background: #FFF8E6 !important; color: #8A6000; border: 1px solid #F6D860; }
        .badge.bg-danger   { background: var(--red-pale) !important; color: var(--red-deep); border: 1px solid #F1948A; }
        .badge.bg-primary  { background: var(--red-pale) !important; color: var(--red-primary); border: 1px solid #F1948A; }
        .badge.bg-secondary{ background: var(--neutral-100) !important; color: var(--text-secondary); border: 1px solid var(--neutral-300); }
        .badge.bg-info     { background: #EBF5FB !important; color: #1A5276; border: 1px solid #AED6F1; }

        /* ── Pagination ── */
        .pagination .page-link {
            background: var(--white-pure);
            border-color: var(--neutral-200);
            color: var(--text-secondary);
            font-size: 0.8rem;
            border-radius: 6px !important;
            margin: 0 2px;
        }

        .pagination .page-link:hover {
            background: var(--red-pale);
            border-color: var(--red-muted);
            color: var(--red-primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--red-primary);
            border-color: var(--red-primary);
            color: #fff;
            box-shadow: 0 2px 8px rgba(192,57,43,0.3);
        }

        /* ── Divider ── */
        hr {
            border-color: var(--neutral-200);
            opacity: 1;
        }

        /* ── Typography ── */
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            color: var(--red-primary);
            letter-spacing: 0.01em;
        }

        h4, h5, h6 {
            font-family: 'DM Sans', sans-serif;
            font-weight: 600;
            color: var(--text-primary);
        }

        /* ── Utility ── */
        .text-red         { color: var(--red-primary) !important; }
        .text-red-light   { color: var(--red-light)   !important; }
        .bg-red-pale      { background: var(--red-pale) !important; }
        .border-red       { border-color: var(--red-primary) !important; }

        /* ── Section divider with crest ── */
        .section-divider {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin: 1.5rem 0;
        }

        .section-divider::before,
        .section-divider::after {
            content: '';
            flex: 1;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--neutral-300));
        }

        .section-divider::after {
            background: linear-gradient(90deg, var(--neutral-300), transparent);
        }

        .section-divider span {
            color: var(--red-primary);
            font-size: 0.7rem;
            font-weight: 600;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        /* ── Red hero banner utility ── */
        .hero-banner {
            background: linear-gradient(135deg, var(--red-primary) 0%, var(--red-deep) 100%);
            border-radius: 12px;
            padding: 2rem;
            color: #fff;
            position: relative;
            overflow: hidden;
            box-shadow: var(--shadow-lg);
        }

        .hero-banner::before {
            content: '';
            position: absolute;
            top: -40%;
            right: -10%;
            width: 280px;
            height: 280px;
            background: rgba(255,255,255,0.05);
            border-radius: 50%;
        }

        .hero-banner::after {
            content: '';
            position: absolute;
            bottom: -30%;
            right: 10%;
            width: 180px;
            height: 180px;
            background: rgba(255,255,255,0.04);
            border-radius: 50%;
        }

        .hero-banner h1,
        .hero-banner h2,
        .hero-banner h3 {
            color: #fff;
        }

        /* ── Dropdown ── */
        .dropdown-menu {
            background: var(--white-pure);
            border: 1px solid var(--neutral-200);
            border-radius: 8px;
            box-shadow: var(--shadow-lg);
            padding: 0.4rem 0;
        }

        .dropdown-item {
            font-size: 0.83rem;
            color: var(--text-secondary);
            padding: 0.55rem 1.1rem;
            transition: all 0.15s ease;
        }

        .dropdown-item:hover {
            background: var(--red-pale);
            color: var(--red-primary);
        }

        .dropdown-divider { border-color: var(--neutral-200); }

        /* ── Modal ── */
        .modal-content {
            background: var(--white-pure);
            border: none;
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
        }

        .modal-header {
            border-bottom: 1px solid var(--neutral-200);
            padding: 1.1rem 1.5rem;
        }

        .modal-title {
            font-family: 'Playfair Display', serif;
            font-weight: 700;
            color: var(--red-primary);
            font-size: 1.15rem;
        }

        .modal-footer {
            border-top: 1px solid var(--neutral-200);
        }

        .btn-close {
            filter: none;
            opacity: 0.5;
        }

        /* ── Tooltip style ── */
        .tooltip .tooltip-inner {
            background: var(--red-deep);
            font-size: 0.75rem;
        }

        /* ── Responsive ── */
        @media (max-width: 768px) {
            .navbar { padding: 0.5rem 1rem; }
            .navbar-brand { font-size: 1.1rem; }
        }
    </style>

    @stack('styles')
</head>
<body>
    @if(!in_array(Route::currentRouteName(), ['login', 'register']))
        @include('layouts.navigation')
    @endif

    <main class="py-4">
        <div class="container-fluid">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
</body>
</html>