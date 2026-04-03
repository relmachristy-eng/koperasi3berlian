@extends('layouts.master')

@section('title', 'Registrasi - Koperasi Tiga Berlian')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap');

    :root {
        --primary: #C9A84C; /* Gold */
        --primary-light: #E8C97A;
        --bg-color: #030305;
        --glass-bg: rgba(255, 255, 255, 0.03);
        --glass-border: rgba(255, 255, 255, 0.05);
        --text-main: #FFFFFF;
        --text-muted: #A0A0A0;
        --font-main: 'Plus Jakarta Sans', sans-serif;
    }

    * { margin: 0; padding: 0; box-sizing: border-box; }

    body {
        font-family: var(--font-main);
        background-color: var(--bg-color);
        color: var(--text-main);
        min-height: 100vh;
        overflow-x: hidden;
    }

    /* Background Animation */
    .bg-animation {
        position: fixed;
        width: 100vw;
        height: 100vh;
        top: 0; left: 0;
        z-index: -1;
        overflow: hidden;
        background: #000;
    }

    .orb {
        position: absolute;
        border-radius: 50%;
        filter: blur(100px);
        opacity: 0.5;
        animation: float 25s infinite alternate ease-in-out;
    }

    .orb-1 {
        width: 50vw; height: 50vw;
        max-width: 600px; max-height: 600px;
        background: radial-gradient(circle, #C9A84C, transparent 60%);
        top: -10%; left: -10%;
    }

    .orb-2 {
        width: 60vw; height: 60vw;
        max-width: 700px; max-height: 700px;
        background: radial-gradient(circle, #1a237e, transparent 60%);
        bottom: -20%; right: -10%;
        animation-delay: -5s;
        animation-duration: 30s;
    }

    .orb-3 {
        width: 40vw; height: 40vw;
        max-width: 450px; max-height: 450px;
        background: radial-gradient(circle, #4a148c, transparent 60%);
        top: 30%; left: 30%;
        animation-duration: 20s;
    }

    @keyframes float {
        0% { transform: translate(0, 0) scale(1); }
        50% { transform: translate(50px, 30px) scale(1.1); }
        100% { transform: translate(-30px, 50px) scale(0.9); }
    }

    /* Layout */
    .register-container {
        display: flex;
        min-height: 100vh;
        width: 100%;
        position: relative;
        z-index: 1;
    }

    /* Left Side: Branding */
    .branding-side {
        flex: 1;
        display: none;
        flex-direction: column;
        justify-content: center;
        padding: 4rem;
        position: relative;
    }

    @media (min-width: 992px) {
        .branding-side { display: flex; }
    }

    .brand-content {
        max-width: 560px;
        margin: 0 auto;
        z-index: 1;
    }

    .brand-logo {
        display: flex;
        align-items: center;
        gap: 12px;
        margin-bottom: 2rem;
    }

    .brand-logo-icon {
        width: 48px;
        height: 48px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #000;
        font-size: 24px;
        box-shadow: 0 0 20px rgba(201, 168, 76, 0.4);
    }

    .brand-logo-text {
        font-size: 24px;
        font-weight: 700;
        letter-spacing: 1px;
    }

    .brand-logo-text span {
        color: var(--primary);
    }

    .brand-title {
        font-size: 3.5rem;
        line-height: 1.15;
        font-weight: 700;
        margin-bottom: 1.5rem;
        background: linear-gradient(to right, #ffffff, #a0a0a0);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .brand-subtitle {
        font-size: 1.1rem;
        line-height: 1.6;
        color: var(--text-muted);
        margin-bottom: 3rem;
    }

    /* Features List */
    .feature-list {
        display: flex;
        flex-direction: column;
        gap: 1.8rem;
    }

    .feature-item {
        display: flex;
        align-items: flex-start;
        gap: 1.2rem;
    }

    .feature-icon {
        width: 44px;
        height: 44px;
        border-radius: 12px;
        background: rgba(201, 168, 76, 0.1);
        border: 1px solid rgba(201, 168, 76, 0.2);
        display: flex;
        align-items: center;
        justify-content: center;
        color: var(--primary);
        font-size: 20px;
        flex-shrink: 0;
        transition: all 0.3s ease;
    }

    .feature-item:hover .feature-icon {
        background: rgba(201, 168, 76, 0.2);
        transform: translateY(-2px);
    }

    .feature-text h4 {
        font-size: 1.1rem;
        font-weight: 600;
        margin-bottom: 6px;
        color: #f0f0f0;
    }

    .feature-text p {
        font-size: 0.95rem;
        color: var(--text-muted);
        line-height: 1.5;
    }

    /* Right Side: Form */
    .form-side {
        flex: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 2rem 1.5rem;
    }

    @media (min-width: 992px) {
        .form-side {
            max-width: 650px;
            padding: 3rem;
        }
    }

    .glass-card {
        background: var(--glass-bg);
        backdrop-filter: blur(20px);
        -webkit-backdrop-filter: blur(20px);
        border: 1px solid var(--glass-border);
        border-radius: 24px;
        padding: 2.5rem;
        width: 100%;
        max-width: 580px;
        box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        animation: slideUp 0.6s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        opacity: 0;
        transform: translateY(30px);
    }

    @keyframes slideUp {
        to { opacity: 1; transform: translateY(0); }
    }

    .form-header {
        margin-bottom: 2rem;
        text-align: left;
    }

    .form-header h2 {
        font-size: 2rem;
        font-weight: 700;
        margin-bottom: 8px;
        letter-spacing: -0.5px;
    }

    .form-header p {
        color: var(--text-muted);
        font-size: 1rem;
    }

    /* Form Fields Grid */
    .form-grid {
        display: grid;
        grid-template-columns: 1fr;
        gap: 1.25rem;
        margin-bottom: 1.5rem;
    }

    @media (min-width: 640px) {
        .form-grid-2 {
            grid-template-columns: 1fr 1fr;
        }
    }

    .input-group {
        display: flex;
        flex-direction: column;
        gap: 8px;
    }

    .input-group.full-width {
        grid-column: 1 / -1;
    }

    .input-label {
        font-size: 0.85rem;
        font-weight: 600;
        color: #d0d0d0;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .input-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }

    .input-icon {
        position: absolute;
        left: 16px;
        color: var(--text-muted);
        font-size: 1.1rem;
        transition: color 0.3s;
    }

    .form-control {
        width: 100%;
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        padding: 14px 16px 14px 46px;
        color: #fff;
        font-family: inherit;
        font-size: 0.95rem;
        transition: all 0.3s ease;
    }

    .form-control::placeholder {
        color: rgba(255, 255, 255, 0.25);
    }

    .form-control:focus {
        outline: none;
        border-color: var(--primary);
        background: rgba(0, 0, 0, 0.4);
        box-shadow: 0 0 0 4px rgba(201, 168, 76, 0.1);
    }

    .form-control:focus + .input-icon,
    .form-control:focus ~ .input-icon {
        color: var(--primary);
    }

    textarea.form-control {
        resize: vertical;
        min-height: 90px;
        padding-top: 14px;
        line-height: 1.5;
    }

    .input-wrapper.textarea-wrapper .input-icon {
        top: 16px;
    }

    .is-invalid {
        border-color: #ff4d4f !important;
    }

    .invalid-feedback {
        color: #ff4d4f;
        font-size: 0.8rem;
        margin-top: 6px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .pwd-toggle {
        position: absolute;
        right: 16px;
        background: none;
        border: none;
        color: var(--text-muted);
        cursor: pointer;
        padding: 0;
        font-size: 1.1rem;
        transition: color 0.3s;
    }

    .pwd-toggle:hover {
        color: #fff;
    }

    /* Password Strength */
    .strength-meter {
        height: 4px;
        background: rgba(255, 255, 255, 0.1);
        border-radius: 2px;
        margin-top: 8px;
        overflow: hidden;
    }

    .strength-meter-fill {
        height: 100%;
        width: 0;
        border-radius: 2px;
        transition: width 0.3s ease, background-color 0.3s ease;
    }

    /* Submit Button */
    .btn-submit {
        width: 100%;
        padding: 16px;
        background: linear-gradient(135deg, var(--primary), var(--primary-light));
        color: #000;
        border: none;
        border-radius: 12px;
        font-weight: 700;
        font-size: 1rem;
        letter-spacing: 0.5px;
        cursor: pointer;
        transition: all 0.3s ease;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
        margin-top: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 20px rgba(201, 168, 76, 0.2);
    }

    .btn-submit::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 50%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255,255,255,0.4), transparent);
        transform: skewX(-20deg);
        transition: left 0.6s ease;
    }

    .btn-submit:hover {
        transform: translateY(-2px);
        box-shadow: 0 12px 24px rgba(201, 168, 76, 0.3);
        background: linear-gradient(135deg, var(--primary-light), var(--primary));
    }

    .btn-submit:hover::after {
        left: 200%;
    }

    /* Footer */
    .form-footer {
        margin-top: 2rem;
        text-align: center;
        font-size: 0.95rem;
        color: var(--text-muted);
        padding-top: 1.5rem;
        border-top: 1px solid rgba(255, 255, 255, 0.05);
    }

    .form-footer a {
        color: var(--primary);
        text-decoration: none;
        font-weight: 600;
        transition: color 0.3s;
    }

    .form-footer a:hover {
        color: var(--primary-light);
    }

    .terms-text {
        font-size: 0.8rem;
        color: var(--text-muted);
        text-align: center;
        margin-top: 1.5rem;
        line-height: 1.6;
    }

    .terms-text a {
        color: var(--primary);
        text-decoration: none;
        transition: color 0.3s;
    }

    .terms-text a:hover {
        color: var(--primary-light);
    }

    /* Mobile Branding Logo */
    .mobile-branding {
        display: none;
        text-align: center;
        margin-bottom: 2rem;
    }

    @media (max-width: 991px) {
        .mobile-branding {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 12px;
        }
        
        .glass-card {
            padding: 2rem 1.5rem;
        }
    }

    /* Section Divider */
    .divider {
        display: flex;
        align-items: center;
        text-align: center;
        margin: 1.8rem 0 1.2rem;
        color: var(--text-muted);
        font-size: 0.8rem;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: 2px;
    }

    .divider::before, .divider::after {
        content: '';
        flex: 1;
        border-bottom: 1px solid rgba(255, 255, 255, 0.08);
    }

    .divider:not(:empty)::before { margin-right: 15px; }
    .divider:not(:empty)::after { margin-left: 15px; }

    /* Alert */
    .custom-alert {
        background: rgba(255, 77, 79, 0.1);
        border: 1px solid rgba(255, 77, 79, 0.3);
        border-radius: 12px;
        padding: 14px 16px;
        color: #ff4d4f;
        display: flex;
        align-items: flex-start;
        gap: 12px;
        margin-bottom: 1.5rem;
        font-size: 0.9rem;
        animation: shake 0.5s ease-in-out;
    }

    @keyframes shake {
        0%, 100% { transform: translateX(0); }
        25% { transform: translateX(-5px); }
        50% { transform: translateX(5px); }
        75% { transform: translateX(-5px); }
    }
</style>

<div class="bg-animation">
    <div class="orb orb-1"></div>
    <div class="orb orb-2"></div>
    <div class="orb orb-3"></div>
</div>

<div class="register-container">
    <!-- Left Branding Side -->
    <div class="branding-side">
        <div class="brand-content">
            <div class="brand-logo">
                <div class="brand-logo-icon">
                    <i class="fas fa-gem"></i>
                </div>
                <div class="brand-logo-text">TIGA <span>BERLIAN</span></div>
            </div>
            
            <h1 class="brand-title">Mulai Perjalanan<br>Finansial Anda</h1>
            <p class="brand-subtitle">Bergabunglah dengan Koperasi Tiga Berlian dan nikmati kemudahan akses layanan simpan pinjam digital yang aman dan modern.</p>
            
            <div class="feature-list">
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-shield-alt"></i></div>
                    <div class="feature-text">
                        <h4>Aman & Terpercaya</h4>
                        <p>Data pribadi Anda dilindungi sepenuhnya dengan standar keamanan enkripsi terkini.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                    <div class="feature-text">
                        <h4>Proses Instan</h4>
                        <p>Pendaftaran akun dan verifikasi diselesaikan dengan cepat kurang dari 24 jam.</p>
                    </div>
                </div>
                <div class="feature-item">
                    <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
                    <div class="feature-text">
                        <h4>Transparan</h4>
                        <p>Sistem layanan yang terbuka dan terukur tanpa adanya biaya yang disembunyikan.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Right Form Side -->
    <div class="form-side">
        <div class="glass-card">
            
            <!-- Mobile Branding Logo -->
            <div class="mobile-branding">
                <div class="brand-logo-icon" style="width: 56px; height: 56px; font-size: 28px;">
                    <i class="fas fa-gem"></i>
                </div>
                <div class="brand-logo-text" style="font-size: 22px;">TIGA <span>BERLIAN</span></div>
            </div>

            <div class="form-header">
                <h2>Buat Akun Baru</h2>
                <p>Silakan isi informasi di bawah untuk mendaftar menjadi anggota.</p>
            </div>

            @if($errors->any())
                <div class="custom-alert">
                    <i class="fas fa-exclamation-triangle" style="margin-top: 3px;"></i>
                    <div>
                        <strong>Pendaftaran gagal!</strong> Terdapat kesalahan pada form. Silakan periksa kembali isian Anda.
                    </div>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}">
                @csrf
                
                <div class="divider">Identitas Diri</div>

                <div class="form-grid form-grid-2">
                    <!-- Nama Lengkap -->
                    <div class="input-group">
                        <label class="input-label" for="name">Nama Lengkap</label>
                        <div class="input-wrapper">
                            <i class="fas fa-user input-icon"></i>
                            <input type="text" id="name" name="name" class="form-control @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Sesuai KTP" required autofocus>
                        </div>
                        @error('name')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Username -->
                    <div class="input-group">
                        <label class="input-label" for="username">Username</label>
                        <div class="input-wrapper">
                            <i class="fas fa-at input-icon"></i>
                            <input type="text" id="username" name="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Pilih username" required>
                        </div>
                        @error('username')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                    
                    <!-- Email -->
                    <div class="input-group full-width">
                        <label class="input-label" for="email">Alamat Email</label>
                        <div class="input-wrapper">
                            <i class="fas fa-envelope input-icon"></i>
                            <input type="email" id="email" name="email" class="form-control @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="contoh@email.com" required>
                        </div>
                        @error('email')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- NIK -->
                    <div class="input-group full-width">
                        <label class="input-label" for="nik">Nomor Induk Kependudukan (NIK)</label>
                        <div class="input-wrapper">
                            <i class="fas fa-id-card input-icon"></i>
                            <input type="text" id="nik" name="nik" class="form-control @error('nik') is-invalid @enderror" value="{{ old('nik') }}" placeholder="16 Digit NIK KTP Anda" maxlength="16" inputmode="numeric" required>
                        </div>
                        @error('nik')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="divider">Keamanan</div>

                <div class="form-grid form-grid-2">
                    <!-- Password -->
                    <div class="input-group">
                        <label class="input-label" for="password">Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-lock input-icon"></i>
                            <input type="password" id="password" name="password" class="form-control @error('password') is-invalid @enderror" placeholder="Min. 8 karakter" required>
                            <button type="button" class="pwd-toggle" data-target="password">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                        <div class="strength-meter"><div class="strength-meter-fill" id="pwdStrength"></div></div>
                        @error('password')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Konfirmasi Password -->
                    <div class="input-group">
                        <label class="input-label" for="password_confirmation">Konfirmasi Password</label>
                        <div class="input-wrapper">
                            <i class="fas fa-shield-alt input-icon"></i>
                            <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                            <button type="button" class="pwd-toggle" data-target="password_confirmation">
                                <i class="fas fa-eye"></i>
                            </button>
                        </div>
                    </div>
                </div>

                <div class="divider">Kontak Informasi</div>

                <div class="form-grid">
                    <!-- Alamat -->
                    <div class="input-group full-width">
                        <label class="input-label" for="alamat">Alamat Lengkap</label>
                        <div class="input-wrapper textarea-wrapper">
                            <i class="fas fa-map-marker-alt input-icon"></i>
                            <textarea id="alamat" name="alamat" class="form-control @error('alamat') is-invalid @enderror" placeholder="Sesuai dengan alamat tempat tinggal" required>{{ old('alamat') }}</textarea>
                        </div>
                        @error('alamat')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>

                    <!-- No HP -->
                    <div class="input-group full-width">
                        <label class="input-label" for="no_hp">No. Handphone / WhatsApp</label>
                        <div class="input-wrapper">
                            <i class="fas fa-phone-alt input-icon"></i>
                            <input type="text" id="no_hp" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="Contoh: 08123456789" inputmode="numeric" required>
                        </div>
                        @error('no_hp')
                            <div class="invalid-feedback"><i class="fas fa-times-circle"></i> {{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <p class="terms-text">
                    Dengan mendaftar, Anda menyetujui <a href="#">Syarat Layanan</a> dan <a href="#">Kebijakan Privasi</a> Koperasi Tiga Berlian.
                </p>

                <button type="submit" class="btn-submit">
                    Daftar Sekarang <i class="fas fa-arrow-right"></i>
                </button>
                
                <div class="form-footer">
                    Sudah memiliki akun? <a href="{{ route('login') }}">Masuk di sini</a>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    // Password toggler
    document.querySelectorAll('.pwd-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        });
    });

    // Password strength evaluator
    const pwdInput = document.getElementById('password');
    const strengthBar = document.getElementById('pwdStrength');

    if (pwdInput && strengthBar) {
        pwdInput.addEventListener('input', () => {
            const val = pwdInput.value;
            let score = 0;
            if (val.length >= 8) score++;
            if (/[A-Z]/.test(val)) score++;
            if (/[0-9]/.test(val)) score++;
            if (/[^A-Za-z0-9]/.test(val)) score++;

            const widths = ['0%', '25%', '50%', '75%', '100%'];
            const colors = ['transparent', '#ff4d4f', '#faad14', '#52c41a', '#52c41a'];
            
            strengthBar.style.width = widths[score];
            strengthBar.style.backgroundColor = colors[score];
        });
    }

    // Number only inputs
    const numericInputs = ['nik', 'no_hp'];
    numericInputs.forEach(id => {
        const el = document.getElementById(id);
        if (el) {
            el.addEventListener('input', function() {
                this.value = this.value.replace(/[^0-9]/g, '');
            });
        }
    });

    // Auto dismiss old alerts
    const alerts = document.querySelectorAll('.custom-alert');
    if (alerts.length > 0) {
        setTimeout(() => {
            alerts.forEach(alert => {
                alert.style.transition = 'all 0.4s ease-out';
                alert.style.opacity = '0';
                alert.style.transform = 'translateY(-10px)';
                setTimeout(() => {
                    if(alert.parentNode) alert.parentNode.removeChild(alert);
                }, 400);
            });
        }, 5000);
    }
</script>
@endsection