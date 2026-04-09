<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Tiga Berlian</title>
    <!-- Preconnect strings -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <!-- Premium Fonts: Outfit for sleek modern display, DM Sans for readability -->
    <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,300;9..40,400;9..40,500;9..40,600&family=Outfit:wght@400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ══════════════════════════════════════════
           RESET & GLOBALS
        ══════════════════════════════════════════ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        :root {
            /* Vibrant Modern Color Palette */
            --violet-500:   #8B5CF6;
            --violet-600:   #7C3AED;
            --fuchsia-500:  #D946EF;
            --fuchsia-400:  #E879F9;
            --cyan-400:     #22D3EE;
            --blue-500:     #3B82F6;
            
            --bg-nav:       rgba(255, 255, 255, 0.75);
            --bg-card:      rgba(255, 255, 255, 0.65);
            --bg-body:      #F8FAFC;
            
            --border:       rgba(255, 255, 255, 0.4);
            --border-glow:  rgba(139, 92, 246, 0.3);
            
            --text-main:    #0F172A;
            --text-muted:   #475569;
            --text-dim:     #94A3B8;
            
            --font-body:    'DM Sans', sans-serif;
            --font-display: 'Outfit', sans-serif;
            --nav-h:        80px;

            /* Glassmorphism Shadow */
            --glass-shadow: 0 8px 32px 0 rgba(31, 38, 135, 0.05);
        }

        body {
            font-family: var(--font-body);
            color: var(--text-main);
            background-color: var(--bg-body);
            line-height: 1.6;
            overflow-x: hidden;
            position: relative;
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* ══════════════════════════════════════════
           DYNAMIC MESH GRADIENT BACKGROUND
        ══════════════════════════════════════════ */
        .mesh-bg {
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: -1;
            background: #F8FAFC;
            overflow: hidden;
        }

        .mesh-blob {
            position: absolute;
            filter: blur(80px);
            opacity: 0.6;
            border-radius: 50%;
            animation: move-blob infinite alternate ease-in-out;
        }

        .blob-1 { width: 600px; height: 600px; background: rgba(217, 70, 239, 0.4); top: -20%; left: -10%; animation-duration: 25s; }
        .blob-2 { width: 500px; height: 500px; background: rgba(34, 211, 238, 0.4); bottom: -10%; right: -10%; animation-duration: 30s; }
        .blob-3 { width: 450px; height: 450px; background: rgba(139, 92, 246, 0.35); top: 30%; left: 60%; animation-duration: 35s; }
        .blob-4 { width: 300px; height: 300px; background: rgba(59, 130, 246, 0.3); top: 60%; left: 10%; animation-duration: 28s; }

        @keyframes move-blob {
            0%   { transform: translate(0, 0) scale(1); }
            50%  { transform: translate(50px, 80px) scale(1.1); }
            100% { transform: translate(-30px, -60px) scale(0.95); }
        }

        .glass-overlay {
            position: fixed;
            inset: 0;
            z-index: -1;
            /* Extra fine noise texture or dot grid */
            background-image: radial-gradient(circle, rgba(0,0,0,0.03) 1.5px, transparent 1.5px);
            background-size: 30px 30px;
            pointer-events: none;
        }

        /* ══════════════════════════════════════════
           GLASSMORPHISM NAVBAR
        ══════════════════════════════════════════ */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--nav-h);
            z-index: 1000;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            background: var(--bg-nav);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid var(--border);
            box-shadow: 0 4px 30px rgba(0, 0, 0, 0.03);
            height: 70px;
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: var(--font-display);
        }

        .logo-icon {
            width: 40px; height: 40px;
            background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #fff;
            font-size: 18px;
            box-shadow: 0 4px 15px rgba(217, 70, 239, 0.4);
            position: relative;
        }

        .logo-icon::after {
            content: '';
            position: absolute;
            inset: -2px;
            border-radius: 14px;
            background: linear-gradient(135deg, var(--cyan-400), var(--fuchsia-400));
            z-index: -1;
            opacity: 0.5;
            filter: blur(8px);
        }

        .logo-text {
            font-size: 24px;
            font-weight: 800;
            letter-spacing: -0.02em;
            color: var(--text-main);
            line-height: 1;
        }

        .logo-text span {
            background: linear-gradient(135deg, var(--violet-600), var(--fuchsia-500));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            align-items: center;
            gap: 40px;
        }

        .nav-links a {
            font-size: 14px;
            font-weight: 600;
            color: var(--text-muted);
            transition: color 0.2s;
        }

        .nav-links a:hover { color: var(--violet-600); }

        .nav-actions { display: flex; align-items: center; gap: 14px; }

        .btn-glass {
            padding: 10px 24px;
            border-radius: 100px;
            font-size: 14px;
            font-weight: 600;
            color: var(--text-main);
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            transition: all 0.3s ease;
            box-shadow: 0 4px 10px rgba(0,0,0,0.03);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-glass:hover {
            background: rgba(255, 255, 255, 0.9);
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(139, 92, 246, 0.15);
        }

        .btn-primary-gradient {
            padding: 10px 26px;
            border-radius: 100px;
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500));
            background-size: 200% 100%;
            border: none;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 4px 20px rgba(217, 70, 239, 0.35);
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-gradient:hover {
            background-position: 100% 0;
            transform: translateY(-2px);
            box-shadow: 0 8px 25px rgba(217, 70, 239, 0.5);
        }

        .hamburger {
            display: none;
            background: none; border: none; font-size: 24px;
            color: var(--text-main); cursor: pointer;
        }

        /* ══════════════════════════════════════════
           HERO SECTION
        ══════════════════════════════════════════ */
        .hero {
            position: relative;
            z-index: 10;
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding-top: var(--nav-h);
            padding-bottom: 60px;
            text-align: center;
        }

        .hero-inner { max-width: 900px; }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 16px;
            border-radius: 100px;
            background: rgba(255, 255, 255, 0.6);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            font-size: 13px;
            font-weight: 700;
            color: var(--violet-600);
            margin-bottom: 30px;
            box-shadow: 0 4px 15px rgba(139, 92, 246, 0.1);
            animation: rise 0.8s cubic-bezier(.22,1,.36,1) forwards;
        }

        .hero-badge .dot {
            width: 8px; height: 8px;
            background: var(--fuchsia-500);
            border-radius: 50%;
            box-shadow: 0 0 10px var(--fuchsia-500);
            animation: pulse-dot 2s infinite;
        }

        @keyframes pulse-dot { 0%,100%{transform:scale(1);opacity:1;} 50%{transform:scale(1.3);opacity:0.6;} }

        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(48px, 8vw, 92px);
            font-weight: 800;
            line-height: 1.05;
            letter-spacing: -0.03em;
            color: var(--text-main);
            margin-bottom: 30px;
            animation: rise 0.8s 0.15s cubic-bezier(.22,1,.36,1) forwards;
            opacity: 0;
        }

        .hero-title .gradient-text {
            background: linear-gradient(135deg, var(--violet-600), var(--fuchsia-500), var(--cyan-400));
            background-size: 200% 200%;
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            animation: gradientMove 5s ease infinite;
        }

        @keyframes gradientMove { 0%{background-position:0% 50%} 50%{background-position:100% 50%} 100%{background-position:0% 50%} }

        .hero-desc {
            font-size: 18px;
            color: var(--text-muted);
            max-width: 600px;
            margin: 0 auto 40px;
            font-weight: 400;
            animation: rise 0.8s 0.3s cubic-bezier(.22,1,.36,1) forwards;
            opacity: 0;
        }

        .hero-btns {
            display: flex;
            justify-content: center;
            gap: 16px;
            animation: rise 0.8s 0.45s cubic-bezier(.22,1,.36,1) forwards;
            opacity: 0;
        }

        .btn-glow {
            padding: 16px 36px;
            font-size: 16px;
        }

        /* ══════════════════════════════════════════
           STATS BAND (GLASS)
        ══════════════════════════════════════════ */
        .stats-band {
            position: relative;
            z-index: 10;
            margin-top: -40px;
            padding-bottom: 80px;
        }

        .stats-container {
            background: var(--bg-card);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid var(--border);
            border-radius: 24px;
            box-shadow: var(--glass-shadow);
            padding: 40px;
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .stat-item {
            text-align: center;
            position: relative;
        }

        .stat-num {
            font-family: var(--font-display);
            font-size: 40px;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1;
            margin-bottom: 8px;
        }

        .stat-num span { color: var(--fuchsia-500); }

        .stat-lbl {
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.15em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* ══════════════════════════════════════════
           FEATURES / WHY US
        ══════════════════════════════════════════ */
        .section-padding { padding: 100px 0; position: relative; z-index:10; }
        
        .section-header { text-align: center; margin-bottom: 70px; }
        
        .section-eyebrow {
            font-size: 13px; font-weight: 700;
            letter-spacing: 0.15em; text-transform: uppercase;
            color: var(--violet-600); margin-bottom: 12px;
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(36px, 5vw, 48px);
            font-weight: 800; letter-spacing: -0.02em;
            color: var(--text-main); line-height: 1.1;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
        }

        .feature-card {
            background: var(--bg-card);
            backdrop-filter: blur(16px);
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 40px 30px;
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            box-shadow: var(--glass-shadow);
            position: relative;
            overflow: hidden;
        }

        .feature-card::before {
            content: ''; position: absolute; inset: 0;
            background: linear-gradient(135deg, rgba(255,255,255,0.4), rgba(255,255,255,0));
            z-index: -1;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15);
            border-color: rgba(255,255,255,0.8);
        }

        .fc-icon {
            width: 60px; height: 60px;
            border-radius: 16px;
            background: linear-gradient(135deg, var(--violet-500), var(--cyan-400));
            display: flex; align-items: center; justify-content: center;
            font-size: 24px; color: #fff;
            margin-bottom: 24px;
            box-shadow: 0 8px 20px rgba(34, 211, 238, 0.3);
        }
        
        .fc-icon.gradient-2 { background: linear-gradient(135deg, var(--fuchsia-500), var(--violet-500)); box-shadow: 0 8px 20px rgba(217, 70, 239, 0.3); }
        .fc-icon.gradient-3 { background: linear-gradient(135deg, var(--blue-500), var(--cyan-400)); box-shadow: 0 8px 20px rgba(59, 130, 246, 0.3); }

        .fc-title { font-family: var(--font-display); font-size: 22px; font-weight: 700; margin-bottom: 12px; }
        .fc-desc { font-size: 15px; color: var(--text-muted); line-height: 1.7; }

        /* ══════════════════════════════════════════
           CTA BANNER
        ══════════════════════════════════════════ */
        .cta-banner {
            padding: 80px 0 140px;
            position: relative; z-index: 10;
        }

        .cta-glass-box {
            background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.1));
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255,255,255,0.6);
            border-radius: 32px;
            padding: 80px 40px;
            text-align: center;
            box-shadow: 0 20px 50px rgba(139, 92, 246, 0.15);
            position: relative;
            overflow: hidden;
        }

        .cta-title { font-family: var(--font-display); font-size: 40px; font-weight: 800; color: var(--text-main); margin-bottom: 16px; }
        .cta-title span { color: var(--fuchsia-500); }
        .cta-btns-wrapper { display: flex; justify-content: center; gap: 16px; margin-top: 32px; flex-wrap: wrap; }

        /* ══════════════════════════════════════════
           FOOTER
        ══════════════════════════════════════════ */
        .footer {
            background: #fff;
            padding: 80px 0 30px;
            border-top: 1px solid var(--border);
            position: relative; z-index: 20;
        }

        .footer-grid {
            display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; margin-bottom: 60px;
        }

        .footer-brand { max-width: 300px; }
        .footer-brand p { color: var(--text-muted); font-size: 14px; margin-top: 16px; line-height: 1.8; }

        .footer-title { font-family: var(--font-display); font-size: 16px; font-weight: 700; color: var(--text-main); margin-bottom: 24px; }
        .footer-links { display: flex; flex-direction: column; gap: 12px; }
        .footer-links a { color: var(--text-muted); font-size: 14px; transition: color 0.2s; }
        .footer-links a:hover { color: var(--violet-600); padding-left: 2px; }

        .footer-bottom {
            padding-top: 30px; border-top: 1px solid #E2E8F0;
            display: flex; justify-content: space-between; align-items: center; color: var(--text-dim); font-size: 13px;
        }

        /* ══════════════════════════════════════════
           ANIMATIONS
        ══════════════════════════════════════════ */
        @keyframes rise {
            from { opacity: 0; transform: translateY(30px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reveal { opacity: 0; transform: translateY(40px); transition: all 0.8s cubic-bezier(.22,1,.36,1); }
        .reveal.visible { opacity: 1; transform: translateY(0); }
        .delay-1 { transition-delay: 0.1s; } .delay-2 { transition-delay: 0.2s; } .delay-3 { transition-delay: 0.3s; }

        /* ══════════════════════════════════════════
           MOBILE MENU
        ══════════════════════════════════════════ */
        .mobile-menu {
            position: fixed; inset: 0; background: rgba(255,255,255,0.95); backdrop-filter: blur(15px);
            z-index: 999; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 20px;
            opacity: 0; pointer-events: none; transition: opacity 0.3s;
        }
        .mobile-menu.open { opacity: 1; pointer-events: all; }
        .mobile-link { font-family: var(--font-display); font-size: 32px; font-weight: 700; color: var(--text-main); }
        .mobile-link.cyan { color: var(--cyan-400); }

        @media (max-width: 900px) {
            .nav-links, .nav-actions { display: none; }
            .hamburger { display: block; }
            .hero-title { font-size: clamp(40px, 10vw, 60px); }
            .footer-grid { grid-template-columns: 1fr 1fr; }
        }
        @media (max-width: 600px) {
            .footer-grid { grid-template-columns: 1fr; }
            .hero-btns { flex-direction: column; align-items: stretch; }
            .btn-glow, .btn-glass { justify-content: center; }
            .cta-btns-wrapper { flex-direction: column; }
        }
    </style>
</head>
<body>

    <!-- DYNAMIC BACKGROUND -->
    <div class="mesh-bg">
        <div class="mesh-blob blob-1"></div>
        <div class="mesh-blob blob-2"></div>
        <div class="mesh-blob blob-3"></div>
        <div class="mesh-blob blob-4"></div>
    </div>
    <div class="glass-overlay"></div>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar">
        <div class="container nav-inner">
            <a href="/" class="logo">
                <div class="logo-icon"><i class="fas fa-gem"></i></div>
                <div class="logo-text">TIGA <span>BERLIAN</span></div>
            </a>

            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#keunggulan">Keunggulan</a></li>
                <li><a href="#layanan">Layanan</a></li>
            </ul>

            <div class="nav-actions">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-primary-gradient">
                            Dashboard <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-glass">Masuk</a>
                        <a href="{{ route('register') }}" class="btn-primary-gradient">Daftar <i class="fas fa-user-plus"></i></a>
                    @endauth
                @endif
            </div>

            <button class="hamburger" id="hamburger"><i class="fas fa-bars"></i></button>
        </div>
    </nav>

    <!-- MOBILE MENU -->
    <div class="mobile-menu" id="mobileMenu">
        <button id="closeMenu" style="position:absolute;top:20px;right:30px;font-size:30px;background:none;border:none;color:var(--text-main);"><i class="fas fa-times"></i></button>
        <a href="#beranda" class="mobile-link">Beranda</a>
        <a href="#keunggulan" class="mobile-link cyan">Keunggulan</a>
        <a href="#layanan" class="mobile-link">Layanan</a>
        @if(Route::has('login'))
            @auth
                <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-primary-gradient" style="margin-top:20px;font-size:18px;">Dashboard</a>
            @else
                <a href="{{ route('login') }}" class="btn-glass" style="margin-top:20px;font-size:18px;">Masuk</a>
                <a href="{{ route('register') }}" class="btn-primary-gradient" style="font-size:18px;">Daftar Sekarang</a>
            @endauth
        @endif
    </div>

    <!-- HERO SECTION -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-badge">
                    <span class="dot"></span> Platform Digital Terpercaya 2026
                </div>
                <h1 class="hero-title">
                    Wujudkan Keuangan yang <br>
                    <span class="gradient-text">Lebih Cerdas & Moderen</span>
                </h1>
                <p class="hero-desc">
                    Bergabung bersama ribuan anggota lainnya dalam revolusi koperasi digital. Nikmati kemudahan bertransaksi, transparansi penuh, dan akses finansial tak terbatas.
                </p>
                <div class="hero-btns">
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-primary-gradient btn-glow">
                            Akses Dashboard <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary-gradient btn-glow">
                            Mulai Sekarang Secara Gratis <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#keunggulan" class="btn-glass btn-glow">
                            Pelajari <i class="fas fa-play" style="margin-left:4px;"></i>
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>
    <!-- FEATURES -->
    <section class="section-padding" id="keunggulan">
        <div class="container">
            <div class="section-header reveal">
                <div class="section-eyebrow">Keunggulan Layanan</div>
                <h2 class="section-title">Inovasi finansial yang <br>mengerti kebutuhan Anda</h2>
            </div>
            
            <div class="features-grid">
                <div class="feature-card reveal delay-1">
                    <div class="fc-icon"><i class="fas fa-bolt"></i></div>
                    <h3 class="fc-title">Transaksi Instan</h3>
                    <p class="fc-desc">Pencairan pinjaman dan manajemen simpanan diproses secepat kilat dengan tingkat ketersediaan tinggi, tanpa menunggu hari esok.</p>
                </div>
                <div class="feature-card reveal delay-2">
                    <div class="fc-icon gradient-2"><i class="fas fa-shield-halved"></i></div>
                    <h3 class="fc-title">Keamanan Super</h3>
                    <p class="fc-desc">Infrastruktur perbankan kami didukung oleh enkripsi top-tier dan otentikasi ganda untuk memastikan deposit Anda aman 100%.</p>
                </div>
                <div class="feature-card reveal delay-3">
                    <div class="fc-icon gradient-3"><i class="fas fa-chart-pie"></i></div>
                    <h3 class="fc-title">Portofolio Transparan</h3>
                    <p class="fc-desc">Pantau saldo, bunga kredit, serta mutasi Anda secara live dengan antarmuka analitik yang jernih dan responsif.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CALL TO ACTION -->
    <section class="cta-banner" id="layanan">
        <div class="container">
            <div class="cta-glass-box reveal">
                <h2 class="cta-title">Siap untuk meraih kebebasan <span>finansial</span>?</h2>
                <p style="color:var(--text-muted); font-size:18px;">Bergabung dengan kami hari ini dan mulailah pengalaman koperasi masa depan.</p>
                
                <div class="cta-btns-wrapper">
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-primary-gradient btn-glow">Masuk ke Portal Member</a>
                    @else
                        <a href="{{ route('register') }}" class="btn-primary-gradient btn-glow">Buat Akun Anda</a>
                        <a href="{{ route('login') }}" class="btn-glass btn-glow">Masuk</a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- FOOTER -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="/" class="logo">
                        <div class="logo-icon"><i class="fas fa-gem"></i></div>
                        <div class="logo-text">TIGA <span>BERLIAN</span></div>
                    </a>
                    <p>Membawa revolusi pada koperasi konvensional melalui teknologi digital inovatif dan inklusi finansial.</p>
                </div>
                <div>
                    <h4 class="footer-title">Layanan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Simpanan Pokok</a></li>
                        <li><a href="#">Simpanan Wajib</a></li>
                        <li><a href="#">Kredit Usaha</a></li>
                        <li><a href="#">Pinjaman Modal</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">Perusahaan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Karir Kami</a></li>
                        <li><a href="#">Tim Manajemen</a></li>
                        <li><a href="#">Berita & Blog</a></li>
                    </ul>
                </div>
                <div>
                    <h4 class="footer-title">Bantuan</h4>
                    <ul class="footer-links">
                        <li><a href="#">Pusat Bantuan</a></li>
                        <li><a href="#">Syarat Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Kontak Developer</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; {{ date('Y') }} Koperasi Digital Tiga Berlian. Hak cipta dilindungi.<br><span style="font-size: 13px; color: var(--violet-500); font-weight: 500;">Developer by Christy Relmasira</span></p>
                <div style="display:flex; gap:15px; font-size:18px;">
                    <a href="#" style="color:var(--violet-500);"><i class="fab fa-instagram"></i></a>
                    <a href="#" style="color:var(--violet-500);"><i class="fab fa-twitter"></i></a>
                    <a href="#" style="color:var(--violet-500);"><i class="fab fa-linkedin"></i></a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar Scrolled Effect
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
             navbar.classList.toggle('scrolled', window.scrollY > 30);
        });

        // Mobile Menu
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');
        const closeMenu = document.getElementById('closeMenu');

        hamburger.addEventListener('click', () => {
            mobileMenu.classList.add('open');
            document.body.style.overflow = 'hidden';
        });

        const hideMenu = () => {
            mobileMenu.classList.remove('open');
            document.body.style.overflow = '';
        };

        closeMenu.addEventListener('click', hideMenu);
        document.querySelectorAll('.mobile-link').forEach(link => link.addEventListener('click', hideMenu));

        // Scroll Intersection Observer
        const revealObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    revealObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.1 });

        document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));
    </script>
</body>
</html>