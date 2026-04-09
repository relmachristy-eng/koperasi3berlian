@extends('layouts.master')

@section('title', 'Lupa Password - Koperasi Tiga Berlian')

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

    /* ── CENTERED LAYOUT ── */
    .reset-root {
        position: fixed; inset: 0; display: flex; align-items: center; justify-content: center;
        z-index: 10; padding: 20px;
    }

    .form-wrapper {
        width: 100%; max-width: 480px;
        background: var(--bg-card); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border); border-radius: 32px; padding: 48px;
        box-shadow: 0 20px 40px rgba(139, 92, 246, 0.1);
        animation: fade-up 0.6s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes fade-up { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }

    /* ── Logo & Heading ── */
    .icon-lock-wrapper {
        width: 70px; height: 70px; margin: 0 auto 20px;
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.1));
        border-radius: 20px; display: flex; align-items: center; justify-content: center;
        font-size: 30px; color: var(--violet-600); border: 1px solid rgba(139, 92, 246, 0.2);
    }
    
    .greeting-heading { font-family: var(--font-display); font-size: 28px; font-weight: 700; color: var(--text-main); margin-bottom: 12px; text-align: center; }
    .greeting-sub { font-size: 14.5px; color: var(--text-muted); margin-bottom: 32px; text-align: center; line-height: 1.6; }

    /* ── Alerts ── */
    .f-alert {
        display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 12px;
        font-size: 13.5px; margin-bottom: 24px; border-left: 4px solid;
    }
    .f-alert-success { background: rgba(34, 197, 94, 0.1); border-color: #22C55E; color: #166534; }
    .f-alert-danger { background: rgba(239, 68, 68, 0.1); border-color: #EF4444; color: #991B1B; }

    /* ── Fields ── */
    .field { margin-bottom: 24px; position: relative; }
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

    .field-error { font-size: 12px; color: #EF4444; margin-top: 6px; padding-left: 4px; }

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
    .form-footer { text-align: center; font-size: 15px; color: var(--text-muted); margin-top: 28px; }
    .form-footer a { color: var(--violet-600); font-weight: 600; text-decoration: none; padding: 8px 16px; background: rgba(139, 92, 246, 0.1); border-radius: 10px; transition: all 0.2s; display: inline-flex; align-items: center; gap: 8px; }
    .form-footer a:hover { background: rgba(139, 92, 246, 0.2); transform: translateX(-3px); }

    @media (max-width: 480px) { .form-wrapper { padding: 40px 24px; border-radius: 20px; } }
</style>

<!-- DYNAMIC BACKGROUND -->
<div class="mesh-bg">
    <div class="mesh-blob blob-1"></div>
    <div class="mesh-blob blob-2"></div>
    <div class="mesh-blob blob-3"></div>
</div>
<div class="glass-overlay"></div>

<div class="reset-root">
    <div class="form-wrapper">
        <div class="icon-lock-wrapper">
            <i class="fas fa-fingerprint"></i>
        </div>

        <h2 class="greeting-heading">Lupa Sandi Etalase?</h2>
        <p class="greeting-sub">Jangan panik. Masukkan alamat email yang terhubung dengan akun Koperasi Anda dan sistem akan langsung mengatur ulang sandi Anda menjadi sandi default (<b>password222</b>).</p>

        @if(session('success'))
            <div class="f-alert f-alert-success"><i class="fas fa-circle-check"></i><span>Kami telah mereset sandi Anda ke sandi default!</span></div>
        @endif
        @if($errors->any())
            <div class="f-alert f-alert-danger"><i class="fas fa-triangle-exclamation"></i><span>{{ $errors->first() }}</span></div>
        @endif

        <form method="POST" action="{{ route('password.email') }}">
            @csrf
            
            <div class="field">
                <input type="email" id="email" name="email" class="field-input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Masukkan Email Aktif Anda" required autofocus>
                <i class="fas fa-envelope field-icon"></i>
            </div>

            <button type="submit" class="btn-submit">
                Reset ke Sandi Default <i class="fas fa-key ms-1"></i>
            </button>
        </form>

        <div class="form-footer">
            <a href="{{ route('login') }}"><i class="fas fa-arrow-left"></i> Kembali ke Form Lobi</a>
        </div>
    </div>
</div>

<script>
    setTimeout(() => {
        document.querySelectorAll('.f-alert').forEach(el => {
            el.style.transition = 'opacity 0.4s, transform 0.4s';
            el.style.opacity = '0'; el.style.transform = 'translateY(-10px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 7000);
</script>
@endsection
