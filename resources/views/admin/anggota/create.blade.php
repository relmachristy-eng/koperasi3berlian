@extends('layouts.master')

@section('title', 'Tambah Anggota Baru')

@section('styles')
<style>
    /* Styling dashboard admin create anggota */
    .dashboard-header {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.05));
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(139, 92, 246, 0.2);
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.05);
    }
    
    .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(139, 92, 246, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        background: white;
    }
    .panel-header {
        background: rgba(139, 92, 246, 0.04);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: var(--purple-deep);
    }

    .preview-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 4px solid var(--purple-pale);
        box-shadow: 0 8px 20px rgba(139, 92, 246, 0.2);
        margin-bottom: 15px;
        transition: transform 0.3s;
    }
    .preview-image:hover {
        transform: scale(1.05);
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 0.7rem 1rem;
        font-size: 0.9rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--violet-500);
        box-shadow: 0 0 0 0.25rem rgba(139, 92, 246, 0.25);
    }

    .password-strength {
        height: 5px;
        border-radius: 5px;
        margin-top: 5px;
        transition: all 0.3s;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-user-plus"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Tambah Anggota Baru</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 mt-1" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--violet-500); text-decoration: none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}" style="color: var(--violet-500); text-decoration: none;">Anggota</a></li>
                        <li class="breadcrumb-item active" style="color: var(--text-muted);">Pendaftaran</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Form -->
    <div class="card panel-card">
        <div class="card-header panel-header d-flex align-items-center gap-2">
            <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-edit"></i>
            </div>
            Formulir Pendaftaran Data Keanggotaan
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('admin.anggota.store') }}" enctype="multipart/form-data" id="formAnggota">
                @csrf

                <!-- Foto -->
                <div class="text-center mb-5">
                    <div class="position-relative d-inline-block">
                        <img src="https://ui-avatars.com/api/?name=New+User&background=8B5CF6&color=fff&size=150" 
                             alt="Preview" 
                             class="preview-image" 
                             id="preview">
                        <label for="foto" class="btn btn-sm position-absolute" style="bottom: 10px; right: 0; background: var(--violet-500); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4); cursor: pointer; border: 2px solid white;">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>
                    <input type="file" 
                           name="foto" 
                           id="foto" 
                           class="d-none" 
                           accept="image/*"
                           onchange="previewImage(this)">
                    <small class="d-block text-muted mt-2">Pilih avatar (Opsional, Maks 2MB JPG/PNG)</small>
                </div>

                <div class="row g-5">
                    <!-- Informasi Akun -->
                    <div class="col-md-6 border-end">
                        <h5 class="mb-4" style="color: var(--purple-deep); font-weight: 700; font-family: 'Outfit', sans-serif;">
                            <i class="fas fa-user-circle me-2" style="color: var(--violet-500);"></i>Informasi Kredensial Akun
                        </h5>

                        <div class="mb-4">
                            <label for="name" class="form-label">Nama Sesuai KTP <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-user position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('name') }}" required>
                            </div>
                            @error('name') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="username" class="form-label">Username <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-at position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('username') }}" required>
                            </div>
                            <small class="text-muted mt-1 d-block">Minimal 3 karakter tanpa spasi</small>
                            @error('username') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-envelope position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('email') }}" required>
                            </div>
                            @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password" class="form-label">Kata Sandi Akses <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-lock position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror" style="padding-left: 40px;" required>
                                <button class="btn btn-sm position-absolute" type="button" style="top: 50%; right: 10px; transform: translateY(-50%); color: var(--text-muted);" onclick="togglePassword()">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="passwordStrength"></div>
                            <small class="text-muted mt-1 d-block">Minimal 8 karakter komprehensif</small>
                            @error('password') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="password_confirmation" class="form-label">Ulangi Kata Sandi <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-shield-check position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" style="padding-left: 40px;" required>
                            </div>
                        </div>
                    </div>

                    <!-- Informasi Pribadi -->
                    <div class="col-md-6">
                        <h5 class="mb-4" style="color: var(--purple-deep); font-weight: 700; font-family: 'Outfit', sans-serif;">
                            <i class="fas fa-id-card me-2" style="color: var(--violet-500);"></i>Identitas Personal
                        </h5>

                        <div class="mb-4">
                            <label for="nik" class="form-label">16 Digit NIK <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="far fa-id-card position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="text" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('nik') }}" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            </div>
                            @error('nik') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="row g-3 mb-4">
                            <div class="col-6">
                                <label for="tempat_lahir" class="form-label">Kota Kelahiran</label>
                                <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ old('tempat_lahir') }}">
                            </div>
                            <div class="col-6">
                                <label for="tanggal_lahir" class="form-label">TGL Lahir</label>
                                <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}">
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="jenis_kelamin" class="form-label">Klasifikasi Gender</label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                <option value="">-- Ketuk untuk memilih --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-Laki (Pria)</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan (Wanita)</option>
                            </select>
                        </div>

                        <div class="mb-4">
                            <label for="alamat" class="form-label">Alamat Domisili <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" style="padding-left: 40px;" required>{{ old('alamat') }}</textarea>
                                <i class="fas fa-map-marker-alt position-absolute" style="top: 15px; left: 15px; color: var(--violet-400);"></i>
                            </div>
                            @error('alamat') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="no_hp" class="form-label">No. Telpon / WA <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-phone-alt position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('no_hp') }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                            </div>
                            @error('no_hp') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="pekerjaan" class="form-label">Pekerjaan Saat Ini</label>
                            <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" value="{{ old('pekerjaan') }}">
                        </div>
                    </div>
                </div>

                <hr class="my-5" style="border-color: rgba(139, 92, 246, 0.1);">

                <!-- Ringkasan Data -->
                <div class="row mb-5">
                    <div class="col-md-12">
                        <div style="background: rgba(139, 92, 246, 0.02); border: 1px solid rgba(139, 92, 246, 0.1); border-radius: 16px; padding: 1.5rem;">
                            <h6 class="mb-3" style="color: var(--purple-deep); font-weight: 700;"><i class="fas fa-clipboard-list me-2"></i>Pratinjau Entri Data</h6>
                            <div class="table-responsive">
                                <table class="table table-borderless table-sm mb-0" style="font-size: 0.85rem;">
                                    <tr>
                                        <th width="150" class="text-muted">Nama Lengkap</th>
                                        <td id="summaryName" class="fw-bold text-dark">-</td>
                                        <th width="150" class="text-muted">Username</th>
                                        <td id="summaryUsername" class="fw-bold text-dark">-</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Email</th>
                                        <td id="summaryEmail" class="fw-bold text-dark">-</td>
                                        <th class="text-muted">NIK KTP</th>
                                        <td id="summaryNik" class="fw-bold text-dark">-</td>
                                    </tr>
                                    <tr>
                                        <th class="text-muted">Kontak HP</th>
                                        <td id="summaryHp" class="fw-bold text-dark">-</td>
                                        <th class="text-muted">Alamat</th>
                                        <td id="summaryAlamat" class="fw-bold text-dark">-</td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.anggota.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600;">
                        <i class="fas fa-arrow-left me-2"></i> Batalkan
                    </a>
                    <div class="d-flex gap-2">
                        <button type="reset" class="btn" style="background: rgba(245, 158, 11, 0.1); color: #D97706; padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600;">
                            <i class="fas fa-undo me-2"></i> Bersihkan Isian
                        </button>
                        <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; padding: 0.7rem 2rem; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">
                            <i class="fas fa-save me-2"></i> Daftarkan Anggota
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Preview image
    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Toggle password visibility
    function togglePassword() {
        var password = document.getElementById('password');
        var icon = event.currentTarget.querySelector('i');
        
        if (password.type === 'password') {
            password.type = 'text';
            icon.classList.remove('fa-eye');
            icon.classList.add('fa-eye-slash');
        } else {
            password.type = 'password';
            icon.classList.remove('fa-eye-slash');
            icon.classList.add('fa-eye');
        }
    }

    // Password strength indicator
    document.getElementById('password').addEventListener('input', function() {
        var password = this.value;
        var strengthBar = document.getElementById('passwordStrength');
        var strength = 0;
        
        if (password.length >= 8) strength += 25;
        if (password.match(/[a-z]+/)) strength += 25;
        if (password.match(/[A-Z]+/)) strength += 25;
        if (password.match(/[0-9]+/)) strength += 25;
        
        strengthBar.style.width = strength + '%';
        
        if (strength < 50) {
            strengthBar.style.backgroundColor = '#EF4444';
        } else if (strength < 75) {
            strengthBar.style.backgroundColor = '#F59E0B';
        } else {
            strengthBar.style.backgroundColor = '#10B981';
        }
    });

    // Update summary
    function updateSummary() {
        document.getElementById('summaryName').textContent = document.getElementById('name').value || '-';
        document.getElementById('summaryUsername').textContent = document.getElementById('username').value || '-';
        document.getElementById('summaryEmail').textContent = document.getElementById('email').value || '-';
        document.getElementById('summaryNik').textContent = document.getElementById('nik').value || '-';
        document.getElementById('summaryHp').textContent = document.getElementById('no_hp').value || '-';
        document.getElementById('summaryAlamat').textContent = document.getElementById('alamat').value || '-';
        
        // Auto update avatar api preview
        let nameField = document.getElementById('name').value;
        let preview = document.getElementById('preview');
        let fileInput = document.getElementById('foto');
        if(!fileInput.value && nameField.length > 0) {
            preview.src = "https://ui-avatars.com/api/?name=" + encodeURIComponent(nameField) + "&background=8B5CF6&color=fff&size=150";
        }
    }

    // Add event listeners for summary
    ['name', 'username', 'email', 'nik', 'no_hp', 'alamat'].forEach(function(id) {
        document.getElementById(id).addEventListener('input', updateSummary);
    });

    // Form validation
    document.getElementById('formAnggota').addEventListener('submit', function(e) {
        var password = document.getElementById('password').value;
        var confirmPassword = document.getElementById('password_confirmation').value;
        
        if (password !== confirmPassword) {
            e.preventDefault();
            Swal.fire({
                icon: 'error',
                title: 'Konfirmasi Sandi Gagal',
                text: 'Kata sandi baru yang tertulis tidak seragam dengan kolom penegasan sandi.'
            });
        }
    });
</script>
@endsection