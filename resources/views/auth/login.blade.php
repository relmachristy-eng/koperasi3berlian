@extends('layouts.master')

@section('title', 'Login - Koperasi Tiga Berlian')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Sora:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,600;1,500&display=swap');

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --crimson:      #B91C1C;
        --crimson-dark: #7F1D1D;
        --crimson-mid:  #DC2626;
        --crimson-glow: rgba(185, 28, 28, 0.22);
        --gold:         #D4A847;
        --gold-light:   #F5D77E;
        --bg-dark:      #0D0605;
        --bg-card:      rgba(255,255,255,0.04);
        --surface:      #FAFAF9;
        --white:        #FFFFFF;
        --border-dim:   rgba(255,255,255,0.08);
        --border-gold:  rgba(212,168,71,0.35);
        --text-on-dark: rgba(255,255,255,0.88);
        --text-muted:   rgba(255,255,255,0.42);
        --text-dark:    #18120F;
        --text-mid:     #6B5C54;
        --font-body:    'Sora', sans-serif;
        --font-display: 'Cormorant Garamond', serif;
    }

    html, body {
        height: 100%;
        width: 100%;
        overflow: hidden;
        background: var(--bg-dark);
        font-family: var(--font-body);
    }

    /* ── FULL SCREEN LAYOUT ── */
    .login-root {
        position: fixed;
        inset: 0;
        display: grid;
        grid-template-columns: 1fr 500px;
        overflow: hidden;
    }

    /* ════════════════════════════
       LEFT — cinematic dark panel
    ════════════════════════════ */
    .panel-left {
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 60px 64px;
        overflow: hidden;
        background: var(--bg-dark);
    }

    /* Layered atmosphere */
    .panel-left::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 70% 50% at 20% 20%, rgba(185,28,28,0.3) 0%, transparent 60%),
            radial-gradient(ellipse 55% 65% at 80% 90%, rgba(127,29,29,0.22) 0%, transparent 55%),
            radial-gradient(ellipse 40% 40% at 60% 40%, rgba(212,168,71,0.06) 0%, transparent 50%);
    }

    /* Fine noise texture overlay */
    .panel-left::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image: url("data:image/svg+xml,%3Csvg viewBox='0 0 256 256' xmlns='http://www.w3.org/2000/svg'%3E%3Cfilter id='n'%3E%3CfeTurbulence type='fractalNoise' baseFrequency='0.9' numOctaves='4' stitchTiles='stitch'/%3E%3C/filter%3E%3Crect width='100%25' height='100%25' filter='url(%23n)' opacity='0.04'/%3E%3C/svg%3E");
        background-size: 200px 200px;
        pointer-events: none;
        z-index: 0;
    }

    /* ── Decorative circles ── */
    .deco-ring {
        position: absolute;
        border-radius: 50%;
        border: 1px solid rgba(185,28,28,0.15);
        pointer-events: none;
        z-index: 1;
    }
    .deco-ring-1 {
        width: 460px; height: 460px;
        top: 50%; right: -200px;
        transform: translateY(-50%);
        animation: slow-spin 60s linear infinite;
    }
    .deco-ring-2 {
        width: 320px; height: 320px;
        top: 50%; right: -130px;
        transform: translateY(-50%);
        border-style: dashed;
        border-color: rgba(212,168,71,0.1);
        animation: slow-spin 40s linear infinite reverse;
    }
    .deco-ring-3 {
        width: 180px; height: 180px;
        top: 50%; right: -58px;
        transform: translateY(-50%);
        border-color: rgba(185,28,28,0.2);
    }

    /* Corner diamond */
    .deco-diamond {
        position: absolute;
        top: 52px; right: 52px;
        width: 10px; height: 10px;
        background: var(--gold);
        transform: rotate(45deg);
        opacity: 0.7;
        z-index: 2;
    }

    @keyframes slow-spin {
        to { transform: translateY(-50%) rotate(360deg); }
    }

    /* ── Left Content ── */
    .left-content { position: relative; z-index: 3; }

    .l-eyebrow {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 24px;
    }

    .l-eyebrow-line {
        width: 32px; height: 1px;
        background: linear-gradient(90deg, var(--gold), transparent);
    }

    .l-eyebrow-text {
        font-size: 10px;
        font-weight: 600;
        letter-spacing: 0.2em;
        text-transform: uppercase;
        color: var(--gold);
    }

    .l-heading {
        font-family: var(--font-display);
        font-size: clamp(36px, 3.8vw, 60px);
        color: var(--white);
        line-height: 1.12;
        margin-bottom: 20px;
        font-weight: 600;
    }

    .l-heading em {
        font-style: italic;
        font-weight: 500;
        color: #F5D77E;
    }

    .l-desc {
        font-size: 14px;
        color: var(--text-muted);
        line-height: 1.85;
        max-width: 360px;
        margin-bottom: 52px;
        font-weight: 300;
    }

    /* Stats row */
    .l-stats {
        display: flex;
        gap: 0;
        border: 1px solid rgba(255,255,255,0.07);
        border-radius: 14px;
        overflow: hidden;
        backdrop-filter: blur(10px);
        background: rgba(255,255,255,0.03);
        max-width: 380px;
    }

    .l-stat {
        flex: 1;
        padding: 18px 20px;
        display: flex;
        flex-direction: column;
        gap: 4px;
        position: relative;
    }

    .l-stat + .l-stat::before {
        content: '';
        position: absolute;
        left: 0; top: 20%; bottom: 20%;
        width: 1px;
        background: rgba(255,255,255,0.07);
    }

    .l-stat-num {
        font-family: var(--font-display);
        font-size: 28px;
        font-weight: 600;
        color: var(--gold-light);
        line-height: 1;
    }

    .l-stat-lbl {
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 0.08em;
        text-transform: uppercase;
        color: var(--text-muted);
    }

    /* ════════════════════════════
       RIGHT — glassy form panel
    ════════════════════════════ */
    .panel-right {
        position: relative;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--surface);
        overflow-y: auto;
        overflow-x: hidden;
    }

    /* Crimson edge glow */
    .panel-right::before {
        content: '';
        position: absolute;
        left: 0; top: 15%; bottom: 15%;
        width: 1px;
        background: linear-gradient(to bottom, transparent, var(--crimson-mid), transparent);
        opacity: 0.5;
    }

    /* Top bar */
    .panel-right::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 2px;
        background: linear-gradient(90deg,
            transparent 0%,
            var(--crimson) 30%,
            var(--gold) 60%,
            var(--crimson) 80%,
            transparent 100%
        );
    }

    .form-wrapper {
        width: 100%;
        max-width: 380px;
        padding: 48px 32px;
        animation: fade-up 0.6s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes fade-up {
        from { opacity: 0; transform: translateY(28px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Logo ── */
    .logo-block {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 44px;
    }

    .logo-gem {
        position: relative;
        width: 48px; height: 48px;
        flex-shrink: 0;
    }

    .logo-gem-inner {
        width: 48px; height: 48px;
        background: var(--crimson);
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        font-size: 19px;
        position: relative;
        box-shadow: 0 8px 24px rgba(185,28,28,0.38), 0 2px 6px rgba(185,28,28,0.2);
    }

    /* Gold corner accent on logo */
    .logo-gem-inner::after {
        content: '';
        position: absolute;
        top: -3px; right: -3px;
        width: 8px; height: 8px;
        border-radius: 50%;
        background: var(--gold);
        border: 2px solid var(--surface);
    }

    .logo-text-block { display: flex; flex-direction: column; }

    .logo-name {
        font-family: var(--font-display);
        font-size: 18px;
        font-weight: 600;
        color: var(--text-dark);
        letter-spacing: 0.03em;
        line-height: 1.1;
    }

    .logo-name span { color: var(--crimson); }

    .logo-tagline {
        font-size: 10px;
        font-weight: 500;
        letter-spacing: 0.16em;
        text-transform: uppercase;
        color: var(--text-mid);
        margin-top: 3px;
    }

    /* ── Greeting ── */
    .greeting-heading {
        font-family: var(--font-display);
        font-size: 30px;
        font-weight: 600;
        color: var(--text-dark);
        line-height: 1.15;
        margin-bottom: 6px;
    }

    .greeting-sub {
        font-size: 13px;
        color: var(--text-mid);
        margin-bottom: 36px;
        font-weight: 400;
    }

    /* ── Alerts ── */
    .f-alert {
        display: flex;
        align-items: center;
        gap: 10px;
        padding: 12px 16px;
        border-radius: 10px;
        font-size: 13.5px;
        margin-bottom: 24px;
        animation: fade-up 0.35s ease both;
        border-left: 3px solid;
    }

    .f-alert-success {
        background: #F0FDF4;
        border-color: #22C55E;
        color: #15803D;
    }

    .f-alert-danger {
        background: #FEF2F2;
        border-color: var(--crimson);
        color: var(--crimson-dark);
    }

    .f-alert i { font-size: 14px; flex-shrink: 0; }

    /* ── Floating-label Fields ── */
    .field { margin-bottom: 20px; }

    .field-float {
        position: relative;
    }

    .field-float label {
        position: absolute;
        left: 44px;
        top: 50%;
        transform: translateY(-50%);
        font-size: 14px;
        color: #AAA;
        pointer-events: none;
        transition: all 0.22s cubic-bezier(.4,0,.2,1);
        background: transparent;
        font-weight: 400;
        white-space: nowrap;
    }

    .field-float input:focus ~ label,
    .field-float input:not(:placeholder-shown) ~ label {
        top: 0;
        left: 36px;
        transform: translateY(-50%);
        font-size: 11px;
        font-weight: 600;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        color: var(--crimson);
        background: var(--surface);
        padding: 0 6px;
    }

    .field-icon {
        position: absolute;
        left: 15px;
        top: 50%;
        transform: translateY(-50%);
        color: #C5BAB7;
        font-size: 13.5px;
        pointer-events: none;
        transition: color 0.2s;
        z-index: 1;
    }

    .field-float input:focus ~ .field-icon-after,
    .field-float:focus-within .field-icon {
        color: var(--crimson);
    }

    .field-input {
        width: 100%;
        padding: 16px 44px 16px 44px;
        background: #FFFFFF;
        border: 1.5px solid #E8E3E1;
        border-radius: 11px;
        color: var(--text-dark);
        font-family: var(--font-body);
        font-size: 14.5px;
        font-weight: 400;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s, background 0.2s;
    }

    .field-input::placeholder { color: transparent; }

    .field-input:focus {
        border-color: var(--crimson);
        box-shadow: 0 0 0 4px rgba(185,28,28,0.08);
        background: #FFFFFF;
    }

    .field-input.is-invalid {
        border-color: rgba(185,28,28,0.55);
        background: #FEF2F2;
    }

    /* toggle pw icon */
    .btn-pw-toggle {
        position: absolute;
        right: 14px;
        top: 50%;
        transform: translateY(-50%);
        background: none;
        border: none;
        cursor: pointer;
        color: #C5BAB7;
        font-size: 13px;
        padding: 4px 6px;
        transition: color 0.2s;
        z-index: 2;
    }

    .btn-pw-toggle:hover { color: var(--crimson); }

    .field-error {
        font-size: 12px;
        color: var(--crimson);
        margin-top: 7px;
        display: flex;
        align-items: center;
        gap: 5px;
        padding-left: 2px;
    }

    /* ── Remember Me ── */
    .form-options {
        display: flex;
        align-items: center;
        margin-bottom: 28px;
    }

    .check-wrap {
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        user-select: none;
    }

    .check-wrap input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 18px; height: 18px;
        border: 1.5px solid #D6CECC;
        border-radius: 5px;
        background: #fff;
        cursor: pointer;
        position: relative;
        transition: all 0.18s ease;
        flex-shrink: 0;
    }

    .check-wrap input[type="checkbox"]:checked {
        background: var(--crimson);
        border-color: var(--crimson);
    }

    .check-wrap input[type="checkbox"]:checked::after {
        content: '';
        position: absolute;
        left: 4.5px; top: 2px;
        width: 5px; height: 9px;
        border: 2px solid #fff;
        border-top: none; border-left: none;
        transform: rotate(44deg);
    }

    .check-wrap span {
        font-size: 13px;
        color: var(--text-mid);
        font-weight: 400;
    }

    /* ── Submit ── */
    .btn-submit {
        width: 100%;
        padding: 15px 20px;
        background: var(--crimson);
        color: #fff;
        border: none;
        border-radius: 11px;
        font-family: var(--font-body);
        font-size: 13.5px;
        font-weight: 700;
        letter-spacing: 0.1em;
        text-transform: uppercase;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: background 0.2s, transform 0.18s, box-shadow 0.2s;
        box-shadow: 0 6px 24px rgba(185,28,28,0.32);
        position: relative;
        overflow: hidden;
    }

    .btn-submit-shimmer {
        position: absolute;
        top: 0; left: -120%;
        width: 60%; height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.18), transparent);
        transform: skewX(-20deg);
        transition: left 0.5s ease;
    }

    .btn-submit:hover .btn-submit-shimmer { left: 160%; }

    .btn-submit:hover {
        background: var(--crimson-mid);
        transform: translateY(-2px);
        box-shadow: 0 10px 32px rgba(185,28,28,0.42);
    }

    .btn-submit:active {
        transform: translateY(0);
        box-shadow: 0 4px 14px rgba(185,28,28,0.26);
    }

    /* ── Footer ── */
    .form-footer-wrap {
        margin-top: 32px;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }

    .footer-divider-line {
        flex: 1;
        height: 1px;
        background: #EDE8E6;
    }

    .footer-or {
        font-size: 11px;
        color: #C5BAB7;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .form-footer {
        text-align: center;
        font-size: 13px;
        color: var(--text-mid);
        margin-top: 18px;
    }

    .form-footer a {
        color: var(--crimson);
        text-decoration: none;
        font-weight: 600;
        transition: opacity 0.2s;
    }

    .form-footer a:hover { text-decoration: underline; opacity: 0.85; }

    /* ── Live indicator ── */
    .live-pill {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(185,28,28,0.08);
        border: 1px solid rgba(185,28,28,0.18);
        color: var(--crimson-dark);
        font-size: 10.5px;
        font-weight: 600;
        letter-spacing: 0.09em;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 100px;
        margin-bottom: 20px;
    }

    .live-dot {
        width: 6px; height: 6px;
        border-radius: 50%;
        background: var(--crimson-mid);
        animation: pulse-dot 2s ease-in-out infinite;
    }

    @keyframes pulse-dot {
        0%,100% { opacity: 1; transform: scale(1); }
        50%      { opacity: 0.3; transform: scale(0.75); }
    }

    /* ── RESPONSIVE ── */
    @media (max-width: 960px) {
        .login-root {
            grid-template-columns: 1fr;
        }
        .panel-left { display: none; }
        .panel-right {
            min-height: 100vh;
            overflow-y: auto;
        }
        html, body { overflow: auto; }
    }

    @media (max-width: 480px) {
        .form-wrapper { padding: 36px 24px; }
        .greeting-heading { font-size: 26px; }
    }
</style>

<div class="login-root">

    {{-- ════ LEFT PANEL ════ --}}
    <div class="panel-left">
        <div class="deco-ring deco-ring-1"></div>
        <div class="deco-ring deco-ring-2"></div>
        <div class="deco-ring deco-ring-3"></div>
        <div class="deco-diamond"></div>

        <div class="left-content">
            <div class="l-eyebrow">
                <div class="l-eyebrow-line"></div>
                <span class="l-eyebrow-text">Koperasi Digital</span>
            </div>

            <h1 class="l-heading">
                Kelola <em>Keuangan</em><br>
                Lebih Cerdas &amp;<br>
                Transparan
            </h1>

            <p class="l-desc">
                Platform koperasi modern yang menghadirkan kemudahan transaksi simpan pinjam, laporan real-time, dan manajemen anggota dalam satu ekosistem terpadu.
            </p>

            <div class="l-stats">
                <div class="l-stat">
                    <div class="l-stat-num">3.2K+</div>
                    <div class="l-stat-lbl">Anggota Aktif</div>
                </div>
                <div class="l-stat">
                    <div class="l-stat-num">99.9%</div>
                    <div class="l-stat-lbl">Uptime</div>
                </div>
                <div class="l-stat">
                    <div class="l-stat-num">12 Thn</div>
                    <div class="l-stat-lbl">Beroperasi</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ════ RIGHT FORM PANEL ════ --}}
    <div class="panel-right">
        <div class="form-wrapper">

            {{-- Logo --}}
            <div class="logo-block">
                <div class="logo-gem">
                    <div class="logo-gem-inner">
                        <i class="fas fa-gem"></i>
                    </div>
                </div>
                <div class="logo-text-block">
                    <div class="logo-name">TIGA <span>BERLIAN</span></div>
                    <div class="logo-tagline">Portal Anggota</div>
                </div>
            </div>

            {{-- Live status --}}
            <div class="live-pill">
                <span class="live-dot"></span>
                Sistem Aktif
            </div>

            <h2 class="greeting-heading">Selamat Datang</h2>
            <p class="greeting-sub">Masuk ke akun Anda untuk melanjutkan.</p>

            {{-- Alerts --}}
            @if(session('success'))
                <div class="f-alert f-alert-success">
                    <i class="fas fa-circle-check"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="f-alert f-alert-danger">
                    <i class="fas fa-triangle-exclamation"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}" autocomplete="on">
                @csrf

                {{-- Username / Email - floating label --}}
                <div class="field">
                    <div class="field-float">
                        <i class="fas fa-user field-icon"></i>
                        <input
                            type="text"
                            id="login"
                            name="login"
                            class="field-input @error('login') is-invalid @enderror"
                            value="{{ old('login') }}"
                            placeholder=" "
                            required
                            autofocus
                            autocomplete="username">
                        <label for="login">Username atau Email</label>
                    </div>
                    @error('login')
                        <div class="field-error">
                            <i class="fas fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Password - floating label + toggle --}}
                <div class="field">
                    <div class="field-float">
                        <i class="fas fa-lock field-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field-input @error('password') is-invalid @enderror"
                            placeholder=" "
                            required
                            autocomplete="current-password">
                        <label for="password">Password</label>
                        <button type="button" class="btn-pw-toggle" id="pw-toggle" aria-label="Toggle password">
                            <i class="fas fa-eye" id="pw-icon"></i>
                        </button>
                    </div>
                    @error('password')
                        <div class="field-error">
                            <i class="fas fa-circle-exclamation"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Remember --}}
                <div class="form-options">
                    <label class="check-wrap">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya di perangkat ini</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-submit">
                    <span class="btn-submit-shimmer"></span>
                    <i class="fas fa-right-to-bracket"></i>
                    Masuk Sekarang
                </button>
            </form>

            {{-- Register link --}}
            <div class="form-footer-wrap">
                <div class="footer-divider-line"></div>
                <span class="footer-or">Atau</span>
                <div class="footer-divider-line"></div>
            </div>

            <p class="form-footer">
                Belum punya akun?
                <a href="{{ route('register') }}">Daftar sebagai anggota &rarr;</a>
            </p>

        </div>
    </div>

</div>

<script>
    // Password toggle
    const toggle = document.getElementById('pw-toggle');
    const pwInput = document.getElementById('password');
    const pwIcon = document.getElementById('pw-icon');

    toggle?.addEventListener('click', () => {
        const isText = pwInput.type === 'text';
        pwInput.type = isText ? 'password' : 'text';
        pwIcon.className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
    });

    // Auto-dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.f-alert').forEach(el => {
            el.style.transition = 'opacity 0.45s, transform 0.45s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-8px)';
            setTimeout(() => el.remove(), 450);
        });
    }, 5000);
</script>
@endsection