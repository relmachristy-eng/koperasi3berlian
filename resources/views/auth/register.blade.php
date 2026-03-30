@extends('layouts.master')

@section('title', 'Registrasi - Koperasi Tiga Berlian')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@300;400;500;600&family=Playfair+Display:wght@700;800&display=swap');

    *, *::before, *::after { margin:0; padding:0; box-sizing:border-box; }

    :root {
        --gold:       #C9A84C;
        --gold-light: #E8C97A;
        --gold-dim:   rgba(201,168,76,0.15);
        --gold-b:     rgba(201,168,76,0.22);
        --deep:       #0D0D1A;
        --surface:    #13131F;
        --panel:      #1A1A2E;
        --card:       #1E1E32;
        --text:       #F0EBE0;
        --muted:      rgba(240,235,224,0.52);
        --faint:      rgba(255,255,255,0.06);
        --font-body:  'DM Sans', sans-serif;
        --font-disp:  'Playfair Display', serif;
    }

    html { scroll-behavior: smooth; }

    body {
        font-family: var(--font-body);
        background: var(--deep);
        color: var(--text);
        min-height: 100vh;
    }

    /* ── PAGE LAYOUT ── */
    .register-page {
        min-height: 100vh;
        display: flex;
        font-family: var(--font-body);
    }

    /* ── LEFT PANEL ── */
    .side-panel {
        flex: 1;
        position: relative;
        display: flex;
        flex-direction: column;
        justify-content: center;
        padding: 60px 48px;
        overflow: hidden;
        background: var(--panel);
    }

    .side-panel::before {
        content:'';
        position:absolute; inset:0;
        background:
            radial-gradient(ellipse 70% 60% at 20% 30%, rgba(201,168,76,0.1) 0%, transparent 65%),
            radial-gradient(ellipse 50% 70% at 85% 75%, rgba(100,80,200,0.08) 0%, transparent 65%);
        z-index:0;
    }

    .side-panel::after {
        content:'';
        position:absolute; inset:0;
        background-image:
            linear-gradient(45deg, var(--gold-b) 1px, transparent 1px),
            linear-gradient(-45deg, var(--gold-b) 1px, transparent 1px);
        background-size: 48px 48px;
        opacity:0.35; z-index:0;
    }

    .side-content { position:relative; z-index:1; }

    .side-badge {
        display:inline-flex; align-items:center; gap:8px;
        background: var(--gold-dim);
        border:1px solid var(--gold-b);
        border-radius:100px;
        padding:7px 16px;
        font-size:11px; font-weight:600; color:var(--gold-light);
        letter-spacing:0.09em; text-transform:uppercase;
        margin-bottom:24px;
    }

    .side-badge span {
        width:6px; height:6px; background:var(--gold);
        border-radius:50%;
        animation:blink 2s ease-in-out infinite;
    }

    @keyframes blink { 0%,100%{opacity:1} 50%{opacity:0.2} }

    .side-heading {
        font-family: var(--font-disp);
        font-size: clamp(30px,3.2vw,48px);
        color:var(--text); line-height:1.15;
        margin-bottom:20px;
    }

    .side-heading em { font-style:normal; color:var(--gold-light); }

    .side-desc {
        color:var(--muted); font-size:15px; line-height:1.75;
        max-width:360px; margin-bottom:40px;
    }

    /* Step list */
    .steps { display:flex; flex-direction:column; gap:16px; }

    .step {
        display:flex; align-items:flex-start; gap:16px;
    }

    .step-num {
        width:32px; height:32px; flex-shrink:0;
        background: var(--gold-dim);
        border:1px solid var(--gold-b);
        border-radius:50%;
        display:flex; align-items:center; justify-content:center;
        font-family:var(--font-disp); font-size:14px; color:var(--gold-light);
    }

    .step-text h4 { font-size:14px; font-weight:600; color:var(--text); margin-bottom:3px; }
    .step-text p  { font-size:13px; color:var(--muted); line-height:1.5; }

    /* Rotating diamond */
    .diamond-bg {
        position:absolute; top:50%; right:-100px;
        transform:translateY(-50%) rotate(45deg);
        width:320px; height:320px;
        border:2px solid var(--gold-b);
        opacity:0.4; z-index:0;
        animation:spin-slow 28s linear infinite;
    }

    .diamond-bg::before {
        content:''; position:absolute; inset:28px;
        border:1px solid rgba(201,168,76,0.12);
    }

    @keyframes spin-slow {
        from { transform:translateY(-50%) rotate(45deg); }
        to   { transform:translateY(-50%) rotate(405deg); }
    }

    /* ── RIGHT FORM PANEL ── */
    .form-panel {
        width: 520px;
        flex-shrink:0;
        background: var(--surface);
        border-left:1px solid var(--gold-b);
        display:flex;
        align-items:flex-start;
        justify-content:center;
        padding: 48px 48px;
        overflow-y: auto;
        position:relative;
    }

    .form-panel::before {
        content:'';
        position:absolute; top:0; left:0; right:0; height:2px;
        background:linear-gradient(90deg, transparent, var(--gold), transparent);
    }

    .form-inner {
        width:100%; max-width:400px;
        padding: 20px 0 40px;
        animation: rise 0.55s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes rise {
        from { opacity:0; transform:translateY(20px); }
        to   { opacity:1; transform:translateY(0); }
    }

    /* Logo */
    .logo-area {
        display:flex; align-items:center; gap:14px;
        margin-bottom:36px;
    }

    .logo-icon {
        width:46px; height:46px;
        background:linear-gradient(135deg, var(--gold), var(--gold-light));
        border-radius:13px;
        display:flex; align-items:center; justify-content:center;
        font-size:20px; color:var(--deep);
        box-shadow:0 4px 18px rgba(201,168,76,0.3);
        flex-shrink:0;
    }

    .logo-name {
        font-family:var(--font-disp); font-size:17px; color:var(--text); line-height:1.1;
    }

    .logo-name span { color:var(--gold-light); }
    .logo-sub { font-size:11px; color:var(--muted); letter-spacing:0.1em; text-transform:uppercase; margin-top:3px; }

    /* Headings */
    .form-heading { font-family:var(--font-disp); font-size:26px; color:var(--text); margin-bottom:5px; }
    .form-sub     { font-size:14px; color:var(--muted); margin-bottom:32px; }

    /* Alert */
    .alert {
        display:flex; align-items:flex-start; gap:10px;
        padding:13px 16px; border-radius:12px;
        font-size:13.5px; margin-bottom:24px;
    }

    .alert-danger {
        background:rgba(255,69,58,0.1);
        border:1px solid rgba(255,69,58,0.2);
        color:#FF6B6B;
    }

    .alert i { font-size:15px; margin-top:1px; }

    /* Section divider inside form */
    .form-section {
        font-size:11px; font-weight:700;
        color:var(--muted); letter-spacing:0.12em;
        text-transform:uppercase;
        display:flex; align-items:center; gap:12px;
        margin: 24px 0 18px;
    }

    .form-section::after {
        content:''; flex:1; height:1px;
        background:rgba(255,255,255,0.07);
    }

    /* Grid rows */
    .field-row {
        display:grid;
        grid-template-columns:1fr 1fr;
        gap:16px;
    }

    /* Field */
    .field { margin-bottom:18px; }

    .field-label {
        display:block; font-size:11.5px; font-weight:600;
        color:var(--muted); text-transform:uppercase;
        letter-spacing:0.08em; margin-bottom:8px;
    }

    .field-wrap { position:relative; display:flex; align-items:center; }

    .field-icon {
        position:absolute; left:14px;
        color:var(--gold); font-size:14px;
        pointer-events:none; z-index:1;
    }

    .field-input {
        width:100%;
        padding:13px 14px 13px 40px;
        background:var(--panel);
        border:1px solid rgba(255,255,255,0.07);
        border-radius:11px;
        color:var(--text);
        font-family:var(--font-body); font-size:14px;
        outline:none;
        transition:border-color 0.2s, box-shadow 0.2s;
    }

    .field-input::placeholder { color:rgba(240,235,224,0.22); }

    .field-input:focus {
        border-color:var(--gold);
        box-shadow:0 0 0 3px rgba(201,168,76,0.12);
    }

    .field-input.is-invalid { border-color:rgba(255,69,58,0.5); }

    textarea.field-input {
        padding-top:13px; padding-bottom:13px;
        resize:vertical; min-height:80px;
        line-height:1.6;
    }

    .field-error {
        font-size:11.5px; color:#FF6B6B;
        margin-top:6px;
        display:flex; align-items:center; gap:5px;
    }

    /* Password toggle */
    .pwd-toggle {
        position:absolute; right:14px;
        background:none; border:none; cursor:pointer;
        color:var(--muted); font-size:14px;
        transition:color 0.2s; padding:0;
    }

    .pwd-toggle:hover { color:var(--gold-light); }

    /* Password strength bar */
    .pwd-strength {
        height:3px; border-radius:99px;
        background:rgba(255,255,255,0.07);
        margin-top:8px; overflow:hidden;
    }

    .pwd-strength-fill {
        height:100%; border-radius:99px;
        width:0; transition:width 0.3s, background 0.3s;
    }

    /* Submit button */
    .btn-register {
        width:100%; padding:14px;
        background:linear-gradient(135deg, var(--gold), var(--gold-light));
        color:var(--deep); border:none;
        border-radius:12px;
        font-family:var(--font-body); font-size:14px; font-weight:700;
        letter-spacing:0.06em; text-transform:uppercase;
        cursor:pointer;
        display:flex; align-items:center; justify-content:center; gap:9px;
        transition:transform 0.2s, box-shadow 0.2s, opacity 0.2s;
        box-shadow:0 6px 20px rgba(201,168,76,0.25);
        position:relative; overflow:hidden;
        margin-top:8px;
    }

    .btn-register::before {
        content:''; position:absolute;
        top:0; left:-100%; width:60%; height:100%;
        background:rgba(255,255,255,0.18);
        transform:skewX(-20deg);
        transition:left 0.5s ease;
    }

    .btn-register:hover::before { left:150%; }

    .btn-register:hover {
        transform:translateY(-2px);
        box-shadow:0 10px 28px rgba(201,168,76,0.38);
    }

    .btn-register:active { transform:translateY(0); opacity:0.9; }

    /* Terms note */
    .terms-note {
        font-size:12px; color:var(--muted);
        text-align:center; margin-top:14px; line-height:1.6;
    }

    .terms-note a { color:var(--gold-light); text-decoration:none; }
    .terms-note a:hover { text-decoration:underline; }

    /* Divider */
    .divider {
        display:flex; align-items:center; gap:14px;
        margin:24px 0;
    }

    .divider::before,.divider::after {
        content:''; flex:1; height:1px;
        background:rgba(255,255,255,0.07);
    }

    .divider span { font-size:12px; color:var(--muted); white-space:nowrap; }

    /* Footer */
    .form-footer {
        text-align:center; font-size:13.5px; color:var(--muted);
    }

    .form-footer a {
        color:var(--gold-light); text-decoration:none; font-weight:600;
        transition:opacity 0.2s;
    }

    .form-footer a:hover { opacity:0.75; }

    /* ── RESPONSIVE ── */
    @media (max-width: 960px) {
        .side-panel { display:none; }
        .form-panel { width:100%; border-left:none; padding:40px 32px; min-height:100vh; }
    }

    @media (max-width: 560px) {
        .form-panel { padding:28px 20px; }
        .field-row   { grid-template-columns:1fr; gap:0; }
        .form-heading { font-size:22px; }
    }

    @media (max-width: 380px) {
        .form-panel { padding:20px 16px; }
    }
</style>

<div class="register-page">

    <!-- ── LEFT DECORATIVE PANEL ── -->
    <div class="side-panel">
        <div class="diamond-bg"></div>
        <div class="side-content">
            <div class="side-badge"><span></span> Daftar Anggota Baru</div>
            <h2 class="side-heading">Mulai Perjalanan<br><em>Finansial</em> Anda</h2>
            <p class="side-desc">
                Bergabunglah dalam hitungan menit. Lengkapi data diri dan nikmati layanan 
                simpan pinjam digital Koperasi Tiga Berlian.
            </p>
            <div class="steps">
                <div class="step">
                    <div class="step-num">1</div>
                    <div class="step-text">
                        <h4>Isi Data Diri</h4>
                        <p>Lengkapi formulir pendaftaran dengan data yang valid.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">2</div>
                    <div class="step-text">
                        <h4>Verifikasi Akun</h4>
                        <p>Tim kami akan memverifikasi data Anda dalam 1×24 jam.</p>
                    </div>
                </div>
                <div class="step">
                    <div class="step-num">3</div>
                    <div class="step-text">
                        <h4>Mulai Bertransaksi</h4>
                        <p>Akses dashboard dan nikmati semua layanan koperasi.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- ── RIGHT FORM PANEL ── -->
    <div class="form-panel">
        <div class="form-inner">

            <!-- Logo -->
            <div class="logo-area">
                <div class="logo-icon"><i class="fas fa-gem"></i></div>
                <div>
                    <div class="logo-name">TIGA <span>BERLIAN</span></div>
                    <div class="logo-sub">Portal Anggota</div>
                </div>
            </div>

            <h2 class="form-heading">Buat Akun Baru</h2>
            <p class="form-sub">Lengkapi semua data di bawah ini untuk mendaftar.</p>

            <!-- Alert -->
            @if($errors->any())
                <div class="alert alert-danger">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Terdapat kesalahan pada form. Silakan periksa kembali.</span>
                </div>
            @endif

            <!-- Form -->
            <form method="POST" action="{{ route('register') }}">
                @csrf

                <!-- SECTION: Identitas -->
                <div class="form-section">Identitas Diri</div>

                <div class="field-row">
                    <!-- Nama Lengkap -->
                    <div class="field">
                        <label for="name" class="field-label">Nama Lengkap</label>
                        <div class="field-wrap">
                            <i class="fas fa-user field-icon"></i>
                            <input type="text" id="name" name="name"
                                class="field-input @error('name') is-invalid @enderror"
                                value="{{ old('name') }}"
                                placeholder="Nama lengkap"
                                required autofocus>
                        </div>
                        @error('name')
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="field">
                        <label for="username" class="field-label">Username</label>
                        <div class="field-wrap">
                            <i class="fas fa-at field-icon"></i>
                            <input type="text" id="username" name="username"
                                class="field-input @error('username') is-invalid @enderror"
                                value="{{ old('username') }}"
                                placeholder="Username unik"
                                required>
                        </div>
                        @error('username')
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="field-row">
                    <!-- Email -->
                    <div class="field">
                        <label for="email" class="field-label">Email</label>
                        <div class="field-wrap">
                            <i class="fas fa-envelope field-icon"></i>
                            <input type="email" id="email" name="email"
                                class="field-input @error('email') is-invalid @enderror"
                                value="{{ old('email') }}"
                                placeholder="contoh@email.com"
                                required>
                        </div>
                        @error('email')
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- NIK -->
                    <div class="field">
                        <label for="nik" class="field-label">NIK</label>
                        <div class="field-wrap">
                            <i class="fas fa-id-card field-icon"></i>
                            <input type="text" id="nik" name="nik"
                                class="field-input @error('nik') is-invalid @enderror"
                                value="{{ old('nik') }}"
                                placeholder="16 digit NIK"
                                maxlength="16" inputmode="numeric"
                                required>
                        </div>
                        @error('nik')
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <!-- SECTION: Keamanan -->
                <div class="form-section">Keamanan Akun</div>

                <div class="field-row">
                    <!-- Password -->
                    <div class="field">
                        <label for="password" class="field-label">Password</label>
                        <div class="field-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" id="password" name="password"
                                class="field-input @error('password') is-invalid @enderror"
                                placeholder="Min. 8 karakter"
                                required>
                            <button type="button" class="pwd-toggle" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="pwd-strength"><div class="pwd-strength-fill" id="pwdStrength"></div></div>
                        @error('password')
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="field">
                        <label for="password_confirmation" class="field-label">Konfirmasi</label>
                        <div class="field-wrap">
                            <i class="fas fa-lock field-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation"
                                class="field-input"
                                placeholder="Ulangi password"
                                required>
                            <button type="button" class="pwd-toggle" data-target="password_confirmation">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- SECTION: Kontak -->
                <div class="form-section">Informasi Kontak</div>

                <!-- Alamat -->
                <div class="field">
                    <label for="alamat" class="field-label">Alamat Lengkap</label>
                    <div class="field-wrap">
                        <i class="fas fa-map-marker-alt field-icon" style="top:16px; align-self:flex-start; position:absolute;"></i>
                        <textarea id="alamat" name="alamat"
                            class="field-input @error('alamat') is-invalid @enderror"
                            placeholder="Masukkan alamat lengkap"
                            required>{{ old('alamat') }}</textarea>
                    </div>
                    @error('alamat')
                        <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <!-- No HP -->
                <div class="field">
                    <label for="no_hp" class="field-label">No. HP / WhatsApp</label>
                    <div class="field-wrap">
                        <i class="fas fa-phone field-icon"></i>
                        <input type="text" id="no_hp" name="no_hp"
                            class="field-input @error('no_hp') is-invalid @enderror"
                            value="{{ old('no_hp') }}"
                            placeholder="08123456789"
                            inputmode="numeric"
                            required>
                    </div>
                    @error('no_hp')
                        <div class="field-error"><i class="fas fa-exclamation-circle"></i> {{ $message }}</div>
                    @enderror
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-register">
                    <i class="fas fa-user-plus"></i>
                    Daftar Sekarang
                </button>

                <p class="terms-note">
                    Dengan mendaftar, Anda menyetujui
                    <a href="#">Syarat & Ketentuan</a> serta
                    <a href="#">Kebijakan Privasi</a> kami.
                </p>
            </form>

            <div class="divider"><span>Sudah punya akun?</span></div>
            <p class="form-footer">
                <a href="{{ route('login') }}">Masuk ke akun Anda &rarr;</a>
            </p>

        </div>
    </div>
</div>

<script>
    // Password visibility toggle
    document.querySelectorAll('.pwd-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const icon  = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('fa-eye','fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('fa-eye-slash','fa-eye');
            }
        });
    });

    // Password strength indicator
    const pwdInput    = document.getElementById('password');
    const strengthBar = document.getElementById('pwdStrength');

    pwdInput.addEventListener('input', () => {
        const v = pwdInput.value;
        let score = 0;
        if (v.length >= 8)            score++;
        if (/[A-Z]/.test(v))          score++;
        if (/[0-9]/.test(v))          score++;
        if (/[^A-Za-z0-9]/.test(v))   score++;

        const widths = ['0%','25%','50%','75%','100%'];
        const colors = ['transparent','#FF6B6B','#FFAA00','#E8C97A','#6EDB8A'];
        strengthBar.style.width      = widths[score];
        strengthBar.style.background = colors[score];
    });

    // Numeric-only inputs
    ['nik','no_hp'].forEach(id => {
        document.getElementById(id).addEventListener('input', function() {
            this.value = this.value.replace(/[^0-9]/g, '');
        });
    });

    // Auto-dismiss alerts
    setTimeout(() => {
        document.querySelectorAll('.alert').forEach(el => {
            el.style.transition = 'opacity 0.4s, transform 0.4s';
            el.style.opacity    = '0';
            el.style.transform  = 'translateY(-6px)';
            setTimeout(() => el.remove(), 400);
        });
    }, 5000);
</script>
@endsection