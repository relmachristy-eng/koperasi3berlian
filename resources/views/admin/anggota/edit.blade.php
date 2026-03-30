@extends('layouts.master')

@section('title', 'Edit Anggota')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #f39c12, #e67e22);
        color: white;
    }
    .preview-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        object-fit: cover;
        border: 3px solid #f39c12;
        margin-bottom: 15px;
    }
    .status-badge {
        padding: 8px 15px;
        border-radius: 20px;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-user-edit me-2"></i>Edit Anggota
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}">Anggota</a></li>
                    <li class="breadcrumb-item active">Edit</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-3">
            <!-- Profile Card -->
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-white">
                    <h6 class="mb-0"><i class="fas fa-id-card me-2"></i>Foto Profil</h6>
                </div>
                <div class="card-body text-center">
                    <div class="mb-3">
                        @if($anggota->foto)
                            <img src="{{ asset('storage/' . $anggota->foto) }}" 
                                 alt="Foto" 
                                 class="preview-image" 
                                 id="preview">
                        @else
                            <img src="{{ asset('images/default-avatar.png') }}" 
                                 alt="Preview" 
                                 class="preview-image" 
                                 id="preview">
                        @endif
                    </div>
                    
                    <div class="mb-3">
                        <label for="foto" class="btn btn-warning btn-sm">
                            <i class="fas fa-camera me-2"></i>Ganti Foto
                        </label>
                        <input type="file" 
                               name="foto" 
                               id="foto" 
                               class="d-none" 
                               accept="image/*"
                               form="editForm"
                               onchange="previewImage(this)">
                    </div>
                    <small class="text-muted">Format: JPG, PNG. Max: 2MB</small>

                    <hr>

                    <div class="text-start">
                        <div class="mb-2">
                            <small class="text-muted">ID Anggota</small>
                            <p class="fw-bold">AG-{{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}</p>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Tanggal Daftar</small>
                            <p class="fw-bold">{{ $anggota->tanggal_daftar->format('d F Y') }}</p>
                        </div>
                        <div class="mb-2">
                            <small class="text-muted">Status</small>
                            <p>
                                @if($anggota->user->is_active ?? true)
                                    <span class="badge bg-success status-badge">
                                        <i class="fas fa-check-circle me-1"></i>Aktif
                                    </span>
                                @else
                                    <span class="badge bg-danger status-badge">
                                        <i class="fas fa-times-circle me-1"></i>Nonaktif
                                    </span>
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('admin.anggota.show', $anggota->id) }}" class="btn btn-info btn-sm w-100 mb-2">
                        <i class="fas fa-eye me-2"></i>Lihat Detail
                    </a>
                    <button type="button" class="btn btn-primary btn-sm w-100 mb-2" onclick="resetPassword()">
                        <i class="fas fa-key me-2"></i>Reset Password
                    </button>
                    <button type="button" class="btn btn-danger btn-sm w-100" onclick="confirmDelete()">
                        <i class="fas fa-trash me-2"></i>Hapus Anggota
                    </button>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            <!-- Edit Form -->
            <div class="card shadow">
                <div class="card-header bg-warning text-white">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Form Edit Anggota</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('admin.anggota.update', $anggota->id) }}" enctype="multipart/form-data" id="editForm">
                        @csrf
                        @method('PUT')

                        <ul class="nav nav-tabs mb-4" id="myTab" role="tablist">
                            <li class="nav-item" role="presentation">
                                <button class="nav-link active" id="account-tab" data-bs-toggle="tab" data-bs-target="#account" type="button" role="tab">
                                    <i class="fas fa-user-circle me-2"></i>Informasi Akun
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="personal-tab" data-bs-toggle="tab" data-bs-target="#personal" type="button" role="tab">
                                    <i class="fas fa-id-card me-2"></i>Data Pribadi
                                </button>
                            </li>
                            <li class="nav-item" role="presentation">
                                <button class="nav-link" id="security-tab" data-bs-toggle="tab" data-bs-target="#security" type="button" role="tab">
                                    <i class="fas fa-lock me-2"></i>Keamanan
                                </button>
                            </li>
                        </ul>

                        <div class="tab-content">
                            <!-- Tab Informasi Akun -->
                            <div class="tab-pane fade show active" id="account" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="name" class="form-label">
                                            Nama Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               id="name" 
                                               class="form-control @error('name') is-invalid @enderror" 
                                               value="{{ old('name', $anggota->user->name) }}" 
                                               required>
                                        @error('name')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="username" class="form-label">
                                            Username <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="username" 
                                               id="username" 
                                               class="form-control @error('username') is-invalid @enderror" 
                                               value="{{ old('username', $anggota->user->username) }}" 
                                               required>
                                        @error('username')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="email" class="form-label">
                                            Email <span class="text-danger">*</span>
                                        </label>
                                        <input type="email" 
                                               name="email" 
                                               id="email" 
                                               class="form-control @error('email') is-invalid @enderror" 
                                               value="{{ old('email', $anggota->user->email) }}" 
                                               required>
                                        @error('email')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="status" class="form-label">
                                            Status Akun
                                        </label>
                                        <select name="status" id="status" class="form-select">
                                            <option value="1" {{ ($anggota->user->is_active ?? true) ? 'selected' : '' }}>Aktif</option>
                                            <option value="0" {{ !($anggota->user->is_active ?? true) ? 'selected' : '' }}>Nonaktif</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Data Pribadi -->
                            <div class="tab-pane fade" id="personal" role="tabpanel">
                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="nik" class="form-label">
                                            NIK <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="nik" 
                                               id="nik" 
                                               class="form-control @error('nik') is-invalid @enderror" 
                                               value="{{ old('nik', $anggota->nik) }}" 
                                               maxlength="16"
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                               required>
                                        @error('nik')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="no_hp" class="form-label">
                                            No. HP <span class="text-danger">*</span>
                                        </label>
                                        <input type="text" 
                                               name="no_hp" 
                                               id="no_hp" 
                                               class="form-control @error('no_hp') is-invalid @enderror" 
                                               value="{{ old('no_hp', $anggota->no_hp) }}" 
                                               oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                               required>
                                        @error('no_hp')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="tempat_lahir" class="form-label">
                                            Tempat Lahir
                                        </label>
                                        <input type="text" 
                                               name="tempat_lahir" 
                                               id="tempat_lahir" 
                                               class="form-control" 
                                               value="{{ old('tempat_lahir', $anggota->tempat_lahir ?? '') }}">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="tanggal_lahir" class="form-label">
                                            Tanggal Lahir
                                        </label>
                                        <input type="date" 
                                               name="tanggal_lahir" 
                                               id="tanggal_lahir" 
                                               class="form-control" 
                                               value="{{ old('tanggal_lahir', $anggota->tanggal_lahir ?? '') }}">
                                    </div>

                                    <div class="col-md-4 mb-3">
                                        <label for="jenis_kelamin" class="form-label">
                                            Jenis Kelamin
                                        </label>
                                        <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                            <option value="">-- Pilih --</option>
                                            <option value="L" {{ (old('jenis_kelamin', $anggota->jenis_kelamin ?? '') == 'L') ? 'selected' : '' }}>Laki-laki</option>
                                            <option value="P" {{ (old('jenis_kelamin', $anggota->jenis_kelamin ?? '') == 'P') ? 'selected' : '' }}>Perempuan</option>
                                        </select>
                                    </div>

                                    <div class="col-md-12 mb-3">
                                        <label for="alamat" class="form-label">
                                            Alamat Lengkap <span class="text-danger">*</span>
                                        </label>
                                        <textarea name="alamat" 
                                                  id="alamat" 
                                                  class="form-control @error('alamat') is-invalid @enderror" 
                                                  rows="3" 
                                                  required>{{ old('alamat', $anggota->alamat) }}</textarea>
                                        @error('alamat')
                                            <span class="text-danger small">{{ $message }}</span>
                                        @enderror
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="pekerjaan" class="form-label">
                                            Pekerjaan
                                        </label>
                                        <input type="text" 
                                               name="pekerjaan" 
                                               id="pekerjaan" 
                                               class="form-control" 
                                               value="{{ old('pekerjaan', $anggota->pekerjaan ?? '') }}">
                                    </div>
                                </div>
                            </div>

                            <!-- Tab Keamanan -->
                            <div class="tab-pane fade" id="security" role="tabpanel">
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle me-2"></i>
                                    Kosongkan password jika tidak ingin mengubah.
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label for="password" class="form-label">
                                            Password Baru
                                        </label>
                                        <input type="password" 
                                               name="password" 
                                               id="password" 
                                               class="form-control" 
                                               placeholder="Minimal 8 karakter">
                                        <small class="text-muted">Minimal 8 karakter</small>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label for="password_confirmation" class="form-label">
                                            Konfirmasi Password Baru
                                        </label>
                                        <input type="password" 
                                               name="password_confirmation" 
                                               id="password_confirmation" 
                                               class="form-control" 
                                               placeholder="Ulangi password baru">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.anggota.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Data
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
            title: 'Reset Password',
            text: "Password akan direset menjadi 'password123'. Lanjutkan?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetPasswordForm').submit();
            }
        })
    }

    // Confirm delete
    function confirmDelete() {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus anggota ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        })
    }
</script>
@endsection