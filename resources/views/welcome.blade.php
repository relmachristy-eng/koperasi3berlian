<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Koperasi Tiga Berlian</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* ══════════════════════════════════════════
           RESET & ROOT
        ══════════════════════════════════════════ */
        *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }
        html { scroll-behavior: smooth; }

        :root {
            --crimson:      #A855F7;
            --crimson-mid:  #9333EA;
            --crimson-dark: #7E22CE;
            --crimson-pale: #FAF5FF;
            --gold:         #C084FC;
            --gold-light:   #A855F7;
            --bg:           #FFFFFF;
            --bg-2:         #F8FAFC;
            --surface:      #FFFFFF;
            --border:       rgba(0,0,0,0.08);
            --border-red:   rgba(168,85,247,0.25);
            --text:         #0F172A;
            --text-muted:   #475569;
            --text-dim:     #94A3B8;
            --font-body:    'Sora', sans-serif;
            --font-display: 'Outfit', serif;
            --nav-h:        76px;
        }

        body {
            font-family: var(--font-body);
            background: var(--bg);
            color: var(--text);
            line-height: 1.65;
            overflow-x: hidden;
        }

        a { text-decoration: none; color: inherit; }
        ul { list-style: none; }

        .container {
            max-width: 1240px;
            margin: 0 auto;
            padding: 0 28px;
        }

        /* ══════════════════════════════════════════
           AMBIENT BACKGROUND
        ══════════════════════════════════════════ */
        .ambient {
            position: fixed;
            inset: 0;
            z-index: 0;
            pointer-events: none;
            overflow: hidden;
        }

        .ambient-blob {
            position: absolute;
            border-radius: 50%;
            filter: blur(110px);
        }

        .blob-1 {
            width: 580px; height: 580px;
            top: -15%; left: -12%;
            background: radial-gradient(circle, rgba(168,85,247,0.28) 0%, transparent 65%);
            animation: drift1 25s ease-in-out infinite alternate;
        }

        .blob-2 {
            width: 460px; height: 460px;
            bottom: -10%; right: -8%;
            background: radial-gradient(circle, rgba(126,34,206,0.2) 0%, transparent 65%);
            animation: drift2 30s ease-in-out infinite alternate;
        }

        .blob-3 {
            width: 300px; height: 300px;
            top: 40%; right: 15%;
            background: radial-gradient(circle, rgba(216,180,254,0.1) 0%, transparent 65%);
            animation: drift1 35s ease-in-out infinite alternate-reverse;
        }

        @keyframes drift1 { to { transform: translate(40px, 60px); } }
        @keyframes drift2 { to { transform: translate(-50px, -40px); } }

        /* Fine dot grid */
        .dot-grid {
            position: fixed;
            inset: 0;
            z-index: 0;
            background-image: radial-gradient(circle, rgba(0,0,0,0.05) 1px, transparent 1px);
            background-size: 40px 40px;
            pointer-events: none;
        }

        /* ══════════════════════════════════════════
           NAVBAR
        ══════════════════════════════════════════ */
        .navbar {
            position: fixed;
            top: 0; left: 0; right: 0;
            height: var(--nav-h);
            z-index: 1000;
            transition: background 0.35s, border-color 0.35s;
        }

        .navbar.scrolled {
            background: rgba(255,255,255,0.88);
            backdrop-filter: blur(24px);
            border-bottom: 1px solid var(--border);
        }

        .nav-inner {
            display: flex;
            align-items: center;
            justify-content: space-between;
            height: 100%;
        }

        /* Logo */
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
            font-family: var(--font-display);
            font-size: 22px;
            font-weight: 700;
            letter-spacing: 0.02em;
        }

        .logo-gem {
            width: 38px; height: 38px;
            background: var(--crimson);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 15px;
            color: #fff;
            position: relative;
            box-shadow: 0 4px 18px rgba(168,85,247,0.45);
            flex-shrink: 0;
        }

        .logo-gem::after {
            content: '';
            position: absolute;
            top: -3px; right: -3px;
            width: 8px; height: 8px;
            border-radius: 50%;
            background: var(--gold-light);
            border: 2px solid var(--bg);
        }

        .logo-text { display: flex; flex-direction: column; line-height: 1; }
        .logo-name { font-size: 18px; font-weight: 700; color: var(--text); }
        .logo-name span { color: var(--gold-light); }
        .logo-sub {
            font-family: var(--font-body);
            font-size: 9.5px;
            font-weight: 500;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: var(--text-muted);
            margin-top: 3px;
        }

        /* Nav links */
        .nav-links {
            display: flex;
            align-items: center;
            gap: 36px;
        }

        .nav-links a {
            font-size: 13.5px;
            font-weight: 500;
            color: var(--text-muted);
            letter-spacing: 0.01em;
            transition: color 0.2s;
            position: relative;
        }

        .nav-links a::after {
            content: '';
            position: absolute;
            bottom: -4px; left: 0; right: 0;
            height: 1px;
            background: var(--gold-light);
            transform: scaleX(0);
            transition: transform 0.25s;
            transform-origin: left;
        }

        .nav-links a:hover { color: var(--crimson); }
        .nav-links a:hover::after { transform: scaleX(1); }

        /* Nav actions */
        .nav-actions { display: flex; align-items: center; gap: 12px; }

        .btn-ghost {
            padding: 9px 20px;
            border: 1px solid var(--border);
            border-radius: 100px;
            font-family: var(--font-body);
            font-size: 13px;
            font-weight: 500;
            color: var(--text-muted);
            background: none;
            cursor: pointer;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 7px;
        }

        .btn-ghost:hover {
            border-color: var(--crimson);
            color: var(--crimson);
            background: var(--crimson-pale);
        }

        .btn-cta {
            padding: 10px 22px;
            background: var(--crimson);
            border-radius: 100px;
            font-family: var(--font-body);
            font-size: 13px;
            font-weight: 600;
            color: #fff;
            cursor: pointer;
            transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
            box-shadow: 0 4px 20px rgba(168,85,247,0.38);
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: none;
        }

        .btn-cta:hover {
            background: var(--crimson-mid);
            transform: translateY(-2px);
            box-shadow: 0 8px 28px rgba(168,85,247,0.48);
        }

        /* Hamburger */
        .hamburger {
            display: none;
            flex-direction: column;
            gap: 5px;
            background: none;
            border: none;
            cursor: pointer;
            padding: 6px;
            z-index: 1010;
        }

        .hamburger span {
            display: block;
            width: 24px; height: 2px;
            background: var(--text-muted);
            border-radius: 2px;
            transition: all 0.28s;
        }

        .hamburger.open span:nth-child(1) { transform: rotate(45deg) translate(5px, 5px); background: var(--crimson); }
        .hamburger.open span:nth-child(2) { opacity: 0; }
        .hamburger.open span:nth-child(3) { transform: rotate(-45deg) translate(5px, -5px); background: var(--crimson); }

        /* Mobile drawer */
        .mobile-menu {
            display: none;
            position: fixed;
            top: 0; left: 0; right: 0; bottom: 0;
            z-index: 999;
            background: rgba(255,255,255,0.97);
            backdrop-filter: blur(24px);
            flex-direction: column;
            align-items: center;
            justify-content: center;
            gap: 36px;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.3s;
        }

        .mobile-menu.open {
            display: flex;
            opacity: 1;
            pointer-events: all;
        }

        .mobile-menu a {
            font-family: var(--font-display);
            font-size: 36px;
            font-weight: 700;
            color: var(--text-muted);
            transition: color 0.2s;
        }

        .mobile-menu a:hover { color: var(--crimson); }

        .mobile-actions {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 240px;
            margin-top: 16px;
        }

        .mobile-actions .btn-ghost,
        .mobile-actions .btn-cta {
            width: 100%;
            justify-content: center;
            padding: 14px 20px;
            font-size: 14px;
        }

        /* ══════════════════════════════════════════
           HERO
        ══════════════════════════════════════════ */
        .hero {
            position: relative;
            z-index: 1;
            min-height: 100vh;
            display: flex;
            align-items: center;
            padding-top: var(--nav-h);
            padding-bottom: 80px;
        }

        .hero-inner {
            text-align: center;
            max-width: 820px;
            margin: 0 auto;
        }

        .hero-eyebrow {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            border: 1px solid var(--border-red);
            background: rgba(168,85,247,0.08);
            border-radius: 100px;
            padding: 7px 18px;
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            color: rgba(216,180,254,0.9);
            margin-bottom: 28px;
            animation: rise 0.7s cubic-bezier(.22,1,.36,1) both;
        }

        .eyebrow-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: var(--crimson-mid);
            animation: blink 2s ease-in-out infinite;
        }

        @keyframes blink { 0%,100%{opacity:1;}50%{opacity:0.2;} }

        .hero-title {
            font-family: var(--font-display);
            font-size: clamp(44px, 6.5vw, 88px);
            font-weight: 700;
            line-height: 1.06;
            color: var(--text);
            margin-bottom: 24px;
            animation: rise 0.7s 0.1s cubic-bezier(.22,1,.36,1) both;
        }

        .hero-title em {
            font-style: italic;
            font-weight: 500;
            color: var(--gold-light);
        }

        .hero-desc {
            font-size: 16px;
            color: var(--text-muted);
            line-height: 1.85;
            max-width: 520px;
            margin: 0 auto 44px;
            font-weight: 300;
            animation: rise 0.7s 0.2s cubic-bezier(.22,1,.36,1) both;
        }

        .hero-btns {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            animation: rise 0.7s 0.3s cubic-bezier(.22,1,.36,1) both;
        }

        .btn-hero-primary {
            padding: 15px 32px;
            background: var(--crimson);
            border-radius: 100px;
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 600;
            color: #fff;
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
            box-shadow: 0 6px 28px rgba(168,85,247,0.42);
            position: relative;
            overflow: hidden;
        }

        .btn-hero-primary::before {
            content: '';
            position: absolute;
            top: 0; left: -100%;
            width: 60%; height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255,255,255,0.15), transparent);
            transform: skewX(-20deg);
            transition: left 0.5s;
        }

        .btn-hero-primary:hover::before { left: 160%; }
        .btn-hero-primary:hover {
            background: var(--crimson-mid);
            transform: translateY(-2px);
            box-shadow: 0 10px 38px rgba(168,85,247,0.52);
        }

        .btn-hero-outline {
            padding: 14px 28px;
            border: 1px solid var(--border);
            border-radius: 100px;
            font-family: var(--font-body);
            font-size: 14px;
            font-weight: 500;
            color: var(--text-muted);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            transition: border-color 0.2s, color 0.2s, background 0.2s;
        }

        .btn-hero-outline:hover {
            border-color: var(--crimson);
            color: var(--crimson);
            background: var(--crimson-pale);
        }

        /* Scroll indicator */
        .scroll-hint {
            position: absolute;
            bottom: 36px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 8px;
            color: var(--text-dim);
            font-size: 10px;
            letter-spacing: 0.14em;
            text-transform: uppercase;
            animation: rise 1s 0.6s both;
        }

        .scroll-line {
            width: 1px; height: 40px;
            background: linear-gradient(to bottom, transparent, var(--border-red));
            animation: scroll-pulse 2s ease-in-out infinite;
        }

        @keyframes scroll-pulse {
            0%,100% { opacity: 0.4; transform: scaleY(1); }
            50% { opacity: 1; transform: scaleY(1.15); }
        }

        /* ── Stats band ── */
        .stats-band {
            position: relative;
            z-index: 1;
            border-top: 1px solid var(--border);
            border-bottom: 1px solid var(--border);
            padding: 28px 0;
            overflow: hidden;
        }

        .stats-band::before {
            content: '';
            position: absolute;
            inset: 0;
            background: linear-gradient(90deg, var(--bg) 0%, transparent 15%, transparent 85%, var(--bg) 100%);
            z-index: 2;
            pointer-events: none;
        }

        .stats-inner {
            display: flex;
            justify-content: center;
            gap: 0;
        }

        .stat-item {
            flex: 1;
            max-width: 220px;
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 4px;
            padding: 8px 24px;
            position: relative;
        }

        .stat-item + .stat-item::before {
            content: '';
            position: absolute;
            left: 0; top: 10%; bottom: 10%;
            width: 1px;
            background: var(--border);
        }

        .stat-num {
            font-family: var(--font-display);
            font-size: 32px;
            font-weight: 700;
            color: var(--gold-light);
            line-height: 1;
        }

        .stat-lbl {
            font-size: 10.5px;
            font-weight: 500;
            letter-spacing: 0.1em;
            text-transform: uppercase;
            color: var(--text-muted);
        }

        /* ══════════════════════════════════════════
           FEATURES
        ══════════════════════════════════════════ */
        .features {
            position: relative;
            z-index: 1;
            padding: 120px 0;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-size: 10px;
            font-weight: 600;
            letter-spacing: 0.2em;
            text-transform: uppercase;
            color: var(--gold);
            margin-bottom: 18px;
        }

        .section-label::before {
            content: '';
            width: 24px; height: 1px;
            background: var(--gold);
        }

        .section-title {
            font-family: var(--font-display);
            font-size: clamp(30px, 3.5vw, 50px);
            font-weight: 700;
            color: var(--text);
            line-height: 1.12;
            margin-bottom: 16px;
        }

        .section-title em {
            font-style: italic;
            font-weight: 500;
            color: var(--gold-light);
        }

        .section-desc {
            font-size: 15px;
            color: var(--text-muted);
            line-height: 1.8;
            max-width: 420px;
            font-weight: 300;
        }

        .features-layout {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 64px;
            align-items: center;
        }

        /* Feature cards on right */
        .feature-list {
            display: flex;
            flex-direction: column;
            gap: 2px;
        }

        .feature-item {
            display: flex;
            align-items: flex-start;
            gap: 20px;
            padding: 24px 28px;
            border-radius: 14px;
            border: 1px solid transparent;
            transition: background 0.25s, border-color 0.25s;
            cursor: default;
        }

        .feature-item:hover {
            background: var(--bg-2);
            border-color: var(--border);
        }

        .fi-icon {
            width: 46px; height: 46px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 17px;
            flex-shrink: 0;
            background: rgba(168,85,247,0.12);
            border: 1px solid var(--border-red);
            color: var(--crimson-mid);
            transition: background 0.25s;
        }

        .feature-item:hover .fi-icon {
            background: rgba(168,85,247,0.2);
        }

        .fi-body { display: flex; flex-direction: column; gap: 5px; }

        .fi-title {
            font-size: 16px;
            font-weight: 600;
            color: var(--text);
        }

        .fi-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.7;
            font-weight: 300;
        }

        /* ══════════════════════════════════════════
           SERVICES GRID
        ══════════════════════════════════════════ */
        .services {
            position: relative;
            z-index: 1;
            padding: 0 0 120px;
        }

        .services-header {
            text-align: center;
            margin-bottom: 64px;
        }

        .services-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }

        .service-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: 18px;
            padding: 36px 32px;
            transition: border-color 0.3s, transform 0.3s, background 0.3s;
            position: relative;
            overflow: hidden;
        }

        .service-card::before {
            content: '';
            position: absolute;
            inset: 0;
            background: radial-gradient(ellipse 80% 80% at 50% 0%, rgba(168,85,247,0.1) 0%, transparent 70%);
            opacity: 0;
            transition: opacity 0.3s;
        }

        .service-card:hover {
            border-color: var(--border-red);
            transform: translateY(-6px);
            background: var(--bg-2);
        }

        .service-card:hover::before { opacity: 1; }

        /* Gold corner line */
        .service-card::after {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, var(--gold), transparent);
            transform: scaleX(0);
            transition: transform 0.3s;
        }

        .service-card:hover::after { transform: scaleX(1); }

        .sc-icon {
            width: 52px; height: 52px;
            border-radius: 13px;
            background: rgba(168,85,247,0.1);
            border: 1px solid var(--border-red);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            color: var(--crimson-mid);
            margin-bottom: 24px;
        }

        .sc-title {
            font-size: 18px;
            font-weight: 600;
            color: var(--text);
            margin-bottom: 10px;
        }

        .sc-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.75;
            font-weight: 300;
        }

        .sc-link {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            margin-top: 20px;
            font-size: 12.5px;
            font-weight: 600;
            letter-spacing: 0.06em;
            text-transform: uppercase;
            color: var(--crimson-mid);
            opacity: 0;
            transform: translateY(4px);
            transition: opacity 0.25s, transform 0.25s;
        }

        .service-card:hover .sc-link {
            opacity: 1;
            transform: translateY(0);
        }

        /* ══════════════════════════════════════════
           CTA SECTION
        ══════════════════════════════════════════ */
        .cta-section {
            position: relative;
            z-index: 1;
            padding: 0 0 120px;
        }

        .cta-box {
            border: 1px solid var(--border-red);
            border-radius: 24px;
            padding: 80px 60px;
            text-align: center;
            position: relative;
            overflow: hidden;
            background: rgba(168,85,247,0.06);
        }

        .cta-box::before {
            content: '';
            position: absolute;
            top: 0; left: 0; right: 0;
            height: 1px;
            background: linear-gradient(90deg, transparent, var(--crimson), var(--gold), var(--crimson), transparent);
        }

        /* Radial glow */
        .cta-box::after {
            content: '';
            position: absolute;
            top: -80px; left: 50%;
            transform: translateX(-50%);
            width: 400px; height: 240px;
            background: radial-gradient(ellipse, rgba(168,85,247,0.22) 0%, transparent 65%);
            pointer-events: none;
        }

        .cta-title {
            font-family: var(--font-display);
            font-size: clamp(30px, 3.5vw, 52px);
            font-weight: 700;
            color: var(--text);
            margin-bottom: 16px;
            position: relative;
            z-index: 1;
        }

        .cta-title em {
            font-style: italic;
            font-weight: 500;
            color: var(--gold-light);
        }

        .cta-desc {
            font-size: 15px;
            color: var(--text-muted);
            margin-bottom: 40px;
            font-weight: 300;
            position: relative;
            z-index: 1;
        }

        .cta-btns {
            display: flex;
            justify-content: center;
            align-items: center;
            gap: 14px;
            flex-wrap: wrap;
            position: relative;
            z-index: 1;
        }

        /* ══════════════════════════════════════════
           FOOTER
        ══════════════════════════════════════════ */
        .footer {
            position: relative;
            z-index: 1;
            border-top: 1px solid var(--border);
            padding: 72px 0 36px;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr 1fr;
            gap: 56px;
            margin-bottom: 56px;
        }

        .footer-brand-desc {
            font-size: 13.5px;
            color: var(--text-muted);
            line-height: 1.8;
            margin-top: 18px;
            font-weight: 300;
            max-width: 280px;
        }

        .footer-col-title {
            font-size: 11px;
            font-weight: 600;
            letter-spacing: 0.16em;
            text-transform: uppercase;
            color: var(--text-dim);
            margin-bottom: 22px;
        }

        .footer-links { display: flex; flex-direction: column; gap: 13px; }

        .footer-links a {
            font-size: 13.5px;
            color: var(--text-muted);
            font-weight: 400;
            transition: color 0.2s;
        }

        .footer-links a:hover { color: var(--crimson); }

        .footer-bottom {
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding-top: 32px;
            border-top: 1px solid var(--border);
            gap: 16px;
            flex-wrap: wrap;
        }

        .footer-copy {
            font-size: 12.5px;
            color: var(--text-dim);
        }

        .footer-badge {
            display: flex;
            align-items: center;
            gap: 7px;
            font-size: 11.5px;
            color: var(--text-dim);
        }

        .footer-badge-dot {
            width: 5px; height: 5px;
            border-radius: 50%;
            background: #22C55E;
            animation: blink 3s ease-in-out infinite;
        }

        /* ══════════════════════════════════════════
           ANIMATIONS
        ══════════════════════════════════════════ */
        @keyframes rise {
            from { opacity: 0; transform: translateY(24px); }
            to   { opacity: 1; transform: translateY(0); }
        }

        .reveal {
            opacity: 0;
            transform: translateY(28px);
            transition: opacity 0.65s cubic-bezier(.22,1,.36,1), transform 0.65s cubic-bezier(.22,1,.36,1);
        }

        .reveal.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .reveal-delay-1 { transition-delay: 0.1s; }
        .reveal-delay-2 { transition-delay: 0.2s; }
        .reveal-delay-3 { transition-delay: 0.3s; }
        .reveal-delay-4 { transition-delay: 0.4s; }

        /* ══════════════════════════════════════════
           RESPONSIVE
        ══════════════════════════════════════════ */
        @media (max-width: 1024px) {
            .features-layout {
                grid-template-columns: 1fr;
                gap: 48px;
            }

            .footer-grid {
                grid-template-columns: 1fr 1fr;
                gap: 40px;
            }
        }

        @media (max-width: 768px) {
            .nav-links,
            .nav-actions { display: none; }

            .hamburger { display: flex; }

            .hero-title { font-size: clamp(40px, 10vw, 64px); }

            .stats-inner {
                flex-wrap: wrap;
                gap: 16px;
            }

            .stat-item { flex: calc(50% - 8px); max-width: none; }
            .stat-item:nth-child(2)::before,
            .stat-item:nth-child(4)::before { display: none; }

            .services-grid { grid-template-columns: 1fr; }

            .cta-box { padding: 52px 32px; }

            .footer-grid { grid-template-columns: 1fr; gap: 36px; }

            .footer-bottom { flex-direction: column; text-align: center; }
        }

        @media (max-width: 480px) {
            .container { padding: 0 20px; }
            .hero-btns { flex-direction: column; align-items: stretch; }
            .btn-hero-primary, .btn-hero-outline { justify-content: center; }
            .cta-btns { flex-direction: column; align-items: stretch; }
            .cta-btns .btn-hero-primary,
            .cta-btns .btn-hero-outline { justify-content: center; }
            .features { padding: 80px 0; }
            .services { padding-bottom: 80px; }
            .cta-section { padding-bottom: 80px; }
            .footer { padding-top: 52px; }
        }
    </style>
</head>
<body>

    <!-- AMBIENT -->
    <div class="ambient">
        <div class="ambient-blob blob-1"></div>
        <div class="ambient-blob blob-2"></div>
        <div class="ambient-blob blob-3"></div>
    </div>
    <div class="dot-grid"></div>

    <!-- ════════ NAVBAR ════════ -->
    <nav class="navbar" id="navbar">
        <div class="container nav-inner">
            <a href="/" class="logo">
                <div class="logo-gem"><i class="fas fa-gem"></i></div>
                <div class="logo-text">
                    <div class="logo-name">TIGA <span>BERLIAN</span></div>
                    <div class="logo-sub">Koperasi Digital</div>
                </div>
            </a>

            <ul class="nav-links">
                <li><a href="#beranda">Beranda</a></li>
                <li><a href="#layanan">Layanan</a></li>
                <li><a href="#tentang">Tentang</a></li>
            </ul>

            <div class="nav-actions">
                @if(Route::has('login'))
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-cta">
                            <i class="fas fa-layout"></i> Dashboard
                        </a>
                    @else
                        <a href="{{ route('login') }}" class="btn-ghost">
                            <i class="fas fa-right-to-bracket"></i> Masuk
                        </a>
                        <a href="{{ route('register') }}" class="btn-cta">
                            Daftar <i class="fas fa-arrow-right"></i>
                        </a>
                    @endauth
                @endif
            </div>

            <button class="hamburger" id="hamburger" aria-label="Menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </nav>

    <!-- Mobile Menu -->
    <div class="mobile-menu" id="mobileMenu">
        <a href="#beranda" class="mobile-link">Beranda</a>
        <a href="#layanan" class="mobile-link">Layanan</a>
        <a href="#tentang" class="mobile-link">Tentang</a>
        <div class="mobile-actions">
            @if(Route::has('login'))
                @auth
                    <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-cta">Dashboard <i class="fas fa-arrow-right"></i></a>
                @else
                    <a href="{{ route('login') }}" class="btn-ghost">Masuk</a>
                    <a href="{{ route('register') }}" class="btn-cta">Daftar Sekarang <i class="fas fa-arrow-right"></i></a>
                @endauth
            @endif
        </div>
    </div>

    <!-- ════════ HERO ════════ -->
    <section class="hero" id="beranda">
        <div class="container">
            <div class="hero-inner">
                <div class="hero-eyebrow">
                    <span class="eyebrow-dot"></span>
                    Koperasi Terpercaya &amp; Berlisensi
                </div>
                <h1 class="hero-title">
                    Finansial <em>Cerdas</em><br>
                    Dimulai dari Sini
                </h1>
                <p class="hero-desc">
                    Platform koperasi digital modern yang menghadirkan kemudahan simpan pinjam, transparansi penuh, dan manajemen anggota yang efisien.
                </p>
                <div class="hero-btns">
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-hero-primary">
                            Masuk Dashboard <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-hero-primary">
                            Mulai Gratis <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="#layanan" class="btn-hero-outline">
                            <i class="fas fa-play"></i> Pelajari Lebih
                        </a>
                    @endauth
                </div>
            </div>
        </div>
        <div class="scroll-hint">
            <div class="scroll-line"></div>
            Scroll
        </div>
    </section>

    <!-- ════════ STATS BAND ════════ -->
    <div class="stats-band">
        <div class="container">
            <div class="stats-inner">
                <div class="stat-item">
                    <div class="stat-num">3.200+</div>
                    <div class="stat-lbl">Anggota Aktif</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">99.9%</div>
                    <div class="stat-lbl">Uptime Sistem</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">12 Thn</div>
                    <div class="stat-lbl">Beroperasi</div>
                </div>
                <div class="stat-item">
                    <div class="stat-num">Rp 48M+</div>
                    <div class="stat-lbl">Dana Dikelola</div>
                </div>
            </div>
        </div>
    </div>

    <!-- ════════ FEATURES ════════ -->
    <section class="features" id="tentang">
        <div class="container">
            <div class="features-layout">
                <div class="reveal">
                    <div class="section-label">Keunggulan Kami</div>
                    <h2 class="section-title">
                        Mengapa Memilih<br>
                        Tiga <em>Berlian</em>?
                    </h2>
                    <p class="section-desc">
                        Kami menghadirkan pengalaman koperasi yang modern dengan teknologi terkini, memastikan setiap transaksi berjalan aman, cepat, dan transparan.
                    </p>
                </div>

                <div class="feature-list">
                    <div class="feature-item reveal reveal-delay-1">
                        <div class="fi-icon"><i class="fas fa-shield-halved"></i></div>
                        <div class="fi-body">
                            <div class="fi-title">Keamanan Berlapis</div>
                            <div class="fi-desc">Enkripsi end-to-end dan autentikasi ganda untuk melindungi setiap data dan aset Anda.</div>
                        </div>
                    </div>
                    <div class="feature-item reveal reveal-delay-2">
                        <div class="fi-icon"><i class="fas fa-chart-line"></i></div>
                        <div class="fi-body">
                            <div class="fi-title">Laporan Real-Time</div>
                            <div class="fi-desc">Pantau saldo, mutasi, dan pertumbuhan aset kapan saja melalui dashboard interaktif.</div>
                        </div>
                    </div>
                    <div class="feature-item reveal reveal-delay-3">
                        <div class="fi-icon"><i class="fas fa-bolt"></i></div>
                        <div class="fi-body">
                            <div class="fi-title">Proses Kilat</div>
                            <div class="fi-desc">Pengajuan pinjaman dan pencairan simpanan diproses dalam hitungan menit, bukan hari.</div>
                        </div>
                    </div>
                    <div class="feature-item reveal reveal-delay-4">
                        <div class="fi-icon"><i class="fas fa-users"></i></div>
                        <div class="fi-body">
                            <div class="fi-title">Manajemen Anggota</div>
                            <div class="fi-desc">Kelola ribuan anggota dengan sistem yang terorganisir, efisien, dan mudah digunakan.</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ SERVICES ════════ -->
    <section class="services" id="layanan">
        <div class="container">
            <div class="services-header reveal">
                <div class="section-label" style="justify-content:center;">Layanan Kami</div>
                <h2 class="section-title">Solusi <em>Finansial</em> Lengkap</h2>
                <p class="section-desc" style="margin:12px auto 0;text-align:center;">Dirancang untuk memenuhi setiap kebutuhan keuangan anggota koperasi.</p>
            </div>

            <div class="services-grid">
                <div class="service-card reveal">
                    <div class="sc-icon"><i class="fas fa-piggy-bank"></i></div>
                    <div class="sc-title">Simpanan Anggota</div>
                    <p class="sc-desc">Tabungan dengan imbal hasil kompetitif, fleksibel, dan dapat ditarik kapan saja tanpa biaya penalti.</p>
                    <div class="sc-link">Lihat Detail <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="service-card reveal reveal-delay-1">
                    <div class="sc-icon"><i class="fas fa-hand-holding-dollar"></i></div>
                    <div class="sc-title">Pinjaman Fleksibel</div>
                    <p class="sc-desc">Bunga rendah, proses cepat, dan cicilan yang dapat disesuaikan dengan kemampuan finansial Anda.</p>
                    <div class="sc-link">Lihat Detail <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="service-card reveal reveal-delay-2">
                    <div class="sc-icon"><i class="fas fa-receipt"></i></div>
                    <div class="sc-title">Laporan Keuangan</div>
                    <p class="sc-desc">Akses riwayat transaksi lengkap, laporan bulanan, dan analitik pertumbuhan aset secara real-time.</p>
                    <div class="sc-link">Lihat Detail <i class="fas fa-arrow-right"></i></div>
                </div>
                <div class="service-card reveal reveal-delay-3">
                    <div class="sc-icon"><i class="fas fa-headset"></i></div>
                    <div class="sc-title">Dukungan Prioritas</div>
                    <p class="sc-desc">Tim dukungan kami siap membantu Anda 7 hari seminggu melalui chat, telepon, maupun email.</p>
                    <div class="sc-link">Hubungi Kami <i class="fas fa-arrow-right"></i></div>
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ CTA ════════ -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-box reveal">
                <h2 class="cta-title">
                    Siap Bergabung<br>Bersama <em>Kami</em>?
                </h2>
                <p class="cta-desc">Daftarkan diri Anda sekarang dan nikmati kemudahan pengelolaan keuangan bersama ribuan anggota lainnya.</p>
                <div class="cta-btns">
                    @auth
                        <a href="{{ route(Auth::user()->role === 'admin' ? 'admin.dashboard' : 'anggota.dashboard') }}" class="btn-hero-primary">
                            Masuk Dashboard <i class="fas fa-arrow-right"></i>
                        </a>
                    @else
                        <a href="{{ route('register') }}" class="btn-hero-primary">
                            Daftar Gratis Sekarang <i class="fas fa-arrow-right"></i>
                        </a>
                        <a href="{{ route('login') }}" class="btn-hero-outline">
                            Sudah punya akun? Masuk
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </section>

    <!-- ════════ FOOTER ════════ -->
    <footer class="footer">
        <div class="container">
            <div class="footer-grid">
                <div>
                    <a href="/" class="logo">
                        <div class="logo-gem"><i class="fas fa-gem"></i></div>
                        <div class="logo-text">
                            <div class="logo-name">TIGA <span>BERLIAN</span></div>
                        </div>
                    </a>
                    <p class="footer-brand-desc">
                        Koperasi digital terpercaya yang menghadirkan solusi finansial modern untuk masa depan yang lebih baik.
                    </p>
                </div>
                <div>
                    <div class="footer-col-title">Perusahaan</div>
                    <ul class="footer-links">
                        <li><a href="#">Tentang Kami</a></li>
                        <li><a href="#">Layanan</a></li>
                        <li><a href="#">Berita</a></li>
                        <li><a href="#">Karir</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-col-title">Produk</div>
                    <ul class="footer-links">
                        <li><a href="#">Simpanan</a></li>
                        <li><a href="#">Pinjaman</a></li>
                        <li><a href="#">Laporan</a></li>
                        <li><a href="#">Portal Anggota</a></li>
                    </ul>
                </div>
                <div>
                    <div class="footer-col-title">Legal</div>
                    <ul class="footer-links">
                        <li><a href="#">Syarat &amp; Ketentuan</a></li>
                        <li><a href="#">Kebijakan Privasi</a></li>
                        <li><a href="#">Keamanan Data</a></li>
                        <li><a href="#">Bantuan</a></li>
                    </ul>
                </div>
            </div>

            <div class="footer-bottom">
                <div class="footer-copy">
                    &copy; {{ date('Y') }} Koperasi Tiga Berlian. Hak cipta dilindungi.
                </div>
                <div class="footer-badge">
                    <span class="footer-badge-dot"></span>
                    Semua sistem operasional
                </div>
            </div>
        </div>
    </footer>

    <script>
        // ── Navbar scroll ──
        const navbar = document.getElementById('navbar');
        window.addEventListener('scroll', () => {
            navbar.classList.toggle('scrolled', window.scrollY > 20);
        });

        // ── Hamburger / Mobile Menu ──
        const hamburger = document.getElementById('hamburger');
        const mobileMenu = document.getElementById('mobileMenu');

        hamburger.addEventListener('click', () => {
            const open = mobileMenu.classList.toggle('open');
            hamburger.classList.toggle('open', open);
            document.body.style.overflow = open ? 'hidden' : '';
        });

        document.querySelectorAll('.mobile-link').forEach(link => {
            link.addEventListener('click', () => {
                mobileMenu.classList.remove('open');
                hamburger.classList.remove('open');
                document.body.style.overflow = '';
            });
        });

        // ── Scroll Reveal ──
        const revealObs = new IntersectionObserver((entries) => {
            entries.forEach(e => {
                if (e.isIntersecting) {
                    e.target.classList.add('visible');
                    revealObs.unobserve(e.target);
                }
            });
        }, { threshold: 0.12 });

        document.querySelectorAll('.reveal').forEach(el => revealObs.observe(el));
    </script>
</body>
</html>