@extends('layouts.master')

@section('title', 'Registrasi - Koperasi Tiga Berlian')

@section('content')
<style>
    @import url('https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;500;600&family=Outfit:wght@500;600;700;800&display=swap');

    *, *::before, *::after { margin: 0; padding: 0; box-sizing: border-box; }

    :root {
        --violet-500:   #8B5CF6;
        --violet-600:   #7C3AED;
        --fuchsia-500:  #D946EF;
        --cyan-400:     #22D3EE;
        
        --bg-card:      rgba(255, 255, 255, 0.75);
        --bg-body:      #F8FAFC;
        --border:       rgba(255, 255, 255, 0.6);
        
        --text-main:    #0F172A;
        --text-muted:   #64748B;
        --text-dim:     #94A3B8;
        
        --font-body:    'DM Sans', sans-serif;
        --font-display: 'Outfit', sans-serif;
    }

    html, body {
        width: 100%; min-height: 100vh;
        background: var(--bg-body); font-family: var(--font-body); color: var(--text-main);
        overflow-x: hidden;
    }

    /* ── DYNAMIC MESH BACKGROUND ── */
    .mesh-bg {
        position: fixed; inset: 0; z-index: -2;
        background: #F8FAFC; overflow: hidden;
    }
    .mesh-blob {
        position: absolute; filter: blur(80px); opacity: 0.5;
        border-radius: 50%; animation: move-blob infinite alternate ease-in-out;
    }
    .blob-1 { width: 550px; height: 550px; background: rgba(217, 70, 239, 0.35); top: -10%; right: -5%; animation-duration: 22s; }
    .blob-2 { width: 650px; height: 650px; background: rgba(139, 92, 246, 0.3); bottom: -10%; left: -10%; animation-duration: 28s; }
    .blob-3 { width: 450px; height: 450px; background: rgba(34, 211, 238, 0.35); top: 30%; left: 40%; animation-duration: 25s; }

    @keyframes move-blob {
        0%   { transform: translate(0, 0) scale(1); }
        100% { transform: translate(30px, -40px) scale(1.05); }
    }

    .glass-overlay {
        position: fixed; inset: 0; z-index: -1;
        background-image: radial-gradient(circle, rgba(0,0,0,0.03) 1.5px, transparent 1.5px);
        background-size: 30px 30px; pointer-events: none;
    }

    /* ── LAYOUT ── */
    .register-root {
        display: flex; min-height: 100vh; position: relative; z-index: 10;
        align-items: stretch; justify-content: center;
    }

    .panel-left {
        flex: 1; padding: 60px; display: flex; flex-direction: column; justify-content: center;
        max-width: 600px;
    }

    .l-eyebrow { font-weight: 700; letter-spacing: 0.1em; color: var(--violet-600); text-transform: uppercase; font-size: 13px; margin-bottom: 24px; }
    .l-heading {
        font-family: var(--font-display); font-size: clamp(36px, 3.5vw, 56px); font-weight: 800; line-height: 1.1; margin-bottom: 20px;
        color: var(--text-main); letter-spacing: -0.02em;
    }
    .l-heading span {
        background: linear-gradient(135deg, var(--violet-600), var(--fuchsia-500));
        -webkit-background-clip: text; -webkit-text-fill-color: transparent;
    }
    .l-desc { font-size: 16px; color: var(--text-muted); max-width: 480px; line-height: 1.7; margin-bottom: 40px; }

    .feature-list { display: flex; flex-direction: column; gap: 24px; }
    .feature-item { display: flex; align-items: flex-start; gap: 16px; }
    .feature-icon {
        width: 48px; height: 48px; border-radius: 14px; flex-shrink: 0;
        background: linear-gradient(135deg, rgba(139,92,246,0.1), rgba(217,70,239,0.1)); border: 1px solid rgba(139,92,246,0.2);
        display: flex; align-items: center; justify-content: center; color: var(--violet-600); font-size: 20px;
    }
    .feature-text h4 { font-family: var(--font-display); font-size: 18px; font-weight: 700; color: var(--text-main); margin-bottom: 4px; }
    .feature-text p { font-size: 14px; color: var(--text-muted); line-height: 1.6; }

    /* ════ RIGHT FORM PANEL ════ */
    .panel-right {
        flex: 1; display: flex; align-items: center; justify-content: center; padding: 40px;
    }

    .form-wrapper {
        width: 100%; max-width: 580px; position: relative;
        background: var(--bg-card); backdrop-filter: blur(24px); -webkit-backdrop-filter: blur(24px);
        border: 1px solid var(--border); border-radius: 32px; padding: 48px 40px;
        box-shadow: 0 20px 50px rgba(139, 92, 246, 0.1);
        animation: fade-up 0.6s cubic-bezier(.22,1,.36,1) both;
    }

    @keyframes fade-up { from { opacity:0; transform:translateY(30px); } to { opacity:1; transform:translateY(0); } }

    .logo-block-mob { display: none; align-items: center; gap: 12px; margin-bottom: 30px; justify-content: center; }
    .logo-icon {
        width: 44px; height: 44px; background: linear-gradient(135deg, var(--violet-500), var(--cyan-400));
        border-radius: 12px; display: flex; align-items: center; justify-content: center; color: #fff; font-size: 20px;
        box-shadow: 0 4px 15px rgba(34, 211, 238, 0.4);
    }
    .logo-name { font-family: var(--font-display); font-size: 20px; font-weight: 800; color: var(--text-main); line-height: 1.1; }
    .logo-name span { color: var(--violet-600); }

    .greeting-heading { font-family: var(--font-display); font-size: 28px; font-weight: 700; color: var(--text-main); margin-bottom: 8px; text-align: center; }
    .greeting-sub { font-size: 14px; color: var(--text-muted); margin-bottom: 24px; text-align: center; }

    /* ── PROGRESS BAR (STEPPER) ── */
    .stepper { display: flex; align-items: center; justify-content: space-between; margin-bottom: 36px; position: relative; }
    .stepper::before {
        content: ''; position: absolute; left: 0; right: 0; top: 50%; transform: translateY(-50%);
        height: 3px; background: rgba(139, 92, 246, 0.2); z-index: 1; border-radius: 3px;
    }
    .stepper-progress {
        position: absolute; left: 0; top: 50%; transform: translateY(-50%);
        height: 3px; background: linear-gradient(90deg, var(--violet-500), var(--fuchsia-500));
        z-index: 2; transition: width 0.4s ease; border-radius: 3px; width: 0%;
    }
    .step-item {
        position: relative; z-index: 3; display: flex; flex-direction: column; align-items: center; gap: 8px;
    }
    .step-circle {
        width: 32px; height: 32px; border-radius: 50%; background: #fff; border: 2px solid rgba(139, 92, 246, 0.3);
        display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 13px;
        color: var(--text-muted); transition: all 0.3s ease;
    }
    .step-label { font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); transition: color 0.3s ease; }

    .step-item.active .step-circle {
        background: var(--violet-500); border-color: var(--violet-500); color: #fff;
        box-shadow: 0 0 15px rgba(139, 92, 246, 0.4);
    }
    .step-item.active .step-label { color: var(--violet-600); }
    .step-item.completed .step-circle {
        background: var(--violet-500); border-color: var(--violet-500); color: #fff;
    }

    /* ── FORM STEPS ── */
    .form-step { display: none; animation: fade-in 0.4s ease both; }
    .form-step.active { display: block; }
    @keyframes fade-in { from { opacity: 0; transform: translateX(10px); } to { opacity: 1; transform: translateX(0); } }

    /* ── Alerts ── */
    .custom-alert {
        display: flex; align-items: flex-start; gap: 12px; padding: 14px 16px; border-radius: 12px;
        font-size: 13.5px; margin-bottom: 24px; border-left: 4px solid;
        background: rgba(239, 68, 68, 0.1); border-color: #EF4444; color: #991B1B;
    }

    /* ── Fields ── */
    .form-grid { display: grid; grid-template-columns: 1fr; gap: 16px; }
    @media (min-width: 500px) { .form-grid-2 { grid-template-columns: 1fr 1fr; } }
    .full-width { grid-column: 1 / -1; }

    .field { position: relative; margin-bottom: 16px;}
    .input-label { display: block; font-size: 12.5px; font-weight: 600; color: var(--text-muted); margin-bottom: 6px; }
    .field-icon { position: absolute; left: 16px; top: 14px; color: var(--text-dim); font-size: 15px; transition: color 0.3s; }
    
    .field-input {
        width: 100%; padding: 12px 16px 12px 44px;
        background: rgba(255,255,255,0.8); border: 2px solid transparent; border-radius: 12px;
        font-family: var(--font-body); font-size: 14px; color: var(--text-main);
        outline: none; transition: all 0.3s ease; box-shadow: 0 2px 5px rgba(0,0,0,0.02);
    }
    .field-input::placeholder { color: var(--text-dim); }
    .field-input:focus { border-color: var(--violet-500); background: #fff; box-shadow: 0 4px 12px rgba(139, 92, 246, 0.1); }
    .field-input:focus ~ .field-icon { color: var(--violet-500); }
    .field-input.is-invalid { border-color: #EF4444; background: #FEF2F2; }

    textarea.field-input { min-height: 90px; resize: vertical; padding-top: 14px; }
    .textarea-wrapper .field-icon { top: 16px; }

    .field-error { font-size: 12px; color: #EF4444; margin-top: 6px; padding-left: 4px; }

    .pwd-toggle {
        position: absolute; right: 14px; top: 12px; background: none; border: none;
        color: var(--text-dim); cursor: pointer; transition: color 0.2s; font-size: 15px;
    }
    .pwd-toggle:hover { color: var(--violet-500); }

    /* ── Buttons ── */
    .btn-group { display: flex; gap: 12px; margin-top: 32px; }
    .btn {
        padding: 14px 24px; border-radius: 12px; font-family: var(--font-display); font-size: 15px; font-weight: 700;
        cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 8px; transition: all 0.3s ease;
        flex: 1;
    }
    .btn-outline { background: rgba(255,255,255,0.6); border: 1px solid rgba(139, 92, 246, 0.3); color: var(--violet-600); }
    .btn-outline:hover { background: #fff; border-color: var(--violet-500); }
    
    .btn-primary {
        background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); background-size: 200% 100%;
        color: #fff; border: none; box-shadow: 0 6px 20px rgba(217, 70, 239, 0.3);
    }
    .btn-primary:hover { background-position: 100% 0; transform: translateY(-2px); box-shadow: 0 8px 25px rgba(217, 70, 239, 0.4); }
    
    .btn-primary:disabled { background: #cbd5e1; box-shadow: none; cursor: not-allowed; transform: none; }

    /* ── Footer ── */
    .form-footer { text-align: center; font-size: 14px; color: var(--text-muted); margin-top: 24px; }
    .form-footer a { color: var(--violet-600); font-weight: 600; transition: color 0.2s; }
    .form-footer a:hover { color: var(--fuchsia-500); }
    .terms-text { text-align: center; font-size: 12px; color: var(--text-muted); margin-top: 16px; }
    .terms-text a { color: var(--violet-500); text-decoration: underline; }

    /* ── RESPONSIVE ── */
    @media (max-width: 1024px) {
        .register-root { flex-direction: column; }
        .panel-left { display: none; }
        .logo-block-mob { display: flex; }
        .panel-right { padding: 40px 20px; }
    }
    @media (max-width: 480px) {
        .form-wrapper { padding: 40px 24px; border-radius: 20px; }
        .stepper .step-label { display: none; }
    }
</style>

<!-- DYNAMIC BACKGROUND -->
<div class="mesh-bg">
    <div class="mesh-blob blob-1"></div>
    <div class="mesh-blob blob-2"></div>
    <div class="mesh-blob blob-3"></div>
</div>
<div class="glass-overlay"></div>

<div class="register-root">
    {{-- ════ LEFT PANEL (BRANDING) ════ --}}
    <div class="panel-left">
        <div class="logo-block-mob" style="display:flex; justify-content:flex-start; margin-bottom:40px;">
            <div class="logo-icon"><i class="fas fa-gem"></i></div>
            <div class="logo-name">TIGA <span>BERLIAN</span></div>
        </div>
        
        <div class="l-eyebrow">Pendaftaran Mudah</div>
        <h1 class="l-heading">Selamat Datang di<br><span>Masa Depan</span> Koperasi</h1>
        <p class="l-desc">Hanya butuh 3 langkah singkat untuk menjadi bagian dari komunitas finansial digital terdepan di Indonesia.</p>
        
        <div class="feature-list">
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-id-card"></i></div>
                <div class="feature-text">
                    <h4>Identitas Resmi</h4>
                    <p>Sistem kami terhubung untuk validasi data yang presisi demi keamanan berasama.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-shield-halved"></i></div>
                <div class="feature-text">
                    <h4>Privasi Terjamin</h4>
                    <p>Informasi yang Anda masukin akan dienkripsi dengan standar bank internasional.</p>
                </div>
            </div>
            <div class="feature-item">
                <div class="feature-icon"><i class="fas fa-bolt"></i></div>
                <div class="feature-text">
                    <h4>Persetujuan Instan</h4>
                    <p>Dalam hitungan detik setelah email terverifikasi, Anda sudah dapat mengakses dashboard.</p>
                </div>
            </div>
        </div>
    </div>

    {{-- ════ RIGHT FORM PANEL ════ --}}
    <div class="panel-right">
        <div class="form-wrapper">
            <div class="logo-block-mob">
                <div class="logo-icon"><i class="fas fa-gem"></i></div>
                <div class="logo-name">TIGA <span>BERLIAN</span></div>
            </div>

            <h2 class="greeting-heading">Pendaftaran Anggota</h2>
            <p class="greeting-sub">Selesaikan 3 langkah di bawah ini untuk mendaftar.</p>

            <!-- Stepper UI -->
            <div class="stepper">
                <div class="stepper-progress" id="stepperProgress"></div>
                <div class="step-item active" data-step="1">
                    <div class="step-circle"><i class="fas fa-user"></i></div>
                    <div class="step-label">Data Diri</div>
                </div>
                <div class="step-item" data-step="2">
                    <div class="step-circle"><i class="fas fa-lock"></i></div>
                    <div class="step-label">Keamanan</div>
                </div>
                <div class="step-item" data-step="3">
                    <div class="step-circle"><i class="fas fa-address-book"></i></div>
                    <div class="step-label">Kontak</div>
                </div>
            </div>

            @if($errors->any())
                <div class="custom-alert text-danger" style="color:var(--crimson); font-size:12px;">
                    <i class="fas fa-exclamation-triangle" style="margin-top:2px;"></i>
                    <div>Terdapat kesalahan pada input, mohon cek kembali tiap langkah.</div>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" id="multiStepForm">
                @csrf
                
                {{-- STEP 1: Data Diri --}}
                <div class="form-step active" id="step1">
                    <div class="form-grid form-grid-2">
                        <div class="field">
                            
                            <input type="text" id="name" name="name" class="field-input @error('name') is-invalid @enderror" value="{{ old('name') }}" placeholder="Nama Lengkap (Sesuai KTP)" required autofocus>
                            <i class="fas fa-user field-icon"></i>
                            @error('name')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field">
                            
                            <input type="text" id="username" name="username" class="field-input @error('username') is-invalid @enderror" value="{{ old('username') }}" placeholder="Username (unik tanpa spasi)" required>
                            <i class="fas fa-at field-icon"></i>
                            @error('username')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field full-width">
                            
                            <input type="email" id="email" name="email" class="field-input @error('email') is-invalid @enderror" value="{{ old('email') }}" placeholder="Alamat Email Aktif" required>
                            <i class="fas fa-envelope field-icon"></i>
                            @error('email')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field full-width">
                            
                            <input type="text" id="nik" name="nik" class="field-input @error('nik') is-invalid @enderror" value="{{ old('nik') }}" placeholder="Nomor Induk Kependudukan (NIK)" maxlength="16" inputmode="numeric" required>
                            <i class="far fa-id-card field-icon"></i>
                            @error('nik')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <div class="btn-group" style="justify-content: flex-end;">
                        <button type="button" class="btn btn-primary" onclick="nextStep(1)">Selanjutnya <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                {{-- STEP 2: Keamanan --}}
                <div class="form-step" id="step2">
                    <div class="form-grid">
                        <div class="field full-width">
                            
                            <input type="password" id="password" name="password" class="field-input @error('password') is-invalid @enderror" placeholder="Password Baru (Min. 8 Karakter)" required>
                            <i class="fas fa-lock field-icon"></i>
                            <button type="button" class="pwd-toggle" data-target="password"><i class="fas fa-eye"></i></button>
                            @error('password')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field full-width">
                            
                            <input type="password" id="password_confirmation" name="password_confirmation" class="field-input" placeholder="Ulangi Password" required>
                            <i class="fas fa-shield-alt field-icon"></i>
                            <button type="button" class="pwd-toggle" data-target="password_confirmation"><i class="fas fa-eye"></i></button>
                        </div>
                    </div>

                    <div class="btn-group">
                        <button type="button" class="btn btn-outline" onclick="prevStep(2)"><i class="fas fa-arrow-left"></i> Kembali</button>
                        <button type="button" class="btn btn-primary" onclick="nextStep(2)">Selanjutnya <i class="fas fa-arrow-right"></i></button>
                    </div>
                </div>

                {{-- STEP 3: Kontak --}}
                <div class="form-step" id="step3">
                    <div class="form-grid">
                        <div class="field full-width textarea-wrapper">
                            
                            <textarea id="alamat" name="alamat" class="field-input @error('alamat') is-invalid @enderror" placeholder="Alamat Lengkap KTP Anda" required>{{ old('alamat') }}</textarea>
                            <i class="fas fa-map-marker-alt field-icon"></i>
                            @error('alamat')<div class="field-error">{{ $message }}</div>@enderror
                        </div>

                        <div class="field full-width">
                            
                            <input type="text" id="no_hp" name="no_hp" class="field-input @error('no_hp') is-invalid @enderror" value="{{ old('no_hp') }}" placeholder="No. WhatsApp / HP Aktif" inputmode="numeric" required>
                            <i class="fas fa-phone-alt field-icon"></i>
                            @error('no_hp')<div class="field-error">{{ $message }}</div>@enderror
                        </div>
                    </div>
                    
                    <p class="terms-text" style="font-size:11px;">Dengan mengirim pendaftaran, Anda menyetujui <a href="#">Syarat dan Kebijakan</a> Layanan kami.</p>

                    <div class="btn-group">
                        <button type="button" class="btn btn-outline" onclick="prevStep(3)"><i class="fas fa-arrow-left"></i> Kembali</button>
                        <button type="submit" class="btn btn-primary" id="submitBtn">Daftar Sekarang <i class="fas fa-check"></i></button>
                    </div>
                </div>

                <div class="form-footer">Sudah terdaftar menjadi anggota? <a href="{{ route('login') }}">Masuk Portal</a></div>
            </form>
        </div>
    </div>
</div>

<script>
    // ── Multi-Step Logic ──
    let currentStep = 1;
    const totalSteps = 3;

    function updateStepper() {
        // Update bar width
        const progress = document.getElementById('stepperProgress');
        progress.style.width = ((currentStep - 1) / (totalSteps - 1)) * 100 + '%';

        // Update step circles
        document.querySelectorAll('.step-item').forEach((item, index) => {
            const stepNum = index + 1;
            item.classList.remove('active', 'completed');
            
            if (stepNum === currentStep) item.classList.add('active');
            if (stepNum < currentStep) item.classList.add('completed');
            
            // Checkmark for completed
            const icon = item.querySelector('.step-circle i');
            if (stepNum < currentStep) {
                icon.className = 'fas fa-check';
            } else {
                if (stepNum === 1) icon.className = 'fas fa-user';
                if (stepNum === 2) icon.className = 'fas fa-lock';
                if (stepNum === 3) icon.className = 'fas fa-address-book';
            }
        });

        // Show target form step
        document.querySelectorAll('.form-step').forEach((step, index) => {
            step.classList.remove('active');
            if (index + 1 === currentStep) step.classList.add('active');
        });
    }

    function checkValidity(stepLevel) {
        const stepDiv = document.getElementById('step' + stepLevel);
        const inputs = stepDiv.querySelectorAll('input, select, textarea');
        let isValid = true;
        
        inputs.forEach(input => {
            if (!input.checkValidity()) {
                input.reportValidity();
                isValid = false;
            }
        });
        
        // Custom password match check on step 2
        if (stepLevel === 2) {
            const pw = document.getElementById('password').value;
            const pw_c = document.getElementById('password_confirmation').value;
            if (pw !== pw_c) {
                document.getElementById('password_confirmation').setCustomValidity('Password tidak cocok!');
                document.getElementById('password_confirmation').reportValidity();
                isValid = false;
            } else {
                document.getElementById('password_confirmation').setCustomValidity('');
            }
        }
        
        return isValid;
    }

    function nextStep(step) {
        if (checkValidity(step)) {
            currentStep++;
            updateStepper();
        }
    }

    function prevStep(step) {
        currentStep--;
        updateStepper();
    }

    // Initialize
    updateStepper();

    // ── Extras ──
    document.querySelectorAll('.pwd-toggle').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = document.getElementById(btn.dataset.target);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text'; icon.classList.replace('fa-eye', 'fa-eye-slash');
            } else {
                input.type = 'password'; icon.classList.replace('fa-eye-slash', 'fa-eye');
            }
        });
    });

    ['nik', 'no_hp'].forEach(id => {
        const el = document.getElementById(id);
        if (el) el.addEventListener('input', function() { this.value = this.value.replace(/[^0-9]/g, ''); });
    });
</script>
@endsection
