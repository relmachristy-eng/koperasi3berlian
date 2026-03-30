<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Koperasi Tiga Berlian – Solusi Keuangan Premium">
    <title>Koperasi Tiga Berlian</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <style>
        :root {
            --bg-base: #ffffff;
            --bg-surface: #fafafa;
            --bg-dark: #0a0a0a;
            
            --text-main: #111827;
            --text-muted: #6b7280;
            --text-light: #f9fafb;
            
            --accent-primary: #dc2626;  /* Deep Red */
            --accent-glow: rgba(220, 38, 38, 0.2);
            --accent-gradient: linear-gradient(135deg, #ef4444 0%, #b91c1c 100%);
            
            --border-light: #f3f4f6;
            --border-dark: #262626;

            --radius-sm: 12px;
            --radius-md: 20px;
            --radius-lg: 32px;
            --radius-full: 9999px;

            --nav-height: 90px;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--bg-base);
            color: var(--text-main);
            line-height: 1.6;
            -webkit-font-smoothing: antialiased;
            -moz-osx-font-smoothing: grayscale;
            overflow-x: hidden;
        }

        h1, h2, h3, h4, h5, h6 {
            font-family: 'Outfit', sans-serif;
            letter-spacing: -0.03em;
        }

        a {
            text-decoration: none;
            color: inherit;
        }

        ul {
            list-style: none;
        }

        .container {
            max-width: 1280px;
            margin: 0 auto;
            padding: 0 32px;
        }

        /* ----- ANIMATIONS ----- */
        @keyframes fadeUp {
            from { opacity: 0; transform: translateY(30px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @keyframes pulseGlow {
            0% { box-shadow: 0 0 0 0 var(--accent-glow); }
            70% { box-shadow: 0 0 0 20px rgba(220, 38, 38, 0); }
            100% { box-shadow: 0 0 0 0 rgba(220, 38, 38, 0); }
        }

        .animate-up {
            animation: fadeUp 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
            opacity: 0;
        }

        .delay-1 { animation-delay: 0.1s; }
        .delay-2 { animation-delay: 0.2s; }
        .delay-3 { animation-delay: 0.3s; }

        /* ----- BUTTONS ----- */
        .btn {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            padding: 16px 32px;
            font-family: 'Outfit', sans-serif;
            font-size: 1.05rem;
            font-weight: 600;
            border-radius: var(--radius-full);
            transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
            cursor: pointer;
            border: 2px solid transparent;
            position: relative;
            overflow: hidden;
            z-index: 1;
        }

        .btn-primary {
            background: var(--text-main);
            color: var(--text-light);
            box-shadow: 0 10px 20px -10px rgba(0,0,0,0.3);
        }

        .btn-primary:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 25px -10px rgba(0,0,0,0.4);
            background: #000;
        }

        .btn-accent {
            background: var(--accent-gradient);
            color: white;
            box-shadow: 0 10px 25px -10px var(--accent-primary);
            animation: pulseGlow 3s infinite;
        }

        .btn-accent:hover {
            transform: translateY(-2px);
            box-shadow: 0 15px 30px -10px var(--accent-primary);
        }

        .btn-outline {
            background: transparent;
            border-color: var(--border-light);
            color: var(--text-main);
        }

        .btn-outline:hover {
            border-color: var(--text-main);
            background: var(--bg-surface);
        }

        /* ----- NAVBAR ----- */
        .navbar {
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            height: var(--nav-height);
            background: rgba(255, 255, 255, 0.85);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            border-bottom: 1px solid transparent;
            z-index: 1000;
            transition: all 0.4s ease;
        }

        .navbar.scrolled {
            height: 75px;
            border-color: rgba(0,0,0,0.05);
            background: rgba(255, 255, 255, 0.95);
        }

        .nav-container {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        .nav-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: 'Outfit', sans-serif;
            font-weight: 800;
            font-size: 1.4rem;
            color: var(--text-main);
            letter-spacing: -0.02em;
        }

        .nav-logo .logo-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 36px;
            height: 36px;
            background: var(--accent-gradient);
            color: white;
            border-radius: 10px;
            font-size: 1.1rem;
            box-shadow: 0 4px 12px var(--accent-glow);
        }

        .nav-links {
            display: flex;
            gap: 40px;
        }

        .nav-links a {
            font-family: 'Outfit', sans-serif;
            font-size: 1rem;
            font-weight: 500;
            color: var(--text-muted);
            transition: color 0.3s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px;
            left: 0;
            width: 0%;
            height: 2px;
            background: var(--accent-primary);
            transition: width 0.3s ease;
            border-radius: 2px;
        }

        .nav-links a:hover {
            color: var(--text-main);
        }

        .nav-links a:hover::after {
            width: 100%;
        }

        .nav-actions {
            display: flex;
            gap: 16px;
            align-items: center;
        }
        
        .nav-actions .btn {
            padding: 10px 24px;
            font-size: 0.95rem;
        }

        /* ----- PREMIUM HERO NO CARD ----- */
        .hero {
            position: relative;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: var(--nav-height);
            background: radial-gradient(circle at 50% -20%, rgba(220, 38, 38, 0.05) 0%, rgba(255, 255, 255, 0) 60%),
                        radial-gradient(circle at 100% 40%, rgba(0, 0, 0, 0.02) 0%, rgba(255, 255, 255, 0) 50%);
            overflow: hidden;
        }

        .hero::before {
            content: '';
            position: absolute;
            top: 10%;
            left: 5%;
            width: 400px;
            height: 400px;
            background: var(--accent-primary);
            filter: blur(120px);
            opacity: 0.08;
            border-radius: 50%;
            z-index: 0;
            animation: float 10s ease-in-out infinite;
        }

        .hero::after {
            content: '';
            position: absolute;
            bottom: 10%;
            right: 5%;
            width: 500px;
            height: 500px;
            background: #000;
            filter: blur(150px);
            opacity: 0.03;
            border-radius: 50%;
            z-index: 0;
            animation: float 12s ease-in-out infinite reverse;
        }

        .hero-content {
            position: relative;
            z-index: 10;
            max-width: 900px;
            margin: 0 auto;
            text-align: center;
            padding: 40px 0;
        }

        .hero-badge {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            padding: 8px 20px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(10px);
            border: 1px solid rgba(0,0,0,0.05);
            color: var(--text-main);
            font-family: 'Outfit', sans-serif;
            font-size: 0.9rem;
            font-weight: 600;
            border-radius: var(--radius-full);
            margin-bottom: 32px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.03);
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }
        
        .hero-badge i {
            color: var(--accent-primary);
        }

        .hero-title {
            font-size: clamp(3.5rem, 7vw, 6rem);
            font-weight: 800;
            line-height: 1.05;
            margin-bottom: 24px;
            color: var(--text-main);
        }

        .hero-title .highlight {
            background: var(--accent-gradient);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: inline-block;
            position: relative;
        }

        .hero-desc {
            font-size: clamp(1.1rem, 2vw, 1.35rem);
            color: var(--text-muted);
            max-width: 650px;
            margin: 0 auto 48px;
            line-height: 1.7;
            font-weight: 400;
        }

        .hero-actions {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 20px;
        }

        /* Abstract Premium Graphic elements instead of a mock card */
        .abstract-graphic {
            position: absolute;
            z-index: 5;
            border-radius: 30px;
            background: rgba(255, 255, 255, 0.4);
            backdrop-filter: blur(15px);
            border: 1px solid rgba(255, 255, 255, 0.8);
            box-shadow: 0 20px 40px rgba(0,0,0,0.05);
            padding: 24px;
            display: flex;
            align-items: center;
            gap: 16px;
            transform: rotate(-5deg);
        }

        .graphic-1 {
            bottom: 20%;
            left: 10%;
            animation: float 6s ease-in-out infinite;
        }

        .graphic-2 {
            top: 30%;
            right: 10%;
            transform: rotate(5deg);
            animation: float 7s ease-in-out infinite reverse;
        }

        .graphic-icon {
            width: 48px;
            height: 48px;
            border-radius: 16px;
            background: var(--text-main);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.2rem;
        }
        
        .graphic-2 .graphic-icon {
            background: var(--accent-gradient);
        }

        .graphic-text h4 {
            font-size: 1.1rem;
            font-weight: 700;
            color: var(--text-main);
            margin-bottom: 2px;
        }

        .graphic-text p {
            font-size: 0.85rem;
            color: var(--text-muted);
            font-weight: 500;
            font-family: 'Outfit', sans-serif;
        }


        /* ----- PREMIUM STATS STRIP ----- */
        .stats-section {
            padding: 80px 0;
            position: relative;
            z-index: 10;
            background: transparent;
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 32px;
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            border: 1px solid rgba(255, 255, 255, 0.5);
            border-radius: var(--radius-lg);
            padding: 48px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.03);
            text-align: center;
        }

        .stat-item {
            position: relative;
        }
        
        .stat-item:not(:last-child)::after {
            content: '';
            position: absolute;
            right: -16px;
            top: 20%;
            height: 60%;
            width: 1px;
            background: var(--border-light);
        }

        .stat-value {
            font-family: 'Outfit', sans-serif;
            font-size: 3rem;
            font-weight: 800;
            color: var(--text-main);
            line-height: 1;
            margin-bottom: 12px;
            letter-spacing: -0.03em;
        }

        .stat-label {
            font-size: 1rem;
            color: var(--text-muted);
            font-weight: 500;
        }

        /* ----- FEATURES ----- */
        .features {
            padding: 140px 0;
            background-color: var(--bg-base);
            position: relative;
        }

        .section-header {
            text-align: center;
            max-width: 650px;
            margin: 0 auto 80px;
        }

        .section-badge {
            display: inline-block;
            color: var(--accent-primary);
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 0.95rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 20px;
        }

        .section-title {
            font-size: 3rem;
            font-weight: 800;
            line-height: 1.1;
            margin-bottom: 24px;
        }

        .section-desc {
            color: var(--text-muted);
            font-size: 1.25rem;
            line-height: 1.6;
        }

        .features-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 40px;
        }

        .feature-card {
            background: var(--bg-surface);
            padding: 48px 40px;
            border-radius: var(--radius-md);
            border: 1px solid var(--border-light);
            transition: all 0.4s cubic-bezier(0.16, 1, 0.3, 1);
            position: relative;
            overflow: hidden;
            z-index: 1;
        }
        
        .feature-card::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0; bottom: 0;
            background: linear-gradient(180deg, rgba(255,255,255,0.8) 0%, rgba(255,255,255,0) 100%);
            z-index: -1;
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .feature-card:hover {
            transform: translateY(-8px);
            box-shadow: 0 20px 40px rgba(0,0,0,0.06);
            border-color: rgba(0,0,0,0.08);
            background: var(--bg-base);
        }
        
        .feature-card:hover::before {
            opacity: 1;
        }

        .feature-icon {
            width: 64px;
            height: 64px;
            border-radius: var(--radius-sm);
            background: var(--bg-base);
            box-shadow: 0 10px 20px rgba(0,0,0,0.05);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            color: var(--text-main);
            margin-bottom: 32px;
            transition: all 0.4s ease;
        }
        
        .feature-card:hover .feature-icon {
            background: var(--text-main);
            color: white;
            transform: scale(1.05);
        }

        .feature-title {
            font-size: 1.5rem;
            font-weight: 700;
            margin-bottom: 16px;
            color: var(--text-main);
        }

        .feature-desc {
            color: var(--text-muted);
            font-size: 1.05rem;
            line-height: 1.7;
        }

        /* ----- CTA PREMIUM ----- */
        .cta {
            padding: 60px 0 140px;
        }

        .cta-box {
            background: var(--text-main);
            border-radius: var(--radius-lg);
            padding: 100px 60px;
            text-align: center;
            color: var(--text-light);
            position: relative;
            overflow: hidden;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.25);
        }

        .cta-box::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: var(--accent-gradient);
        }

        .cta-box::after {
            content: '';
            position: absolute;
            width: 600px;
            height: 600px;
            background: radial-gradient(circle, rgba(255,255,255,0.08) 0%, rgba(255,255,255,0) 70%);
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            pointer-events: none;
        }

        .cta-title {
            font-size: clamp(2.5rem, 5vw, 4rem);
            font-weight: 800;
            margin-bottom: 24px;
            position: relative;
            z-index: 2;
        }

        .cta-desc {
            font-size: 1.25rem;
            color: rgba(255, 255, 255, 0.7);
            max-width: 600px;
            margin: 0 auto 48px;
            position: relative;
            z-index: 2;
        }

        .cta-actions {
            position: relative;
            z-index: 2;
        }
        
        .btn-white {
            background: white;
            color: var(--text-main);
            box-shadow: 0 10px 25px rgba(255,255,255,0.1);
        }
        
        .btn-white:hover {
            background: var(--bg-surface);
            transform: translateY(-2px);
            box-shadow: 0 15px 30px rgba(255,255,255,0.2);
        }

        /* ----- FOOTER ----- */
        .footer {
            padding: 100px 0 40px;
            background: var(--bg-surface);
            border-top: 1px solid var(--border-light);
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 80px;
            margin-bottom: 80px;
        }

        .footer-brand {
            max-width: 320px;
        }

        .footer-logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-weight: 800;
            font-size: 1.4rem;
            font-family: 'Outfit', sans-serif;
            color: var(--text-main);
            margin-bottom: 24px;
        }

        .footer-logo .logo-icon {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 32px;
            height: 32px;
            background: var(--text-main);
            color: white;
            border-radius: 8px;
            font-size: 1rem;
        }

        .footer-desc {
            color: var(--text-muted);
            font-size: 1.05rem;
            margin-bottom: 32px;
            line-height: 1.7;
        }

        .footer-social {
            display: flex;
            gap: 16px;
        }

        .footer-social a {
            display: flex;
            align-items: center;
            justify-content: center;
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background: white;
            color: var(--text-main);
            font-size: 1.2rem;
            box-shadow: 0 4px 10px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .footer-social a:hover {
            background: var(--text-main);
            color: white;
            transform: translateY(-3px);
        }

        .footer-title {
            font-family: 'Outfit', sans-serif;
            font-weight: 700;
            font-size: 1.1rem;
            margin-bottom: 32px;
            color: var(--text-main);
        }

        .footer-links {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .footer-links a {
            color: var(--text-muted);
            font-size: 1.05rem;
            font-weight: 500;
            transition: color 0.2s;
        }

        .footer-links a:hover {
            color: var(--text-main);
        }

        .footer-bottom {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 40px;
            border-top: 1px solid var(--border-light);
            color: var(--text-muted);
            font-size: 0.95rem;
        }

        .footer-legal {
            display: flex;
            gap: 32px;
        }

        /* ----- RESPONSIVE ----- */
        @media (max-width: 1200px) {
            .abstract-graphic { display: none; }
        }

        @media (max-width: 1024px) {
            .hero-title { font-size: 4rem; }
            .features-grid { grid-template-columns: repeat(2, 1fr); }
            .footer-grid { grid-template-columns: 1fr 1fr; gap: 60px; }
            .stats-grid { grid-template-columns: repeat(2, 1fr); padding: 32px; }
            .stat-item:nth-child(2)::after { display: none; }
            .stat-item:nth-child(1)::after, .stat-item:nth-child(3)::after { right: -16px; }
        }

        @media (max-width: 768px) {
            .nav-links, .nav-actions { display: none; }
            .hero { min-height: auto; padding: 160px 0 80px; }
            .hero-title { font-size: 3rem; }
            .features-grid { grid-template-columns: 1fr; }
            .footer-grid { grid-template-columns: 1fr; gap: 40px; }
            .stats-grid { grid-template-columns: 1fr; gap: 40px; }
            .stat-item::after { display: none !important; }
            .cta-box { padding: 60px 30px; }
            .cta-title { font-size: 2.5rem; }
            .hero-actions { flex-direction: column; width: 100%; }
            .hero-actions .btn { width: 100%; }
        }

        @media (max-width: 640px) {
            .footer-bottom { flex-direction: column; gap: 24px; text-align: center; }
            .footer-legal { flex-direction: column; gap: 16px; }
        }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar" id="navbar">
        <div class="container nav-container">
            <a href="/" class="nav-logo">
                <div class="logo-icon"><i class="fas fa-gem"></i></div>
                Tiga Berlian
            </a>

            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#keunggulan">Keunggulan</a></li>
            </ul>

            <div class="nav-actions">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary">Dashboard Anggota</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline">Masuk</a>
                        <a href="{{ route('register') }}" class="btn btn-primary">Buka Akun</a>
                    @endauth
                @endif
            </div>
        </div>
    </nav>

    <!-- PREMIUM HERO NO CARD -->
    <section class="hero" id="beranda">
        <!-- Abstract premium graphics -->
        <div class="abstract-graphic graphic-1 animate-up delay-2">
            <div class="graphic-icon"><i class="fas fa-shield-alt"></i></div>
            <div class="graphic-text">
                <h4>Aman & Diawasi</h4>
                <p>Otoritas Resmi</p>
            </div>
        </div>
        
        <div class="abstract-graphic graphic-2 animate-up delay-3">
            <div class="graphic-icon"><i class="fas fa-bolt"></i></div>
            <div class="graphic-text">
                <h4>Pencairan Cepat</h4>
                <p>Dalam 24 Jam</p>
            </div>
        </div>

        <div class="container">
            <div class="hero-content">
                <div class="hero-badge animate-up">
                    <i class="fas fa-star"></i> Koperasi Digital Generasi Baru
                </div>
                
                <h1 class="hero-title animate-up delay-1">
                    Kelola finansial Anda dengan <span class="highlight">cerdas dan elegan.</span>
                </h1>
                
                <p class="hero-desc animate-up delay-2">
                    Langkah finansial terbaik dimulai di sini. Nikmati kemudahan simpan pinjam berbasis digital dengan transparansi penuh, imbal hasil maksimal, dan bunga paling rendah.
                </p>
                
                <div class="hero-actions animate-up delay-3">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-accent">
                            Pergi ke Dashboard Anggota <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-primary">
                            Mulai Sekarang <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#layanan" class="btn btn-outline">
                            Pelajari Layanan
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- STATS -->
    <section class="stats-section">
        <div class="container">
            <div class="stats-grid animate-up">
                <div class="stat-item">
                    <div class="stat-value">Rp12M+</div>
                    <div class="stat-label">Total Dana Kelolaan</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">5.000+</div>
                    <div class="stat-label">Anggota Terdaftar</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">0.5%</div>
                    <div class="stat-label">Bunga Pinjaman Paling Rendah</div>
                </div>
                <div class="stat-item">
                    <div class="stat-value">20th</div>
                    <div class="stat-label">Pengalaman Finansial</div>
                </div>
            </div>
        </div>
    </section>

    <!-- LAYANAN/FEATURES -->
    <section class="features" id="layanan">
        <div class="container">
            <div class="section-header">
                <div class="section-badge">Layanan Eksekutif</div>
                <h2 class="section-title">Dirancang untuk kebutuhan<br>masa depan Anda.</h2>
                <p class="section-desc">Kami memadukan teknologi terbaru dengan prinsip koperasi yang terpercaya untuk memberikan pengalaman finansial terbaik.</p>
            </div>

            <div class="features-grid">
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-wallet"></i></div>
                    <h3 class="feature-title">Simpanan Dinamis</h3>
                    <p class="feature-desc">Mulai bangun fondasi keuangan Anda melalui simpanan pokok, wajib, dan sukarela yang dirancang memberi imbal hasil stabil dan jelas.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-hand-holding-usd"></i></div>
                    <h3 class="feature-title">Pinjaman Cepat</h3>
                    <p class="feature-desc">Saat Anda membutuhkan dana, kami hadir dengan pengajuan fleksibel, persetujuan instan, dan proses administrasi yang 100% transparan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
                    <h3 class="feature-title">Dashboard Analitik</h3>
                    <p class="feature-desc">Pantau pertumbuhan aset, status kredit, histori angsuran, serta jadwal jatuh tempo langsung di genggaman Anda kapan pun dibutuhkan.</p>
                </div>
                <div class="feature-card">
                    <div class="feature-icon"><i class="fas fa-lock"></i></div>
                    <h3 class="feature-title">Keamanan Premium</h3>
                    <p class="feature-desc">Platform kami diperkuat dengan infrastruktur keamanan level institusi finansial untuk menjamin setiap sen dana Anda terkendali penuh.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA -->
    <section class="cta" id="keunggulan">
        <div class="container">
            <div class="cta-box">
                <h2 class="cta-title">Siap memulai perjalanan finansial Anda?</h2>
                <p class="cta-desc">Bergabung sekarang dengan ribuan anggota yang telah membuktikan kemudahan bertransaksi bersama Tiga Berlian.</p>
                <div class="cta-actions">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-white">Pergi ke Dashboard</a>
                    @else
                        <a href="{{ route('register') }}" class="btn btn-white">Buka Akun Anggota Gratis</a>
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
                    <a href="/" class="footer-logo">
                        <div class="logo-icon"><i class="fas fa-gem"></i></div>
                        Tiga Berlian
                    </a>
                    <p class="footer-desc">Solusi finansial eksklusif dan cerdas untuk kemerdekaan finansial masa depan Anda.</p>
                    <div class="footer-social">
                        <a href="#"><i class="fab fa-twitter"></i></a>
                        <a href="#"><i class="fab fa-instagram"></i></a>
                        <a href="#"><i class="fab fa-linkedin-in"></i></a>
                    </div>
                </div>
                <div>
                    <h4 class="footer-title">Koperasi</h4>
                    <div class="footer-links">
                        <a href="#">Simpanan Eksekutif</a>
                        <a href="#">Pinjaman Personal</a>
                        <a href="#">Kalkulator Bunga</a>
                        <a href="#">Laporan Tahunan</a>
                    </div>
                </div>
                <div>
                    <h4 class="footer-title">Perusahaan</h4>
                    <div class="footer-links">
                        <a href="#">Tentang Kami</a>
                        <a href="#">Inovasi</a>
                        <a href="#">Karir</a>
                        <a href="#">Pusat Berita</a>
                    </div>
                </div>
                <div>
                    <h4 class="footer-title">Privasi & Legal</h4>
                    <div class="footer-links">
                        <a href="#">Pusat Bantuan</a>
                        <a href="#">FAQ Terkait OJK</a>
                        <a href="#">Syarat & Ketentuan</a>
                        <a href="#">Kebijakan Privasi Data</a>
                    </div>
                </div>
            </div>
            <div class="footer-bottom">
                <div>&copy; {{ date('Y') }} Koperasi Tiga Berlian. Hak cipta dilindungi oleh undang-undang.</div>
                <div class="footer-legal">
                    <a href="#">Kebijakan Proteksi Data</a>
                    <a href="#">Ketentuan Layanan Digital</a>
                </div>
            </div>
        </div>
    </footer>

    <script>
        // Navbar scroll effect
        window.addEventListener('scroll', () => {
            const nav = document.getElementById('navbar');
            if (window.scrollY > 20) {
                nav.classList.add('scrolled');
            } else {
                nav.classList.remove('scrolled');
            }
        });

        // Simple Intersection Observer for scroll animations
        document.addEventListener("DOMContentLoaded", function() {
            const observer = new IntersectionObserver((entries) => {
                entries.forEach(entry => {
                    if (entry.isIntersecting) {
                        entry.target.style.animationPlayState = 'running';
                        entry.target.style.opacity = 1; // if using transition instead of fill-mode
                        observer.unobserve(entry.target);
                    }
                });
            }, { threshold: 0.1 });

            document.querySelectorAll('.animate-up, .feature-card').forEach(el => {
                // Adjust animation state if desired to run on scroll
                // observer.observe(el);
            });
        });
    </script>
</body>
</html>