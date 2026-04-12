@extends('layouts.master')

@section('title', 'Tambah Anggota Baru')

@section('styles')
<style>
    body { font-family: 'Outfit', 'Inter', sans-serif; background-color: #F5F7FA; }

    .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(139,92,246,0.15);
        box-shadow: 0 10px 30px rgba(0,0,0,0.02);
        overflow: hidden;
        background: white;
    }
    .panel-header {
        background: rgba(139,92,246,0.04);
        border-bottom: 1px solid rgba(139,92,246,0.1);
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }
    .section-divider {
        font-size: 0.75rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 1.5px;
        color: #8B5CF6;
        padding: 0.5rem 0;
        border-bottom: 2px solid rgba(139,92,246,0.12);
        margin-bottom: 1.25rem;
    }
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid rgba(139,92,246,0.2);
        padding: 0.7rem 1rem;
        font-size: 0.9rem;
        transition: border-color 0.2s, box-shadow 0.2s;
    }
    .form-control:focus, .form-select:focus {
        border-color: #8B5CF6;
        box-shadow: 0 0 0 0.25rem rgba(139,92,246,0.15);
    }
    .form-control.is-invalid, .form-select.is-invalid {
        border-color: #dc3545;
    }
    .input-icon-wrap { position: relative; }
    .input-icon-wrap .icon {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        color: #8B5CF6;
        pointer-events: none;
    }
    .input-icon-wrap .form-control,
    .input-icon-wrap .form-select { padding-left: 40px; }

    .avatar-preview {
        width: 110px; height: 110px;
        border-radius: 16px;
        object-fit: cover;
        border: 3px solid rgba(139,92,246,0.25);
        background: #f8f5ff;
    }
    .resort-info-badge {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: rgba(109,40,217,0.07);
        color: #6D28D9;
        border: 1px solid rgba(109,40,217,0.18);
        padding: 5px 12px;
        border-radius: 8px;
        font-size: 0.8rem;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    {{-- ===== HEADER ===== --}}
    <div class="d-flex align-items-center gap-3 mb-4"
         style="background:linear-gradient(135deg,rgba(139,92,246,0.08),rgba(217,70,239,0.04));border-radius:16px;padding:1.5rem 2rem;border:1px solid rgba(139,92,246,0.15);">
        <div style="width:50px;height:50px;border-radius:14px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);color:white;display:flex;align-items:center;justify-content:center;font-size:1.3rem;box-shadow:0 6px 16px rgba(109,40,217,0.35);">
            <i class="fas fa-user-plus"></i>
        </div>
        <div>
            <h2 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#1e293b;">Tambah Anggota Baru</h2>
            <ol class="breadcrumb mb-0 mt-1" style="font-size:0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:#8B5CF6;text-decoration:none;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}" style="color:#8B5CF6;text-decoration:none;">Anggota</a></li>
                <li class="breadcrumb-item active text-muted">Tambah Baru</li>
            </ol>
        </div>
    </div>

    {{-- ===== FORM ===== --}}
    <form method="POST" action="{{ route('admin.anggota.store') }}" enctype="multipart/form-data" id="formAnggota">
        @csrf

        {{-- ===== SEKSI 1: AKUN ===== --}}
        <div class="card panel-card mb-4">
            <div class="card-header panel-header d-flex align-items-center gap-2">
                <i class="fas fa-key" style="color:#8B5CF6;"></i> Data Akun Login
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="row g-4">
                    <div class="col-md-6">
                        <label class="form-label fw-bold">Nama Lengkap <span class="text-danger">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="icon fas fa-user"></i>
                            <input type="text" name="name" class="form-control @error('name') is-invalid @enderror"
                                   value="{{ old('name') }}" placeholder="Nama lengkap anggota" required>
                        </div>
                        @error('name') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Username <span class="text-danger">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="icon fas fa-at"></i>
                            <input type="text" name="username" class="form-control @error('username') is-invalid @enderror"
                                   value="{{ old('username') }}" placeholder="username unik" required>
                        </div>
                        @error('username') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold">Email <span class="text-danger">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="icon fas fa-envelope"></i>
                            <input type="email" name="email" class="form-control @error('email') is-invalid @enderror"
                                   value="{{ old('email') }}" placeholder="email@domain.com" required>
                        </div>
                        @error('email') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Password <span class="text-danger">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="icon fas fa-lock"></i>
                            <input type="password" name="password" id="password"
                                   class="form-control @error('password') is-invalid @enderror"
                                   placeholder="Min. 8 karakter" required>
                        </div>
                        @error('password') <span class="text-danger small">{{ $message }}</span> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label fw-bold">Konfirmasi Password <span class="text-danger">*</span></label>
                        <div class="input-icon-wrap">
                            <i class="icon fas fa-lock"></i>
                            <input type="password" name="password_confirmation"
                                   class="form-control" placeholder="Ulangi password" required>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== SEKSI 2: DATA PRIBADI + FOTO ===== --}}
        <div class="card panel-card mb-4">
            <div class="card-header panel-header d-flex align-items-center gap-2">
                <i class="fas fa-id-card" style="color:#8B5CF6;"></i> Data Pribadi
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="row g-4">

                    {{-- Kolom kiri --}}
                    <div class="col-md-8">
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-bold">NIK <span class="text-danger">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="icon fas fa-fingerprint"></i>
                                    <input type="text" name="nik" class="form-control @error('nik') is-invalid @enderror"
                                           value="{{ old('nik') }}" placeholder="16 digit NIK" maxlength="20" required>
                                </div>
                                @error('nik') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Jenis Kelamin</label>
                                <div class="input-icon-wrap">
                                    <i class="icon fas fa-venus-mars"></i>
                                    <select name="jenis_kelamin" class="form-select @error('jenis_kelamin') is-invalid @enderror">
                                        <option value="">-- Pilih --</option>
                                        <option value="L" {{ old('jenis_kelamin') == 'L' ? 'selected' : '' }}>Laki-laki</option>
                                        <option value="P" {{ old('jenis_kelamin') == 'P' ? 'selected' : '' }}>Perempuan</option>
                                    </select>
                                </div>
                                @error('jenis_kelamin') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tempat Lahir</label>
                                <div class="input-icon-wrap">
                                    <i class="icon fas fa-map-pin"></i>
                                    <input type="text" name="tempat_lahir" class="form-control @error('tempat_lahir') is-invalid @enderror"
                                           value="{{ old('tempat_lahir') }}" placeholder="Kota kelahiran">
                                </div>
                                @error('tempat_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Tanggal Lahir</label>
                                <div class="input-icon-wrap">
                                    <i class="icon fas fa-calendar-alt"></i>
                                    <input type="date" name="tanggal_lahir" class="form-control @error('tanggal_lahir') is-invalid @enderror"
                                           value="{{ old('tanggal_lahir') }}">
                                </div>
                                @error('tanggal_lahir') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">No. HP <span class="text-danger">*</span></label>
                                <div class="input-icon-wrap">
                                    <i class="icon fas fa-phone"></i>
                                    <input type="text" name="no_hp" class="form-control @error('no_hp') is-invalid @enderror"
                                           value="{{ old('no_hp') }}" placeholder="08xxxxxxxxxx" maxlength="15" required>
                                </div>
                                @error('no_hp') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-bold">Pekerjaan Saat Ini</label>
                                <div class="input-icon-wrap">
                                    <i class="icon fas fa-briefcase"></i>
                                    <input type="text" name="pekerjaan" class="form-control @error('pekerjaan') is-invalid @enderror"
                                           value="{{ old('pekerjaan') }}" placeholder="Misal: PNS, Swasta, dll">
                                </div>
                                @error('pekerjaan') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-12">
                                <label class="form-label fw-bold">Alamat Lengkap <span class="text-danger">*</span></label>
                                <textarea name="alamat" rows="3"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          placeholder="Alamat lengkap anggota" required>{{ old('alamat') }}</textarea>
                                @error('alamat') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>
                    </div>

                    {{-- Kolom kanan: foto --}}
                    <div class="col-md-4">
                        <label class="form-label fw-bold">Foto Anggota</label>
                        <div class="d-flex flex-column align-items-center gap-3 mt-1">
                            <img id="fotoPreview" src="{{ asset('images/default-avatar.png') }}"
                                 class="avatar-preview" alt="Preview Foto">
                            <label for="foto" class="btn btn-sm w-100"
                                   style="background:rgba(139,92,246,0.1);color:#6D28D9;border:1px dashed rgba(139,92,246,0.4);border-radius:10px;font-weight:600;cursor:pointer;">
                                <i class="fas fa-camera me-1"></i> Pilih Foto
                            </label>
                            <input type="file" name="foto" id="foto" accept="image/*" class="d-none"
                                   onchange="previewFoto(this)">
                            <small class="text-muted text-center">JPG/PNG, maks. 2MB</small>
                        </div>
                        @error('foto') <span class="text-danger small d-block text-center mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== SEKSI 3: RESORT ===== --}}
        <div class="card panel-card mb-4">
            <div class="card-header panel-header d-flex align-items-center gap-2">
                <i class="fas fa-map-marker-alt" style="color:#8B5CF6;"></i> Penempatan Resort
            </div>
            <div class="card-body p-4 p-md-5">
                <div class="row g-4 align-items-start">
                    <div class="col-md-6">
                        <label for="resort_id" class="form-label fw-bold">
                            Resort Koperasi <span class="text-danger">*</span>
                        </label>
                        <div class="input-icon-wrap">
                            <i class="icon fas fa-map-marker-alt"></i>
                            <select name="resort_id" id="resort_id"
                                    class="form-select @error('resort_id') is-invalid @enderror"
                                    onchange="updateResortInfo(this)" required>
                                <option value="">-- Pilih Resort Penempatan --</option>
                                @foreach($resorts as $resort)
                                    <option value="{{ $resort->id }}"
                                            {{ old('resort_id') == $resort->id ? 'selected' : '' }}
                                            data-wilayah="{{ $resort->wilayah }}"
                                            data-kode="{{ $resort->kode_resort }}">
                                        {{ $resort->nama_resort }} &mdash; {{ $resort->kode_resort }}
                                        @if($resort->wilayah) ({{ $resort->wilayah }}) @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        @error('resort_id')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6">
                        {{-- Info resort yang dipilih --}}
                        <div id="resortInfoBox" style="display:none; margin-top:1.9rem;">
                            <div class="d-flex align-items-center gap-3 p-3"
                                 style="background:rgba(109,40,217,0.05);border:1px solid rgba(109,40,217,0.15);border-radius:12px;">
                                <div style="width:42px;height:42px;border-radius:10px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;flex-shrink:0;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div id="resortInfoNama" class="fw-bold" style="color:#1e293b; font-size:0.95rem;"></div>
                                    <div style="font-size:0.78rem;color:#64748b;">
                                        <span id="resortInfoKode" class="me-2" style="font-weight:700;color:#6D28D9;"></span>
                                        <span id="resortInfoWilayah"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Jika tidak ada resort aktif --}}
                        @if($resorts->isEmpty())
                        <div class="alert border-0 mt-3"
                             style="background:rgba(220,53,69,0.07);border-radius:12px;border-left:4px solid #dc3545 !important;">
                            <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                            Belum ada resort aktif.
                            <a href="{{ route('admin.resort.create') }}" class="fw-bold text-decoration-none" style="color:#dc3545;">
                                Tambah resort baru →
                            </a>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- ===== TOMBOL ===== --}}
        <div class="d-flex justify-content-between">
            <a href="{{ route('admin.anggota.index') }}"
               class="btn" style="background:rgba(100,116,139,0.1);color:#64748b;padding:0.75rem 1.75rem;border-radius:12px;font-weight:600;">
                <i class="fas fa-arrow-left me-2"></i> Kembali
            </a>
            <button type="submit"
                    class="btn" style="background:linear-gradient(135deg,#6D28D9,#8B5CF6);color:white;padding:0.75rem 2.5rem;border-radius:12px;font-weight:600;box-shadow:0 4px 15px rgba(109,40,217,0.3);">
                <i class="fas fa-save me-2"></i> Simpan Anggota
            </button>
        </div>

    </form>
</div>
@endsection

@section('scripts')
<script>
    // Preview foto
    function previewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = e => document.getElementById('fotoPreview').src = e.target.result;
            reader.readAsDataURL(input.files[0]);
        }
    }

    // Update info resort
    function updateResortInfo(select) {
        const opt   = select.options[select.selectedIndex];
        const box   = document.getElementById('resortInfoBox');

        if (!select.value) {
            box.style.display = 'none';
            return;
        }

        document.getElementById('resortInfoNama').textContent    = opt.text.split('—')[0].trim();
        document.getElementById('resortInfoKode').textContent    = opt.dataset.kode ?? '';
        document.getElementById('resortInfoWilayah').textContent = opt.dataset.wilayah ? '· ' + opt.dataset.wilayah : '';
        box.style.display = 'block';
    }

    // Trigger saat halaman load jika ada old value
    document.addEventListener('DOMContentLoaded', () => {
        const sel = document.getElementById('resort_id');
        if (sel && sel.value) updateResortInfo(sel);
    });
</script>
@endsection