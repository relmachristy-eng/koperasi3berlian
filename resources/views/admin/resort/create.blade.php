@extends('layouts.master')

@section('title', 'Tambah Resort Baru')

@section('styles')
<style>
    body { font-family: 'Outfit', 'Inter', sans-serif; background-color:#F5F7FA; }
    .panel-card { border-radius:20px; border:1px solid rgba(139,92,246,0.15); box-shadow:0 10px 30px rgba(0,0,0,0.02); overflow:hidden; background:white; }
    .panel-header { background:rgba(139,92,246,0.04); border-bottom:1px solid rgba(139,92,246,0.1); padding:1.25rem 1.5rem; font-weight:700; color:#1e293b; }
    .form-control, .form-select { border-radius:10px; border:1px solid rgba(139,92,246,0.2); padding:0.7rem 1rem; font-size:0.9rem; }
    .form-control:focus, .form-select:focus { border-color:#8B5CF6; box-shadow:0 0 0 0.25rem rgba(139,92,246,0.2); }
    .form-check-input:checked { background-color:#8B5CF6; border-color:#8B5CF6; }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4"
         style="background:linear-gradient(135deg,rgba(139,92,246,0.08),rgba(217,70,239,0.04));border-radius:16px;padding:1.5rem 2rem;border:1px solid rgba(139,92,246,0.15);">
        <div style="width:50px;height:50px;border-radius:14px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);color:white;display:flex;align-items:center;justify-content:center;font-size:1.3rem;box-shadow:0 6px 16px rgba(109,40,217,0.35);">
            <i class="fas fa-map-marker-alt"></i>
        </div>
        <div>
            <h2 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#1e293b;">Tambah Resort Baru</h2>
            <ol class="breadcrumb mb-0 mt-1" style="font-size:0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:#8B5CF6;text-decoration:none;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.resort.index') }}" style="color:#8B5CF6;text-decoration:none;">Resort</a></li>
                <li class="breadcrumb-item active text-muted">Tambah Baru</li>
            </ol>
        </div>
    </div>

    <div class="card panel-card">
        <div class="card-header panel-header d-flex align-items-center gap-2">
            <i class="fas fa-edit" style="color:#8B5CF6;"></i> Formulir Data Resort
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('admin.resort.store') }}" id="formResort">
                @csrf

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="nama_resort" class="form-label fw-bold">Nama Resort <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-map-marker-alt position-absolute" style="top:50%;left:14px;transform:translateY(-50%);color:#8B5CF6;"></i>
                                <input type="text" name="nama_resort" id="nama_resort"
                                       class="form-control @error('nama_resort') is-invalid @enderror"
                                       style="padding-left:40px;"
                                       value="{{ old('nama_resort') }}" placeholder="Contoh: Resort Pusat" required>
                            </div>
                            @error('nama_resort') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="kode_resort" class="form-label fw-bold">Kode Resort <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-hashtag position-absolute" style="top:50%;left:14px;transform:translateY(-50%);color:#8B5CF6;"></i>
                                <input type="text" name="kode_resort" id="kode_resort"
                                       class="form-control @error('kode_resort') is-invalid @enderror"
                                       style="padding-left:40px;text-transform:uppercase;letter-spacing:1px;"
                                       value="{{ old('kode_resort') }}" placeholder="Contoh: RST-001" required
                                       oninput="this.value=this.value.toUpperCase()">
                            </div>
                            <small class="text-muted">Kode unik resort, huruf kapital otomatis.</small>
                            @error('kode_resort') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="wilayah" class="form-label fw-bold">Wilayah / Area</label>
                            <div class="position-relative">
                                <i class="fas fa-globe-asia position-absolute" style="top:50%;left:14px;transform:translateY(-50%);color:#8B5CF6;"></i>
                                <input type="text" name="wilayah" id="wilayah"
                                       class="form-control @error('wilayah') is-invalid @enderror"
                                       style="padding-left:40px;"
                                       value="{{ old('wilayah') }}" placeholder="Contoh: Maluku Tengah">
                            </div>
                            @error('wilayah') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" id="keterangan"
                                      class="form-control @error('keterangan') is-invalid @enderror"
                                      rows="4" placeholder="Catatan tambahan tentang resort ini...">{{ old('keterangan') }}</textarea>
                            @error('keterangan') <span class="text-danger small">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Status Resort</label>
                            <div class="d-flex gap-4 mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_active" id="statusAktif" value="1"
                                           {{ old('is_active', '1') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-success" for="statusAktif">
                                        <i class="fas fa-check-circle me-1"></i> Aktif
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_active" id="statusNonaktif" value="0"
                                           {{ old('is_active') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-danger" for="statusNonaktif">
                                        <i class="fas fa-ban me-1"></i> Nonaktif
                                    </label>
                                </div>
                            </div>
                            <small class="text-muted">Resort nonaktif tidak akan muncul di pilihan pendaftaran anggota.</small>
                        </div>

                        <!-- Preview Card -->
                        <div style="background:rgba(109,40,217,0.04);border:1px solid rgba(109,40,217,0.12);border-radius:14px;padding:1.2rem;">
                            <div class="text-muted mb-2" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Pratinjau</div>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div id="prevNama" class="fw-bold" style="color:#1e293b; font-size:1rem;">—</div>
                                    <div style="font-size:0.78rem; color:#64748b;">
                                        <span id="prevKode" class="me-2" style="font-weight:700;color:#6D28D9;">—</span>
                                        <span id="prevWilayah"></span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr style="border-color:rgba(139,92,246,0.1); margin:2rem 0;">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.resort.index') }}" class="btn" style="background:rgba(100,116,139,0.1);color:#64748b;padding:0.7rem 1.5rem;border-radius:12px;font-weight:600;">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <button type="submit" class="btn" style="background:linear-gradient(135deg,#6D28D9,#8B5CF6);color:white;padding:0.7rem 2rem;border-radius:12px;font-weight:600;box-shadow:0 4px 15px rgba(109,40,217,0.3);">
                        <i class="fas fa-save me-2"></i> Simpan Resort
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Live preview
    function updatePreview() {
        document.getElementById('prevNama').textContent = document.getElementById('nama_resort').value || '—';
        document.getElementById('prevKode').textContent = document.getElementById('kode_resort').value || '—';
        var w = document.getElementById('wilayah').value;
        document.getElementById('prevWilayah').textContent = w ? '· ' + w : '';
    }
    ['nama_resort', 'kode_resort', 'wilayah'].forEach(id => {
        document.getElementById(id).addEventListener('input', updatePreview);
    });
</script>
@endsection