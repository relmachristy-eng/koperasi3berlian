@extends('layouts.master')

@section('title', 'Perbaharui Data Anggota')

@section('styles')
<style>
    /* Styling khusus dashboard admin edit anggota selaras dengan tema baru */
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

    .status-badge {
        padding: 6px 15px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
    }

    .nav-tabs {
        border-bottom: 2px solid rgba(139, 92, 246, 0.1);
    }
    .nav-tabs .nav-link {
        color: var(--text-muted);
        font-weight: 600;
        border: none;
        padding: 12px 20px;
        background: transparent;
        transition: all 0.3s;
        border-bottom: 2px solid transparent;
        margin-bottom: -2px;
    }
    .nav-tabs .nav-link:hover {
        color: var(--purple-primary);
        border-color: transparent;
    }
    .nav-tabs .nav-link.active {
        color: var(--purple-deep);
        background: transparent;
        border-color: transparent;
        border-bottom: 2px solid var(--purple-primary);
    }

    .action-btn-custom {
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        border-radius: 12px;
        padding: 10px 15px;
        font-weight: 600;
        transition: all 0.2s;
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
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-user-edit"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Perbaharui Data Anggota</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 mt-1" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--violet-500); text-decoration: none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}" style="color: var(--violet-500); text-decoration: none;">Anggota</a></li>
                        <li class="breadcrumb-item active" style="color: var(--text-muted);">Edit Profil</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <div class="col-xl-3 col-lg-4">
            <!-- Profile Card -->
            <div class="card panel-card mb-4">
                <div class="card-header panel-header bg-white d-flex align-items-center gap-2">
                    <div style="width: 24px; height: 24px; border-radius: 6px; background: rgba(139, 92, 246, 0.1); color: var(--violet-500); display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">
                        <i class="fas fa-id-card"></i>
                    </div>
                    Profil Keanggotaan
                </div>
                <div class="card-body text-center p-4">
                    <div class="mb-3 position-relative d-inline-block">
                        @if($anggota->foto)
                            <img src="{{ asset('storage/' . $anggota->foto) }}" alt="Foto Profil" class="preview-image" id="preview">
                        @else
                            <img src="https://ui-avatars.com/api/?name={{ urlencode($anggota->user->name) }}&background=8B5CF6&color=fff&size=150" alt="Preview" class="preview-image" id="preview">
                        @endif
                        
                        <label for="foto" class="btn btn-sm position-absolute" style="bottom: 10px; right: 0; background: var(--violet-500); color: white; border-radius: 50%; width: 40px; height: 40px; display: flex; align-items: center; justify-content: center; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4); cursor: pointer; border: 2px solid white;" title="Ganti Foto">
                            <i class="fas fa-camera"></i>
                        </label>
                        <input type="file" name="foto" id="foto" class="d-none" accept="image/*" form="editForm" onchange="previewImage(this)">
                    </div>
                    
                    <h5 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--text-primary); margin-bottom: 2px;">{{ $anggota->user->name }}</h5>
                    <p style="font-size: 0.85rem; color: var(--text-muted); margin-bottom: 15px;">{{ $anggota->nik }}</p>

                    <div class="d-flex flex-column gap-2 text-start p-3" style="background: rgba(139, 92, 246, 0.03); border-radius: 12px; border: 1px solid rgba(139, 92, 246, 0.08);">
                        <div class="d-flex justify-content-between align-items-center">
                            <small style="color: var(--text-muted); font-weight: 600;">ID Sistem</small>
                            <span style="font-weight: 700; color: var(--violet-600); font-family: 'DM Sans', sans-serif;">AG-{{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center">
                            <small style="color: var(--text-muted); font-weight: 600;">TGL Gabung</small>
                            <span style="font-weight: 600; color: var(--text-primary); font-size: 0.85rem;">{{ $anggota->tanggal_daftar->format('d M Y') }}</span>
                        </div>
                        <div class="d-flex justify-content-between align-items-center mt-1">
                            <small style="color: var(--text-muted); font-weight: 600;">Status</small>
                            @if($anggota->user->is_active ?? true)
                                <span class="status-badge" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2);"><i class="fas fa-check-circle me-1"></i> Aktif</span>
                            @else
                                <span class="status-badge" style="background: rgba(239, 68, 68, 0.1); color: #DC2626; border: 1px solid rgba(239, 68, 68, 0.2);"><i class="fas fa-times-circle me-1"></i> Nonaktif</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card panel-card mb-4">
                <div class="card-header panel-header bg-white d-flex align-items-center gap-2">
                    <div style="width: 24px; height: 24px; border-radius: 6px; background: rgba(14, 165, 233, 0.1); color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">
                        <i class="fas fa-bolt"></i>
                    </div>
                    Tindakan Cepat
                </div>
                <div class="card-body p-3 d-flex flex-column gap-2">
                    <a href="{{ route('admin.anggota.show', $anggota->id) }}" class="action-btn-custom" style="background: rgba(14, 165, 233, 0.1); color: #0284C7; border: 1px solid rgba(14, 165, 233, 0.2); text-decoration: none;">
                        <i class="fas fa-eye"></i> Tinjau Catatan Anggota
                    </a>
                    <button type="button" class="action-btn-custom" style="background: rgba(245, 158, 11, 0.1); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.2);" onclick="resetPassword()">
                        <i class="fas fa-key"></i> Reset Kredensial Sandi
                    </button>
                    <button type="button" class="action-btn-custom" style="background: rgba(239, 68, 68, 0.1); color: #DC2626; border: 1px solid rgba(239, 68, 68, 0.2);" onclick="confirmDelete()">
                        <i class="fas fa-trash-alt"></i> Hapus Akun & Data
                    </button>
                </div>
            </div>
        </div>

        <div class="col-xl-9 col-lg-8">
            <!-- Edit Form -->
            <div class="card panel-card">
                <div class="card-header panel-header d-flex align-items-center gap-2">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4);">
                        <i class="fas fa-edit"></i>
                    </div>
                    Formulir Pembaruan
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.anggota.update', $anggota->id) }}" enctype="multipart/form-data" id="editForm">
                        @csrf
                        @method('PUT')

                        <ul class="nav nav-tabs mb-4 px-2" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab">
                                    <i class="fas fa-user-circle me-2"></i>Informasi Akun Utama
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                                    <i class="fas fa-id-card me-2"></i>Biodata Pribadi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                                    <i class="fas fa-shield-alt me-2"></i>Setelan Keamanan
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Tab Informasi Akun -->
                            <div class="tab-pane fade show active" id="account" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">Nama Sesuai KTP <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="fas fa-user position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('name', $anggota->user->name) }}" required>
                                        </div>
                                        @error('name') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="username" class="form-label">Username Bebas <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="fas fa-at position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('username', $anggota->user->username) }}" required>
                                        </div>
                                        @error('username') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="email" class="form-label">Alamat Email Aktif <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="fas fa-envelope position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="email" name="email" id="email" class="form-control @error('email') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('email', $anggota->user->email) }}" required>
                                        </div>
                                        @error('email') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="status" class="form-label">Otoritas Aktif Sistem Akun</label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="1" {{ ($anggota->user->is_active ?? true) ? 'selected' : '' }}>🟢 Akun Diizinkan Akses (Aktif)</option>
                                            <option value="0" {{ !($anggota->user->is_active ?? true) ? 'selected' : '' }}>🔴 Akses Diblokir (Nonaktif)</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Data Pribadi -->
                            <div class="tab-pane fade" id="personal" role="tabpanel">
                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="nik" class="form-label">16-Digit NIK <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="far fa-id-card position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="text" name="nik" id="nik" class="form-control @error('nik') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('nik', $anggota->nik) }}" maxlength="16" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                        </div>
                                        @error('nik') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="no_hp" class="form-label">No. Telepon / WhatsApp <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <i class="fas fa-phone-alt position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="text" name="no_hp" id="no_hp" class="form-control @error('no_hp') is-invalid @enderror" style="padding-left: 40px;" value="{{ old('no_hp', $anggota->no_hp) }}" oninput="this.value = this.value.replace(/[^0-9]/g, '')" required>
                                        </div>
                                        @error('no_hp') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tempat_lahir" class="form-label">Kota Kelahiran</label>
                                        <input type="text" name="tempat_lahir" id="tempat_lahir" class="form-control" value="{{ old('tempat_lahir', $anggota->tempat_lahir ?? '') }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label for="tanggal_lahir" class="form-label">Tanggal Terlahir</label>
                                        <input type="date" name="tanggal_lahir" id="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir', $anggota->tanggal_lahir ?? '') }}">
                                    </div>

                                    <div class="col-md-4">
                                        <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                            <option value="">-- Tentukan --</option>
                                            <option value="L" {{ (old('jenis_kelamin', $anggota->jenis_kelamin ?? '') == 'L') ? 'selected' : '' }}>Laki-Laki (Pria)</option>
                                            <option value="P" {{ (old('jenis_kelamin', $anggota->jenis_kelamin ?? '') == 'P') ? 'selected' : '' }}>Perempuan (Wanita)</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12">
                                        <label for="alamat" class="form-label">Alamat Domisili <span class="text-danger">*</span></label>
                                        <div class="position-relative">
                                            <textarea name="alamat" id="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" style="padding-left: 40px;" required>{{ old('alamat', $anggota->alamat) }}</textarea>
                                            <i class="fas fa-map-marker-alt position-absolute" style="top: 15px; left: 15px; color: var(--violet-400);"></i>
                                        </div>
                                        @error('alamat') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                                    </div>

                                    <div class="col-md-6">
                                        <label for="pekerjaan" class="form-label">Pekerjaan Profesi</label>
                                        <input type="text" name="pekerjaan" id="pekerjaan" class="form-control" value="{{ old('pekerjaan', $anggota->pekerjaan ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Keamanan -->
                            <div class="tab-pane fade" id="security" role="tabpanel">
                                <div class="d-flex align-items-center gap-3 mb-4 p-3" style="background: rgba(14, 165, 233, 0.05); border: 1px solid rgba(14, 165, 233, 0.2); border-radius: 12px;">
                                    <div style="background: #0EA5E9; color: white; width: 30px; height: 30px; display: flex; align-items: center; justify-content: center; border-radius: 50%; flex-shrink: 0;">
                                        <i class="fas fa-info"></i>
                                    </div>
                                    <span style="font-size: 0.9rem; color: var(--text-secondary); font-weight: 500;">
                                        Kosongkan isian di bawah apabila Anda tidak berniat mengubah semboyan sandi (password) dari anggota yang bersangkutan.
                                    </span>
                                </div>

                                <div class="row g-4">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label">Semboyan Sandi Baru</label>
                                        <div class="position-relative">
                                            <i class="fas fa-lock position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="password" name="password" id="password" class="form-control" style="padding-left: 40px;" placeholder="Min. 8 Karakter Kombinasi">
                                        </div>
                                    </div>

                                    <div class="col-md-6">
                                        <label for="password_confirmation" class="form-label">Penegasan Sandi</label>
                                        <div class="position-relative">
                                            <i class="fas fa-shield-check position-absolute" style="top: 50%; left: 15px; transform: translateY(-50%); color: var(--violet-400);"></i>
                                            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control" style="padding-left: 40px;" placeholder="Ketik ulang sandi...">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-5 pt-4" style="border-top: 1px solid rgba(139, 92, 246, 0.1);">
                            <a href="{{ route('admin.anggota.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.6rem 1.5rem; border-radius: 10px; font-weight: 600;">
                                <i class="fas fa-arrow-left me-2"></i> Batalkan
                            </a>
                            <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; padding: 0.6rem 2rem; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">
                                <i class="fas fa-save me-2"></i> Terapkan Pembaruan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Form Delete (hidden) -->
<form id="deleteForm" method="POST" action="{{ route('admin.anggota.destroy', $anggota->id) }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Form Reset Password (hidden) -->
<form id="resetPasswordForm" method="POST" action="{{ route('admin.anggota.reset-password', $anggota->id) }}" style="display: none;">
    @csrf
    @method('PUT')
</form>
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

    // Reset password
    function resetPassword() {
        Swal.fire({
            title: 'Reset Semboyan Sandi?',
            html: "Anda akan mengubah kata sandi akses akun ini secara paksa menjadi:<br><br><div style='padding: 10px; background: rgba(139, 92, 246, 0.1); color: var(--violet-600); font-family: monospace; font-size: 1.2rem; font-weight: bold; border-radius: 8px;'>password123</div>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#8B5CF6',
            cancelButtonColor: '#94A3B8',
            confirmButtonText: 'Setujui & Reset',
            cancelButtonText: 'Batal Tindakan',
            customClass: {
                confirmButton: 'btn btn-primary px-4 py-2 mx-2',
                cancelButton: 'btn btn-secondary px-4 py-2 mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetPasswordForm').submit();
            }
        })
    }

    // Confirm delete
    function confirmDelete() {
        Swal.fire({
            title: 'Hapus Keanggotaan?',
            text: "Data pribadi, riwayat simpanan, serta status kredit atas nama anggota ini akan dilenyapkan dari basis data secara permanen!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#94A3B8',
            confirmButtonText: 'Saya Perintah, Hapus',
            cancelButtonText: 'Urungkan niat',
            customClass: {
                confirmButton: 'btn btn-danger px-4 py-2 mx-2',
                cancelButton: 'btn btn-secondary px-4 py-2 mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        })
    }
</script>
@endsection