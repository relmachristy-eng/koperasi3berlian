@extends('layouts.master')

@section('title', 'Atur Ulang Sandi - Koperasi Tiga Berlian')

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
        overflow: auto;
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
        position: relative; min-height: 100vh; display: flex; align-items: center; justify-content: center;
        z-index: 10; padding: 40px 20px;
    }

    .form-wrapper {
        width: 100%; max-width: 500px;
        background: var(--bg-card); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border); border-radius: 32px; padding: 48px;
        box-shadow: 0 20px 40px rgba(139, 92, 246, 0.1);
        animation: fade-up 0.6s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes fade-up { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }

    /* ── Logo & Heading ── */
    .icon-lock-wrapper {
        width: 70px; height: 70px; margin: 0 auto 20px;
        background: linear-gradient(135deg, rgba(34, 211, 238, 0.1), rgba(139, 92, 246, 0.1));
        border-radius: 20px; display: flex; align-items: center; justify-content: center;
        font-size: 30px; color: var(--cyan-400); border: 1px solid rgba(34, 211, 238, 0.2);
    }
    
    .greeting-heading { font-family: var(--font-display); font-size: 28px; font-weight: 700; color: var(--text-main); margin-bottom: 12px; text-align: center; }
    .greeting-sub { font-size: 14.5px; color: var(--text-muted); margin-bottom: 32px; text-align: center; line-height: 1.6; }

    /* ── Alerts ── */
    .f-alert {
        display: flex; align-items: center; gap: 10px; padding: 12px 16px; border-radius: 12px;
        font-size: 13.5px; margin-bottom: 24px; border-left: 4px solid;
    }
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
    .field-input[readonly] { background: rgba(241, 245, 249, 0.8); cursor: not-allowed; color: var(--text-muted); }
    .field-input::placeholder { color: var(--text-dim); }
    .field-input:focus:not([readonly]) { border-color: var(--violet-500); background: #fff; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1); }
    .field-input:focus:not([readonly]) + .field-icon { color: var(--violet-500); }
    .field-input.is-invalid { border-color: #EF4444; background: #FEF2F2; }

    .btn-pw-toggle {
        position: absolute; right: 16px; top: 16px; background: none; border: none;
        color: var(--text-dim); cursor: pointer; transition: color 0.2s;
    }
    .btn-pw-toggle:hover { color: var(--violet-500); }

    .field-error { font-size: 12px; color: #EF4444; margin-top: 6px; padding-left: 4px; }

    /* ── Submit ── */
    .btn-submit {
        width: 100%; padding: 16px; border-radius: 14px; border: none;
        background: linear-gradient(135deg, var(--cyan-400), var(--violet-500)); background-size: 200% 100%;
        color: #fff; font-family: var(--font-display); font-size: 16px; font-weight: 700; letter-spacing: 0.05em;
        cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px;
        transition: all 0.3s ease; box-shadow: 0 6px 20px rgba(34, 211, 238, 0.3);
    }
    .btn-submit:hover { background-position: 100% 0; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(34, 211, 238, 0.5); }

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
            <i class="fas fa-unlock-alt"></i>
        </div>

        <h2 class="greeting-heading">Tentukan Sandi Baru</h2>
        <p class="greeting-sub">Keamanan adalah prioritas. Jangan gunakan kata sandi yang terlalu basi. Pastikan minimal 8 karakter dengan kombinasi angka & huruf.</p>

        @if($errors->any())
            <div class="f-alert f-alert-danger"><i class="fas fa-triangle-exclamation"></i><span>{{ $errors->first() }}</span></div>
        @endif

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            
            <input type="hidden" name="token" value="{{ $token }}">

            <div class="field">
                <input type="email" id="email" name="email" class="field-input" value="{{ $email ?? old('email') }}" required readonly>
                <i class="fas fa-envelope field-icon"></i>
            </div>

            <div class="field">
                <input type="password" id="password" name="password" class="field-input @error('password') is-invalid @enderror" placeholder="Kata Sandi Anyar" required autofocus>
                <i class="fas fa-key field-icon"></i>
                <button type="button" class="btn-pw-toggle" id="pw-toggle-1"><i class="fas fa-eye" id="pw-icon-1"></i></button>
                @error('password')<div class="field-error"><i class="fas fa-circle-exclamation"></i> {{ $message }}</div>@enderror
            </div>

            <div class="field" style="margin-bottom: 32px;">
                <input type="password" id="password_confirmation" name="password_confirmation" class="field-input" placeholder="Ulangi Sandi Yang Sama" required>
                <i class="fas fa-check-double field-icon"></i>
                <button type="button" class="btn-pw-toggle" id="pw-toggle-2"><i class="fas fa-eye" id="pw-icon-2"></i></button>
            </div>

            <button type="submit" class="btn-submit">
                Simpan & Kunci Sandi <i class="fas fa-shield-alt ms-1"></i>
            </button>
        </form>

        <div class="form-footer">
            <a href="{{ route('login') }}"><i class="fas fa-ban"></i> Batal, Kembali Kunci</a>
        </div>
    </div>
</div>

<script>
    // Toggle Password Visibility 1
    const tgl1 = document.getElementById('pw-toggle-1');
    const pw1 = document.getElementById('password');
    const ico1 = document.getElementById('pw-icon-1');
    tgl1?.addEventListener('click', () => {
        const isText = pw1.type === 'text';
        pw1.type = isText ? 'password' : 'text';
        ico1.className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
    });

    // Toggle Password Visibility 2
    const tgl2 = document.getElementById('pw-toggle-2');
    const pw2 = document.getElementById('password_confirmation');
    const ico2 = document.getElementById('pw-icon-2');
    tgl2?.addEventListener('click', () => {
        const isText = pw2.type === 'text';
        pw2.type = isText ? 'password' : 'text';
        ico2.className = isText ? 'fas fa-eye' : 'fas fa-eye-slash';
    });

    setTimeout(() => {
        document.querySelectorAll('.f-alert').forEach(el => {
            el.style.transition = 'opacity 0.4s, transform 0.4s';
            el.style.opacity = '0'; el.style.transform = 'translateY(-10px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 7000);
</script>
@endsection
