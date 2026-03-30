@extends('layouts.master')

@section('title', 'Login - Koperasi Tiga Berlian')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700;800&display=swap');

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --red:          #C0392B;
        --red-deep:     #96281B;
        --red-light:    #E74C3C;
        --red-pale:     #FEF0EE;
        --red-glow:     rgba(192,57,43,0.18);
        --white:        #FFFFFF;
        --off-white:    #FAF7F6;
        --surface:      #FFFFFF;
        --left-bg:      #1C0A08;
        --left-mid:     #2A0F0B;
        --border-light: rgba(192,57,43,0.18);
        --text-dark:    #1A1A1A;
        --text-mid:     #5A5A5A;
        --text-muted:   rgba(255,255,255,0.5);
        --text-light:   rgba(255,255,255,0.82);
        --radius:       14px;
        --font-body:    'DM Sans', sans-serif;
        --font-display: 'Playfair Display', serif;
    }

    html, body {
        height: 100%;
        width: 100%;
        overflow: hidden;
        background: var(--left-bg);
    }

    /* ── Layout ── */
    .login-page {
        position: fixed;
        inset: 0;
        display: flex;
        font-family: var(--font-body);
        overflow: hidden;
    }

    /* ── Left Panel ── */
    .side-panel {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        padding: 56px 52px;
        overflow: hidden;
        background: var(--left-bg);
    }

    /* Red gradient atmosphere */
    .side-panel::before {
        content: '';
        position: absolute;
        inset: 0;
        background:
            radial-gradient(ellipse 65% 55% at 25% 15%, rgba(192,57,43,0.28) 0%, transparent 65%),
            radial-gradient(ellipse 50% 60% at 75% 85%, rgba(150,40,27,0.2) 0%, transparent 65%);
        z-index: 0;
    }

    /* Subtle grid texture */
    .side-panel::after {
        content: '';
        position: absolute;
        inset: 0;
        background-image:
            linear-gradient(rgba(192,57,43,0.08) 1px, transparent 1px),
            linear-gradient(90deg, rgba(192,57,43,0.08) 1px, transparent 1px);
        background-size: 44px 44px;
        z-index: 0;
    }

    .side-content {
        position: relative;
        z-index: 2;
    }

    /* Merah Putih flag accent line */
    .flag-accent {
        display: flex;
        width: 48px;
        height: 5px;
        border-radius: 3px;
        overflow: hidden;
        margin-bottom: 28px;
    }

    .flag-accent .flag-red  { flex: 1; background: var(--red-light); }
    .flag-accent .flag-white{ flex: 1; background: rgba(255,255,255,0.75); }

    .side-badge {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: rgba(192,57,43,0.2);
        border: 1px solid rgba(192,57,43,0.35);
        border-radius: 100px;
        padding: 7px 16px;
        font-size: 11.5px;
        color: rgba(255,255,255,0.8);
        letter-spacing: 0.09em;
        text-transform: uppercase;
        margin-bottom: 22px;
        font-weight: 500;
    }

    .side-badge .dot {
        width: 6px; height: 6px;
        background: #FF6B6B;
        border-radius: 50%;
        animation: blink 2s ease-in-out infinite;
    }

    @keyframes blink {
        0%,100% { opacity: 1; }
        50%      { opacity: 0.2; }
    }

    .side-heading {
        font-family: var(--font-display);
        font-size: clamp(30px, 3.2vw, 50px);
        color: #FFFFFF;
        line-height: 1.18;
        margin-bottom: 18px;
    }

    .side-heading em {
        font-style: normal;
        color: #FF8A80;
    }

    .side-desc {
        color: var(--text-muted);
        font-size: 14.5px;
        line-height: 1.75;
        max-width: 340px;
        margin-bottom: 44px;
    }

    .side-stats {
        display: flex;
        gap: 36px;
    }

    .s-stat { display: flex; flex-direction: column; gap: 4px; }

    .s-stat-val {
        font-family: var(--font-display);
        font-size: 26px;
        color: #FF8A80;
        line-height: 1;
    }

    .s-stat-lbl {
        font-size: 11px;
        color: var(--text-muted);
        text-transform: uppercase;
        letter-spacing: 0.09em;
    }

    /* Rotating ring watermark */
    .ring-watermark {
        position: absolute;
        top: 50%;
        right: -100px;
        transform: translateY(-50%);
        width: 380px;
        height: 380px;
        border-radius: 50%;
        border: 1.5px solid rgba(192,57,43,0.2);
        z-index: 1;
        animation: spin-ring 40s linear infinite;
    }

    .ring-watermark::before {
        content: '';
        position: absolute;
        inset: 32px;
        border-radius: 50%;
        border: 1px solid rgba(192,57,43,0.12);
    }

    .ring-watermark::after {
        content: '';
        position: absolute;
        inset: 72px;
        border-radius: 50%;
        border: 1px dashed rgba(192,57,43,0.1);
    }

    @keyframes spin-ring {
        from { transform: translateY(-50%) rotate(0deg); }
        to   { transform: translateY(-50%) rotate(360deg); }
    }

    /* ── Right Form Panel ── */
    .form-panel {
        width: 480px;
        flex-shrink: 0;
        display: flex;
        align-items: center;
        justify-content: center;
        background: var(--off-white);
        border-left: 1px solid rgba(192,57,43,0.15);
        padding: 40px 48px;
        position: relative;
        overflow-y: auto;
    }

    /* Top accent bar */
    .form-panel::before {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 3px;
        background: linear-gradient(90deg, var(--red-deep), var(--red), var(--red-light), var(--red), var(--red-deep));
    }

    .form-inner {
        width: 100%;
        max-width: 360px;
        animation: rise 0.55s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes rise {
        from { opacity: 0; transform: translateY(22px); }
        to   { opacity: 1; transform: translateY(0); }
    }

    /* ── Logo ── */
    .logo-area {
        display: flex;
        align-items: center;
        gap: 14px;
        margin-bottom: 38px;
    }

    .logo-icon {
        width: 50px;
        height: 50px;
        background: linear-gradient(135deg, var(--red), var(--red-deep));
        border-radius: 14px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
        color: #fff;
        flex-shrink: 0;
        box-shadow: 0 4px 18px rgba(192,57,43,0.35);
    }

    .logo-text { display: flex; flex-direction: column; }

    .logo-name {
        font-family: var(--font-display);
        font-size: 17px;
        color: var(--text-dark);
        line-height: 1.1;
        letter-spacing: 0.02em;
    }

    .logo-name span { color: var(--red); }

    .logo-sub {
        font-size: 10.5px;
        color: var(--text-mid);
        letter-spacing: 0.11em;
        text-transform: uppercase;
        margin-top: 3px;
    }

    /* ── Headings ── */
    .form-heading {
        font-family: var(--font-display);
        font-size: 27px;
        color: var(--text-dark);
        margin-bottom: 5px;
        line-height: 1.2;
    }

    .form-sub {
        font-size: 13.5px;
        color: var(--text-mid);
        margin-bottom: 32px;
    }

    /* ── Alerts ── */
    .f-alert {
        display: flex;
        align-items: flex-start;
        gap: 10px;
        padding: 13px 16px;
        border-radius: 10px;
        font-size: 13.5px;
        margin-bottom: 22px;
        animation: rise 0.4s ease both;
    }

    .f-alert-success {
        background: #EEF9F2;
        border: 1px solid #A3D9B1;
        color: #1E7C3A;
    }

    .f-alert-danger {
        background: var(--red-pale);
        border: 1px solid rgba(192,57,43,0.3);
        color: var(--red-deep);
    }

    .f-alert i { font-size: 15px; margin-top: 1px; flex-shrink: 0; }

    /* ── Fields ── */
    .field { margin-bottom: 20px; }

    .field-label {
        display: block;
        font-size: 11.5px;
        font-weight: 600;
        color: var(--text-mid);
        text-transform: uppercase;
        letter-spacing: 0.09em;
        margin-bottom: 9px;
    }

    .field-wrap {
        position: relative;
        display: flex;
        align-items: center;
    }

    .field-icon {
        position: absolute;
        left: 15px;
        color: var(--red);
        font-size: 14px;
        pointer-events: none;
        z-index: 1;
        opacity: 0.75;
    }

    .field-input {
        width: 100%;
        padding: 13px 15px 13px 42px;
        background: var(--white);
        border: 1.5px solid #E0E0E0;
        border-radius: 10px;
        color: var(--text-dark);
        font-family: var(--font-body);
        font-size: 14px;
        outline: none;
        transition: border-color 0.2s, box-shadow 0.2s;
    }

    .field-input::placeholder { color: #BBBBBB; }

    .field-input:focus {
        border-color: var(--red);
        box-shadow: 0 0 0 3px rgba(192,57,43,0.1);
    }

    .field-input.is-invalid {
        border-color: rgba(192,57,43,0.6);
        background: var(--red-pale);
    }

    .field-error {
        font-size: 12px;
        color: var(--red);
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    /* ── Remember ── */
    .form-options {
        display: flex;
        align-items: center;
        margin-bottom: 26px;
    }

    .check-label {
        display: flex;
        align-items: center;
        gap: 9px;
        cursor: pointer;
        font-size: 13px;
        color: var(--text-mid);
        user-select: none;
    }

    .check-label input[type="checkbox"] {
        appearance: none;
        -webkit-appearance: none;
        width: 17px; height: 17px;
        border: 1.5px solid #CCC;
        border-radius: 5px;
        background: var(--white);
        cursor: pointer;
        position: relative;
        transition: border-color 0.2s, background 0.2s;
        flex-shrink: 0;
    }

    .check-label input[type="checkbox"]:checked {
        background: var(--red);
        border-color: var(--red);
    }

    .check-label input[type="checkbox"]:checked::after {
        content: '';
        position: absolute;
        left: 4px; top: 1.5px;
        width: 5px; height: 9px;
        border: 2px solid #fff;
        border-top: none; border-left: none;
        transform: rotate(45deg);
    }

    /* ── Submit Button ── */
    .btn-login {
        width: 100%;
        padding: 14px;
        background: linear-gradient(135deg, var(--red) 0%, var(--red-deep) 100%);
        color: #fff;
        border: none;
        border-radius: 11px;
        font-family: var(--font-body);
        font-size: 14px;
        font-weight: 700;
        letter-spacing: 0.07em;
        text-transform: uppercase;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        transition: transform 0.2s, box-shadow 0.2s;
        box-shadow: 0 6px 22px rgba(192,57,43,0.35);
        position: relative;
        overflow: hidden;
    }

    .btn-login::before {
        content: '';
        position: absolute;
        top: 0; left: -100%;
        width: 55%;
        height: 100%;
        background: rgba(255,255,255,0.15);
        transform: skewX(-20deg);
        transition: left 0.45s ease;
    }

    .btn-login:hover::before { left: 160%; }

    .btn-login:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 30px rgba(192,57,43,0.45);
    }

    .btn-login:active {
        transform: translateY(0);
        box-shadow: 0 4px 14px rgba(192,57,43,0.3);
    }

    /* ── Divider ── */
    .divider {
        display: flex;
        align-items: center;
        gap: 14px;
        margin: 26px 0;
    }

    .divider::before, .divider::after {
        content: '';
        flex: 1;
        height: 1px;
        background: #E8E8E8;
    }

    .divider span {
        font-size: 12px;
        color: var(--text-mid);
        white-space: nowrap;
        letter-spacing: 0.05em;
    }

    /* ── Footer ── */
    .form-footer {
        text-align: center;
        font-size: 13px;
        color: var(--text-mid);
        margin-top: 4px;
    }

    .form-footer a {
        color: var(--red);
        text-decoration: none;
        font-weight: 600;
        transition: opacity 0.2s;
    }

    .form-footer a:hover { opacity: 0.72; }

    /* ── Responsive ── */
    @media (max-width: 900px) {
        .side-panel { display: none; }
        .form-panel { width: 100%; border-left: none; padding: 32px 24px; }
        html, body { overflow: auto; }
        .login-page { overflow-y: auto; min-height: 100vh; position: relative; }
    }

    @media (max-width: 480px) {
        .form-panel { padding: 24px 20px; }
        .form-heading { font-size: 23px; }
    }
</style>

<div class="login-page">

    {{-- ── LEFT PANEL ── --}}
    <div class="side-panel">
        <div class="ring-watermark"></div>
        <div class="side-content">
            <div class="flag-accent">
                <div class="flag-red"></div>
                <div class="flag-white"></div>
            </div>
            <div class="side-badge">
                <span class="dot"></span>
                Koperasi Terpercaya
            </div>
            <h1 class="side-heading">
                Kelola <em>Keuangan</em><br>Lebih Cerdas
            </h1>
            <p class="side-desc">
                Platform koperasi digital yang mempermudah transaksi simpan pinjam, laporan keuangan, dan manajemen anggota secara real-time.
            </p>
            <div class="side-stats">
                <div class="s-stat">
                    <div class="s-stat-val">3.2K+</div>
                    <div class="s-stat-lbl">Anggota Aktif</div>
                </div>
                <div class="s-stat">
                    <div class="s-stat-val">99.9%</div>
                    <div class="s-stat-lbl">Uptime</div>
                </div>
                <div class="s-stat">
                    <div class="s-stat-val">12th</div>
                    <div class="s-stat-lbl">Tahun Beroperasi</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── RIGHT FORM PANEL ── --}}
    <div class="form-panel">
        <div class="form-inner">

            {{-- Logo --}}
            <div class="logo-area">
                <div class="logo-icon">
                    <i class="fas fa-handshake"></i>
                </div>
                <div class="logo-text">
                    <div class="logo-name">TIGA <span>BERLIAN</span></div>
                    <div class="logo-sub">Portal Anggota</div>
                </div>
            </div>

            <h2 class="form-heading">Selamat Datang</h2>
            <p class="form-sub">Masuk untuk melanjutkan ke dashboard Anda.</p>

            {{-- Alerts --}}
            @if(session('success'))
                <div class="f-alert f-alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if(session('error'))
                <div class="f-alert f-alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            {{-- Form --}}
            <form method="POST" action="{{ route('login') }}">
                @csrf

                {{-- Username / Email --}}
                <div class="field">
                    <label for="login" class="field-label">Username / Email</label>
                    <div class="field-wrap">
                        <i class="fas fa-user field-icon"></i>
                        <input
                            type="text"
                            id="login"
                            name="login"
                            class="field-input @error('login') is-invalid @enderror"
                            value="{{ old('login') }}"
                            placeholder="Masukkan username atau email"
                            required
                            autofocus>
                    </div>
                    @error('login')
                        <div class="field-error">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Password --}}
                <div class="field">
                    <label for="password" class="field-label">Password</label>
                    <div class="field-wrap">
                        <i class="fas fa-lock field-icon"></i>
                        <input
                            type="password"
                            id="password"
                            name="password"
                            class="field-input @error('password') is-invalid @enderror"
                            placeholder="Masukkan password"
                            required>
                    </div>
                    @error('password')
                        <div class="field-error">
                            <i class="fas fa-exclamation-circle"></i> {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- Remember Me --}}
                <div class="form-options">
                    <label class="check-label">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya</span>
                    </label>
                </div>

                {{-- Submit --}}
                <button type="submit" class="btn-login">
                    <i class="fas fa-arrow-right-to-bracket"></i>
                    Masuk Sekarang
                </button>
            </form>

            <div class="divider"><span>Belum punya akun?</span></div>

            <p class="form-footer">
                <a href="{{ route('register') }}">Daftar sebagai anggota baru &rarr;</a>
            </p>

        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        document.querySelectorAll('.f-alert').forEach(el => {
            el.style.transition = 'opacity 0.4s, transform 0.4s';
            el.style.opacity = '0';
            el.style.transform = 'translateY(-6px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 5000);
</script>
@endsection