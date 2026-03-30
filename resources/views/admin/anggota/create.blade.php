@extends('layouts.master')

@section('title', 'Tambah Anggota')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }
    .preview-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #667eea;
        margin-bottom: 15px;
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
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-user-plus me-2"></i>Tambah Anggota Baru
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}">Anggota</a></li>
                    <li class="breadcrumb-item active">Tambah</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Form -->
    <div class="card shadow">
        <div class="card-header">
            <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Formulir Pendaftaran Anggota</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.anggota.store') }}" enctype="multipart/form-data" id="formAnggota">
                @csrf

                <!-- Foto -->
                <div class="text-center mb-4">
                    <div class="position-relative d-inline-block">
                        <img src="{{ asset('images/default-avatar.png') }}" 
                             alt="Preview" 
                             class="preview-image" 
                             id="preview">
                        <label for="foto" class="btn btn-sm btn-primary position-absolute bottom-0 end-0">
                            <i class="fas fa-camera"></i>
                        </label>
                    </div>
                    <input type="file" 
                           name="foto" 
                           id="foto" 
                           class="d-none" 
                           accept="image/*"
                           onchange="previewImage(this)">
                    <small class="d-block text-muted">Upload foto (opsional, max 2MB)</small>
                </div>

                <div class="row">
                    <!-- Informasi Akun -->
                    <div class="col-md-6 border-end">
                        <h5 class="mb-3 text-primary">
                            <i class="fas fa-user-circle me-2"></i>Informasi Akun
                        </h5>

                        <div class="mb-3">
                            <label for="name" class="form-label">
                                Nama Lengkap <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   name="name" 
                                   id="name" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   value="{{ old('name') }}" 
                                   placeholder="Masukkan nama lengkap"
                                   required>
                            @error('name')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="username" class="form-label">
                                Username <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-at"></i></span>
                                <input type="text" 
                                       name="username" 
                                       id="username" 
                                       class="form-control @error('username') is-invalid @enderror" 
                                       value="{{ old('username') }}" 
                                       placeholder="Masukkan username"
                                       required>
                            </div>
                            <small class="text-muted">Minimal 3 karakter, huruf/angka</small>
                            @error('username')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">
                                Email <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-envelope"></i></span>
                                <input type="email" 
                                       name="email" 
                                       id="email" 
                                       class="form-control @error('email') is-invalid @enderror" 
                                       value="{{ old('email') }}" 
                                       placeholder="contoh@email.com"
                                       required>
                            </div>
                            @error('email')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="form-label">
                                Password <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="form-control @error('password') is-invalid @enderror" 
                                       placeholder="Minimal 8 karakter"
                                       required>
                                <button class="btn btn-outline-secondary" type="button" onclick="togglePassword()">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div class="password-strength" id="passwordStrength"></div>
                            <small class="text-muted">Minimal 8 karakter, kombinasi huruf dan angka</small>
                            @error('password')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password_confirmation" class="form-label">
                                Konfirmasi Password <span class="text-danger">*</span>
                            </label>
                            <input type="password" 
                                   name="password_confirmation" 
                                   id="password_confirmation" 
                                   class="form-control" 
                                   placeholder="Ulangi password"
                                   required>
                        </div>
                    </div>

                    <!-- Informasi Pribadi -->
                    <div class="col-md-6">
                        <h5 class="mb-3 text-success">
                            <i class="fas fa-id-card me-2"></i>Informasi Pribadi
                        </h5>

                        <div class="mb-3">
                            <label for="nik" class="form-label">
                                NIK <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-id-card"></i></span>
                                <input type="text" 
                                       name="nik" 
                                       id="nik" 
                                       class="form-control @error('nik') is-invalid @enderror" 
                                       value="{{ old('nik') }}" 
                                       placeholder="16 digit NIK"
                                       maxlength="16"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                       required>
                            </div>
                            <small class="text-muted">16 digit angka</small>
                            @error('nik')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="tempat_lahir" class="form-label">
                                Tempat Lahir
                            </label>
                            <input type="text" 
                                   name="tempat_lahir" 
                                   id="tempat_lahir" 
                                   class="form-control" 
                                   value="{{ old('tempat_lahir') }}" 
                                   placeholder="Masukkan tempat lahir">
                        </div>

                        <div class="mb-3">
                            <label for="tanggal_lahir" class="form-label">
                                Tanggal Lahir
                            </label>
                            <input type="date" 
                                   name="tanggal_lahir" 
                                   id="tanggal_lahir" 
                                   class="form-control" 
                                   value="{{ old('tanggal_lahir') }}">
                        </div>

                        <div class="mb-3">
                            <label for="jenis_kelamin" class="form-label">
                                Jenis Kelamin
                            </label>
                            <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                <option value="">-- Pilih Jenis Kelamin --</option>
                                <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="alamat" class="form-label">
                                Alamat Lengkap <span class="text-danger">*</span>
                            </label>
                            <textarea name="alamat" 
                                      id="alamat" 
                                      class="form-control @error('alamat') is-invalid @enderror" 
                                      rows="3" 
                                      placeholder="Masukkan alamat lengkap"
                                      required>{{ old('alamat') }}</textarea>
                            @error('alamat')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="no_hp" class="form-label">
                                No. HP <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-phone"></i></span>
                                <input type="text" 
                                       name="no_hp" 
                                       id="no_hp" 
                                       class="form-control @error('no_hp') is-invalid @enderror" 
                                       value="{{ old('no_hp') }}" 
                                       placeholder="08123456789"
                                       oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                       required>
                            </div>
                            @error('no_hp')
                                <span class="text-danger small">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="pekerjaan" class="form-label">
                                Pekerjaan
                            </label>
                            <input type="text" 
                                   name="pekerjaan" 
                                   id="pekerjaan" 
                                   class="form-control" 
                                   value="{{ old('pekerjaan') }}" 
                                   placeholder="Masukkan pekerjaan">
                        </div>
                    </div>
                </div>

                <hr class="my-4">

                <!-- Ringkasan Data -->
                <div class="row">
                    <div class="col-md-12">
                        <h5 class="mb-3">Ringkasan Data</h5>
                        <div class="table-responsive">
                            <table class="table table-bordered table-sm">
                                <tr>
                                    <th width="200">Nama Lengkap</th>
                                    <td id="summaryName">-</td>
                                    <th width="200">Username</th>
                                    <td id="summaryUsername">-</td>
                                </tr>
                                <tr>
                                    <th>Email</th>
                                    <td id="summaryEmail">-</td>
                                    <th>NIK</th>
                                    <td id="summaryNik">-</td>
                                </tr>
                                <tr>
                                    <th>No. HP</th>
                                    <td id="summaryHp">-</td>
                                    <th>Alamat</th>
                                    <td id="summaryAlamat">-</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between mt-4">
                    <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <div>
                        <button type="reset" class="btn btn-warning me-2">
                            <i class="fas fa-undo me-2"></i>Reset
                        </button>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Simpan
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
            strengthBar.style.backgroundColor = '#dc3545';
        } else if (strength < 75) {
            strengthBar.style.backgroundColor = '#ffc107';
        } else {
            strengthBar.style.backgroundColor = '#28a745';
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
                title: 'Oops...',
                text: 'Password dan konfirmasi password tidak cocok!'
            });
        }
    });
</script>
@endsection