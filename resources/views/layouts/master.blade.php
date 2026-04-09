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
            /* ── Modern Purple Palette ── */
            --purple-primary:   #8B5CF6; /* Violet 500 */
            --purple-deep:      #6D28D9; /* Violet 700 */
            --purple-light:     #A78BFA; /* Violet 400 */
            --purple-pale:      #F5F3FF; /* Violet 50 */
            --purple-muted:     #C4B5FD; /* Violet 300 */
            --purple-accent:    #D8B4FE; /* Fuchsia-like 300 */
            
            /* Extended Colors */
            --violet-300: #C4B5FD;
            --violet-400: #A78BFA;
            --violet-500: #8B5CF6;
            --violet-600: #7C3AED;
            --fuchsia-400: #E879F9;
            --fuchsia-500: #D946EF;
            --cyan-400: #22D3EE;

            --white-pure:       #FFFFFF;
            --white-soft:       #F8FAFC; /* Slate 50 */
            --white-warm:       #F1F5F9; /* Slate 100 */
            --white-card:       #FFFFFF;
            --white-hover:      #F8FAFC;

            --neutral-100:      #F1F5F9;
            --neutral-200:      #E2E8F0;
            --neutral-300:      #CBD5E1;
            --neutral-400:      #94A3B8;
            --neutral-600:      #475569;
            --neutral-800:      #1E293B;
            --neutral-900:      #0F172A;

            --text-primary:     #1E293B;
            --text-secondary:   #475569;
            --text-muted:       #64748B;

            --shadow-sm:        0 1px 3px rgba(139, 92, 246, 0.05), 0 1px 2px rgba(0,0,0,0.03);
            --shadow-md:        0 4px 15px rgba(139, 92, 246, 0.08), 0 2px 6px rgba(0,0,0,0.04);
            --shadow-lg:        0 10px 25px rgba(139, 92, 246, 0.12), 0 4px 12px rgba(0,0,0,0.05);
            --shadow-navbar:    0 2px 15px rgba(109, 40, 217, 0.1);

            --border-light:     rgba(139, 92, 246, 0.1);
            --border-card:      #E2E8F0;
            
            /* Alias for backward compatibility if needed, but redefining directly is better */
            --red-primary: var(--purple-primary);
            --red-deep: var(--purple-deep);
            --red-pale: var(--purple-pale);
        }

        * { box-sizing: border-box; }

        body {
            background-color: var(--white-soft);
            color: var(--text-primary);
            font-family: 'DM Sans', sans-serif;
            font-weight: 400;
            min-height: 100vh;
            background-image:
                radial-gradient(ellipse at 0% 0%, rgba(139, 92, 246, 0.04) 0%, transparent 55%),
                radial-gradient(ellipse at 100% 100%, rgba(139, 92, 246, 0.03) 0%, transparent 50%);
        }

        /* ── Scrollbar ── */
        ::-webkit-scrollbar { width: 6px; }
        ::-webkit-scrollbar-track { background: var(--neutral-100); }
        ::-webkit-scrollbar-thumb { background: var(--purple-muted); border-radius: 3px; }
        ::-webkit-scrollbar-thumb:hover { background: var(--purple-primary); }

        /* ── Decorative top-bar ── */
        body::before {
            content: '';
            display: block;
            height: 3px;
            background: linear-gradient(90deg, var(--purple-deep), var(--purple-primary), var(--purple-light), var(--purple-primary), var(--purple-deep));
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
            color: var(--purple-primary) !important;
            letter-spacing: 0.02em;
            display: flex;
            align-items: center;
            gap: 0.6rem;
        }

        .navbar-brand .brand-icon {
            width: 34px;
            height: 34px;
            background: linear-gradient(135deg, var(--purple-primary), var(--purple-deep));
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.9rem;
            color: #fff;
            box-shadow: 0 4px 12px rgba(139, 92, 246, 0.25);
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
            font-size: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.05em;
            padding: 0.55rem 1rem !important;
            transition: color 0.2s ease, background 0.2s ease;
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
            background: var(--purple-primary);
            border-radius: 2px;
            transform: scaleX(0);
            transition: transform 0.25s ease;
        }

        .navbar-nav .nav-link:hover {
            color: var(--purple-deep) !important;
            background: var(--purple-pale);
        }

        .navbar-nav .nav-link.active {
            color: var(--purple-deep) !important;
            background: var(--purple-pale);
        }

        .navbar-nav .nav-link:hover::after,
        .navbar-nav .nav-link.active::after {
            transform: scaleX(1);
        }

        .navbar-toggler {
            border-color: var(--purple-primary);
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
            background: linear-gradient(135deg, var(--purple-primary), var(--purple-deep));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 1rem;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.25);
            flex-shrink: 0;
        }

        /* ── Cards ── */
        .card {
            background: var(--white-card);
            border: 1px solid var(--border-card);
            border-radius: 12px;
            box-shadow: var(--shadow-sm);
            transition: box-shadow 0.2s ease, transform 0.2s ease;
        }

        .card:hover {
            box-shadow: var(--shadow-md);
        }

        .card-header {
            background: transparent;
            border-bottom: 1px solid var(--neutral-200);
            font-family: 'Playfair Display', serif;
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--purple-deep);
            letter-spacing: 0.02em;
            padding: 1rem 1.25rem;
        }

        /* Stat card variant */
        .card.stat-card {
            border-top: 3px solid var(--purple-primary);
        }

        .card.stat-card .stat-icon {
            width: 48px;
            height: 48px;
            background: var(--purple-pale);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--purple-primary);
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
            background: var(--purple-pale);
            color: var(--purple-deep);
            font-size: 0.75rem;
            font-weight: 700;
            letter-spacing: 0.08em;
            text-transform: uppercase;
            border-color: var(--neutral-200);
            padding: 1rem;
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
        .btn-purple {
            background: linear-gradient(135deg, var(--purple-primary), var(--purple-deep));
            border: none;
            color: #fff;
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: all 0.25s ease;
            box-shadow: 0 4px 10px rgba(139, 92, 246, 0.25);
            border-radius: 8px;
        }

        .btn-primary:hover,
        .btn-purple:hover {
            background: linear-gradient(135deg, var(--purple-light), var(--purple-primary));
            color: #fff;
            box-shadow: 0 6px 15px rgba(139, 92, 246, 0.35);
            transform: translateY(-2px);
        }

        .btn-outline-primary,
        .btn-outline-purple {
            background: transparent;
            border: 1.5px solid var(--purple-primary);
            color: var(--purple-primary);
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            text-transform: uppercase;
            transition: all 0.2s ease;
            border-radius: 8px;
        }

        .btn-outline-primary:hover,
        .btn-outline-purple:hover {
            background: var(--purple-pale);
            color: var(--purple-deep);
        }

        .btn-secondary {
            background: var(--neutral-100);
            border: 1px solid var(--neutral-300);
            color: var(--text-secondary);
            font-weight: 600;
            font-size: 0.8rem;
            letter-spacing: 0.05em;
            border-radius: 8px;
        }

        .btn-secondary:hover {
            background: var(--neutral-200);
            color: var(--text-primary);
        }

        .btn-danger {
            background: linear-gradient(135deg, #EF4444, #B91C1C);
            border: none;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 8px;
            color: #fff;
        }

        .btn-success {
            background: linear-gradient(135deg, #10B981, #047857);
            border: none;
            font-size: 0.8rem;
            font-weight: 600;
            border-radius: 8px;
            color: #fff;
        }

        .btn-sm {
            padding: 0.4rem 0.85rem;
            font-size: 0.75rem;
        }

        /* ── Forms ── */
        .form-control,
        .form-select {
            background: var(--white-pure);
            border: 1.5px solid var(--neutral-200);
            color: var(--text-primary);
            font-size: 0.875rem;
            border-radius: 8px;
            transition: all 0.2s ease;
            box-shadow: 0 1px 2px rgba(0,0,0,0.02);
            padding: 0.6rem 1rem;
        }

        .form-control:focus,
        .form-select:focus {
            background: var(--white-pure);
            border-color: var(--purple-primary);
            color: var(--text-primary);
            box-shadow: 0 0 0 3px rgba(139, 92, 246, 0.15);
        }

        .form-control::placeholder { color: var(--text-muted); }

        .form-label {
            font-size: 0.8rem;
            font-weight: 600;
            color: var(--text-secondary);
            margin-bottom: 0.4rem;
        }

        .form-check-input:checked {
            background-color: var(--purple-primary);
            border-color: var(--purple-primary);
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
            font-size: 0.7rem;
            letter-spacing: 0.05em;
            border-radius: 6px;
            padding: 0.4em 0.8em;
        }

        .badge.bg-success  { background: #D1FAE5 !important; color: #065F46; border: 1px solid #A7F3D0; }
        .badge.bg-warning  { background: #FEF3C7 !important; color: #92400E; border: 1px solid #FDE68A; }
        .badge.bg-danger   { background: #FEE2E2 !important; color: #991B1B; border: 1px solid #FECACA; }
        .badge.bg-primary  { background: var(--purple-pale) !important; color: var(--purple-deep); border: 1px solid var(--purple-muted); }
        .badge.bg-secondary{ background: var(--neutral-100) !important; color: var(--text-secondary); border: 1px solid var(--neutral-300); }
        .badge.bg-info     { background: #E0F2FE !important; color: #075985; border: 1px solid #BAE6FD; }

        /* ── Pagination ── */
        .pagination .page-link {
            background: var(--white-pure);
            border-color: var(--neutral-200);
            color: var(--text-secondary);
            font-size: 0.85rem;
            border-radius: 8px !important;
            margin: 0 3px;
        }

        .pagination .page-link:hover {
            background: var(--purple-pale);
            border-color: var(--purple-muted);
            color: var(--purple-primary);
        }

        .pagination .page-item.active .page-link {
            background: var(--purple-primary);
            border-color: var(--purple-primary);
            color: #fff;
            box-shadow: 0 4px 10px rgba(139, 92, 246, 0.2);
        }

        /* ── Divider ── */
        hr { border-color: var(--neutral-200); opacity: 1; }

        /* ── Typography ── */
        h1, h2, h3 {
            font-family: 'Playfair Display', serif;
            color: var(--purple-deep);
            letter-spacing: 0.01em;
        }

        h4, h5, h6 {
            font-family: 'DM Sans', sans-serif;
            font-weight: 700;
            color: var(--text-primary);
        }

        /* ── Utility ── */
        .text-primary     { color: var(--purple-primary) !important; }
        .text-purple      { color: var(--purple-primary) !important; }
        .bg-primary-pale  { background: var(--purple-pale) !important; }

        /* ── Dropdown ── */
        .dropdown-menu {
            background: var(--white-pure);
            border: 1px solid var(--neutral-200);
            border-radius: 12px;
            box-shadow: var(--shadow-lg);
            padding: 0.5rem;
        }

        .dropdown-item {
            font-size: 0.85rem;
            font-weight: 500;
            color: var(--text-secondary);
            padding: 0.6rem 1rem;
            border-radius: 6px;
            transition: all 0.2s ease;
        }

        .dropdown-item:hover {
            background: var(--purple-pale);
            color: var(--purple-deep);
        }

        /* ── Modal ── */
        .modal.fade .modal-dialog {
            transform: scale(0.95);
            transition: transform 0.3s cubic-bezier(0.175, 0.885, 0.32, 1.275);
        }
        .modal.show .modal-dialog {
            transform: scale(1);
        }

        .modal-content {
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border: 1px solid rgba(139, 92, 246, 0.15);
            border-radius: 20px;
            box-shadow: 0 25px 50px -12px rgba(139, 92, 246, 0.25);
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(217, 70, 239, 0.05));
            border-bottom: 1px solid rgba(139, 92, 246, 0.1);
            padding: 1.5rem 1.75rem;
        }

        .modal-title {
            font-family: 'Outfit', 'Playfair Display', serif;
            font-weight: 800;
            color: var(--purple-deep);
            font-size: 1.35rem;
        }

        .modal-body {
            padding: 1.75rem;
        }

        .modal-footer {
            background: rgba(139, 92, 246, 0.02);
            border-top: 1px solid rgba(139, 92, 246, 0.1);
            padding: 1.25rem 1.75rem;
        }

        /* ── SweetAlert Custom ── */
        .swal2-popup {
            border-radius: 20px !important;
            padding: 2rem !important;
            box-shadow: 0 25px 50px -12px rgba(139, 92, 246, 0.25) !important;
        }
        .swal2-title {
            font-family: 'Outfit', sans-serif !important;
            font-weight: 800 !important;
            color: var(--purple-deep) !important;
        }
        .swal2-confirm {
            background: linear-gradient(135deg, var(--purple-primary), var(--purple-deep)) !important;
            border-radius: 10px !important;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3) !important;
            font-weight: 600 !important;
        }

        @media (max-width: 768px) {
            .navbar { padding: 0.8rem 1rem; }
            .navbar-brand { font-size: 1.15rem; }
        }
    </style>

    @stack('styles')
</head>
<body>
    @auth
        @include('layouts.navigation')
    @endauth

    <main class="py-4">
        <div class="container-fluid">
            {{-- Alert logic was moved to script tags at the bottom using SweetAlert --}}

            @yield('content')
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <!-- SweetAlert2 -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    @stack('scripts')
    <script>
        // Customizing SweetAlert Default Colors
        const ModernToast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 4000,
            timerProgressBar: true,
            background: 'rgba(255, 255, 255, 0.95)',
            color: '#1E293B',
            didOpen: (toast) => {
                toast.addEventListener('mouseenter', Swal.stopTimer)
                toast.addEventListener('mouseleave', Swal.resumeTimer)
            }
        });

        @if(session('success'))
            Swal.fire({
                icon: 'success',
                title: 'Berhasil!',
                text: "{{ session('success') }}",
                confirmButtonText: 'Tutup',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-primary px-4 py-2'
                }
            });
        @endif

        @if(session('error'))
            Swal.fire({
                icon: 'error',
                title: 'Oops...',
                text: "{{ session('error') }}",
                confirmButtonText: 'Mengerti',
                buttonsStyling: false,
                customClass: {
                    confirmButton: 'btn btn-danger px-4 py-2'
                }
            });
        @endif
        
        @if($errors->any())
            ModernToast.fire({
                icon: 'warning',
                title: 'Ada kesalahan pengisian formulir.'
            });
        @endif
    </script>
</body>
</html>