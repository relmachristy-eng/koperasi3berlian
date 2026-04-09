@extends('layouts.master')

@section('title', 'Login - Koperasi Tiga Berlian')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap');

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --violet-500:   #8B5CF6;
        --violet-600:   #7C3AED;
        --fuchsia-500:  #D946EF;
        --cyan-400:     #22D3EE;
        
        --bg-card:      rgba(255, 255, 255, 0.7);
        --bg-body:      #F8FAFC;
        --border:       rgba(255, 255, 255, 0.6);
        
        --text-main:    #0F172A;
        --text-muted:   #64748B;
        --text-dim:     #94A3B8;
        
        --font-body:    'DM Sans', sans-serif;
        --font-display: 'Outfit', sans-serif;
    }

    html, body {
        height: 100%; width: 100%;
        overflow: hidden;
        background: var(--bg-body);
        font-family: var(--font-body);
        color: var(--text-main);
    }

    /* ── DYNAMIC MESH BACKGROUND ── */
    .mesh-bg {
        position: fixed; inset: 0; z-index: -2;
        background: #F8FAFC; overflow: hidden;
    }
    .mesh-blob {
        position: absolute; filter: blur(70px); opacity: 0.5;
        border-radius: 50%; animation: move-blob infinite alternate ease-in-out;
    }
    .blob-1 { width: 500px; height: 500px; background: rgba(217, 70, 239, 0.4); top: -10%; left: -5%; animation-duration: 20s; }
    .blob-2 { width: 600px; height: 600px; background: rgba(34, 211, 238, 0.35); bottom: -15%; right: -5%; animation-duration: 25s; }
    .blob-3 { width: 400px; height: 400px; background: rgba(139, 92, 246, 0.4); top: 40%; left: 60%; animation-duration: 28s; }

    @keyframes move-blob {
        0%   { transform: translate(0, 0) scale(1); }
        100% { transform: translate(-40px, 40px) scale(1.1); }
    }

    .glass-overlay {
        position: fixed; inset: 0; z-index: -1;
        background-image: radial-gradient(circle, rgba(0,0,0,0.03) 1.5px, transparent 1.5px);
        background-size: 30px 30px; pointer-events: none;
    }

    /* ── FULL SCREEN LAYOUT ── */
    .login-root {
        position: fixed; inset: 0; display: grid; grid-template-columns: 1.2fr 1fr;
        z-index: 10;
    }

    /* ════ LEFT PANEL ════ */
    .panel-left {
        position: relative; padding: 60px; display: flex; flex-direction: column; justify-content: center;
    }

    .l-eyebrow { font-weight: 700; letter-spacing: 0.1em; color: var(--violet-600); text-transform: uppercase; font-size: 13px; margin-bottom: 24px; }
    .l-heading {
        font-family: var(--font-display); font-size: clamp(40px, 4vw, 64px); font-weight: 800; line-height: 1.1; margin-bottom: 20px;
        color: var(--text-main); letter-spacing: -0.03em;
    }
    .l-heading span {
        background: linear-gradient(135deg, var(--violet-600), var(--fuchsia-500));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .l-desc { font-size: 16px; color: var(--text-muted); max-width: 450px; line-height: 1.7; margin-bottom: 40px; }
    
    .l-stats { display: flex; gap: 30px; }
    .l-stat-num { font-family: var(--font-display); font-size: 32px; font-weight: 800; color: var(--violet-600); line-height: 1; }
    .l-stat-num span { color: var(--fuchsia-500); }
    .l-stat-lbl { font-size: 12px; font-weight: 600; text-transform: uppercase; color: var(--text-muted); margin-top: 4px; }

    /* ════ RIGHT FORM PANEL ════ */
    .panel-right {
        display: flex; align-items: center; justify-content: center; padding: 40px;
    }

    .form-wrapper {
        width: 100%; max-width: 440px;
        background: var(--bg-card); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border); border-radius: 32px; padding: 48px;
        box-shadow: 0 20px 40px rgba(139, 92, 246, 0.1);
        animation: fade-up 0.6s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes fade-up { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }

    /* ── Logo ── */
    .logo-block { display: flex; align-items: center; gap: 14px; margin-bottom: 30px; justify-content: center; }
    .logo-icon {
        width: 44px; height: 44px; background: linear-gradient(135deg, var(--violet-500), var(--cyan-400));
        border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px;
        box-shadow: 0 4px 15px rgba(34, 211, 238, 0.4);
    }
    .logo-name { font-family: var(--font-display); font-size: 20px; font-weight: 800; color: var(--text-main); line-height: 1.1; }
    .logo-name span { color: var(--violet-600); }

    /* ── Greeting ── */
    .greeting-heading { font-family: var(--font-display); font-size: 28px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; text-align: center; }
    .greeting-sub { font-size: 14px; color: var(--text-muted); margin-bottom: 32px; text-align: center; }

    /* ── Alerts ── */
    .f-alert {
        display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 12px;
        font-size: 13.5px; margin-bottom: 24px; border-left: 4px solid;
    }
    .f-alert-success { background: rgba(34, 197, 94, 0.1); border-color: #22C55E; color: #166534; }
    .f-alert-danger { background: rgba(239, 68, 68, 0.1); border-color: #EF4444; color: #991B1B; }

    /* ── Fields ── */
    .field { margin-bottom: 20px; position: relative; }
    .field-icon { position: absolute; left: 16px; top: 16px; color: var(--text-dim); font-size: 16px; transition: color 0.3s; }
    
    .field-input {
        width: 100%; padding: 14px 16px 14px 44px;
        background: rgba(255,255,255,0.8); border: 2px solid transparent; border-radius: 14px;
        font-family: var(--font-body); font-size: 14px; color: var(--text-main);
        outline: none; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }
    .field-input::placeholder { color: var(--text-dim); }
    .field-input:focus { border-color: var(--violet-500); background: #fff; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1); }
    .field-input:focus + .field-icon { color: var(--violet-500); }
    .field-input.is-invalid { border-color: #EF4444; background: #FEF2F2; }

    .btn-pw-toggle {
        position: absolute; right: 16px; top: 16px; background: none; border: none;
        color: var(--text-dim); cursor: pointer; transition: color 0.2s;
    }
    .btn-pw-toggle:hover { color: var(--violet-500); }

    .field-error { font-size: 12px; color: #EF4444; margin-top: 6px; padding-left: 4px; }

    /* ── Remember Me ── */
    .form-options { display: flex; align-items: center; justify-content: space-between; margin-bottom: 28px; }
    .check-wrap { display: flex; align-items: center; gap: 8px; cursor: pointer; user-select: none; font-size: 13.5px; color: var(--text-muted); }
    .check-wrap input[type="checkbox"] { width: 16px; height: 16px; cursor: pointer; border-radius: 4px; border: 2px solid var(--text-dim); }

    /* ── Submit ── */
    .btn-submit {
        width: 100%; padding: 16px; border-radius: 14px; border: none;
        background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); background-size: 200% 100%;
        color: #fff; font-family: var(--font-display); font-size: 16px; font-weight: 700; letter-spacing: 0.05em;
        cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(217, 70, 239, 0.3);
    }
    .btn-submit:hover { background-position: 100% 0; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(217, 70, 239, 0.4); }

    /* ── Footer ── */
    .form-footer { text-align: center; font-size: 14px; color: var(--text-muted); margin-top: 24px; }
    .form-footer a { color: var(--violet-600); font-weight: 600; transition: color 0.2s; }
    .form-footer a:hover { color: var(--fuchsia-500); }

    @media (max-width: 960px) { .login-root { grid-template-columns: 1fr; } .panel-left { display: none; } .panel-right { min-height: 100vh; overflow-y: auto; } html, body { overflow: auto; } }
    @media (max-width: 480px) { .form-wrapper { padding: 40px 24px; border-radius: 20px; } }
</style>

<!-- DYNAMIC BACKGROUND -->
<div class="mesh-bg">
    <div class="mesh-blob blob-1"></div>
    <div class="mesh-blob blob-2"></div>
    <div class="mesh-blob blob-3"></div>
</div>
<div class="glass-overlay"></div>

<div class="login-root">
    {{-- ════ LEFT PANEL ════ --}}
    <div class="panel-left">
        <div class="l-eyebrow">Akses Portal Koperasi</div>
        <h1 class="l-heading">Selamat datang di<br><span>Masa Depan</span> Finansial.</h1>
        <p class="l-desc">Masuk ke dalam dashboard mutakhir kami untuk memantau simpanan, mengajukan pinjaman, dan melacak pergerakan aset Anda secara live dan transparan.</p>
        
        <div class="l-stats">
            <div>
                <div class="l-stat-num">50<span>K+</span></div>
                <div class="l-stat-lbl">Nasabah Aktif</div>
            </div>
            <div>
                <div class="l-stat-num">100<span>%</span></div>
                <div class="l-stat-lbl">Aman & Terenkripsi</div>
            </div>
        </div>
    </div>

    {{-- ════ RIGHT FORM PANEL ════ --}}
    <div class="panel-right">
        <div class="form-wrapper">
            <div class="logo-block">
                <div class="logo-icon"><i class="fas fa-gem"></i></div>
                <div class="logo-name">TIGA <span>BERLIAN</span></div>
            </div>

            <h2 class="greeting-heading">Masuk Akun</h2>
            <p class="greeting-sub">Silakan masukkan kredensial Anda di bawah.</p>

            @if(session('success'))
                <div class="f-alert f-alert-success"><i class="fas fa-circle-check"></i><span>{{ session('success') }}</span></div>
            @endif
            @if(session('error'))
                <div class="f-alert f-alert-danger"><i class="fas fa-triangle-exclamation"></i><span>{{ session('error') }}</span></div>
            @endif

            <form method="POST" action="{{ route('login') }}">
                @csrf
                <div class="field">
                    <input type="text" id="login" name="login" class="field-input @error('login') is-invalid @enderror" value="{{ old('login') }}" placeholder="Username atau Email" required autofocus>
                    <i class="fas fa-user field-icon"></i>
                    @error('login')<div class="field-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>

                <div class="field">
                    <input type="password" id="password" name="password" class="field-input @error('password') is-invalid @enderror" placeholder="Password" required>
                    <i class="fas fa-lock field-icon"></i>
                    <button type="button" class="btn-pw-toggle" id="pw-toggle"><i class="fas fa-eye" id="pw-icon"></i></button>
                    @error('password')<div class="field-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
                </div>

                <div class="form-options">
                    <label class="check-wrap">
                        <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }}>
                        <span>Ingat saya secara lokal</span>
                    </label>
                    <a href="{{ route('password.request') }}" style="color: var(--violet-600); font-size: 13.5px; font-weight: 600; text-decoration: none; transition: color 0.2s;">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-submit">Akses Dashboard</button>
            </form>

            <p class="form-footer">Baru di Tiga Berlian? <a href="{{ route('register') }}">Buat Akun Anda</a></p>
        </div>
    </div>
</div>

<script>
    const toggle = document.getElementById('pw-toggle');
    const pwInput = document.getElementById('password');
    const pwIcon = document.getElementById('pw-icon');

    toggle?.addEventListener('click', () => {
        const isText = pwInput.type === 'text';
        pwInput.type = isText ? 'password' : 'text';
        pwIcon.className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
    });

    setTimeout(() => {
        document.querySelectorAll('.f-alert').forEach(el => {
            el.style.transition = 'opacity 0.4s, transform 0.4s';
            el.style.opacity = '0'; el.style.transform = 'translateY(-10px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 5000);
</script>
@endsection