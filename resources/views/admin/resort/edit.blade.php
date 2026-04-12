@extends('layouts.master')

@section('title', 'Edit Resort — ' . $resort->nama_resort)

@section('styles')
<style>
    body { font-family: 'Outfit', 'Inter', sans-serif; background-color:#F5F7FA; }
    .panel-card { border-radius:20px; border:1px solid rgba(139,92,246,0.15); box-shadow:0 10px 30px rgba(0,0,0,0.02); overflow:hidden; background:white; }
    .panel-header { background:rgba(139,92,246,0.04); border-bottom:1px solid rgba(139,92,246,0.1); padding:1.25rem 1.5rem; font-weight:700; color:#1e293b; }
    .form-control, .form-select { border-radius:10px; border:1px solid rgba(139,92,246,0.2); padding:0.7rem 1rem; font-size:0.9rem; }
    .form-control:focus, .form-select:focus { border-color:#8B5CF6; box-shadow:0 0 0 0.25rem rgba(139,92,246,0.2); }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="d-flex align-items-center gap-3 mb-4"
         style="background:linear-gradient(135deg,rgba(139,92,246,0.08),rgba(217,70,239,0.04));border-radius:16px;padding:1.5rem 2rem;border:1px solid rgba(139,92,246,0.15);">
        <div style="width:50px;height:50px;border-radius:14px;background:linear-gradient(135deg,#F59E0B,#F97316);color:white;display:flex;align-items:center;justify-content:center;font-size:1.3rem;box-shadow:0 6px 16px rgba(245,158,11,0.3);">
            <i class="fas fa-edit"></i>
        </div>
        <div>
            <h2 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#1e293b;">Edit Resort</h2>
            <ol class="breadcrumb mb-0 mt-1" style="font-size:0.85rem;">
                <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:#8B5CF6;text-decoration:none;">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="{{ route('admin.resort.index') }}" style="color:#8B5CF6;text-decoration:none;">Resort</a></li>
                <li class="breadcrumb-item active text-muted">{{ $resort->nama_resort }}</li>
            </ol>
        </div>
        <div class="ms-auto">
            <span class="badge" style="background:rgba(109,40,217,0.1);color:#6D28D9;border:1px solid rgba(109,40,217,0.2);padding:6px 14px;border-radius:10px;font-size:0.9rem;font-weight:700;">
                {{ $resort->kode_resort }}
            </span>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">{{ session('error') }}</div>
    @endif

    <!-- Info jumlah anggota -->
    @php $totalAnggota = $resort->anggotas()->count(); @endphp
    @if($totalAnggota > 0)
    <div class="alert border-0 mb-4 d-flex align-items-center gap-3" style="background:rgba(109,40,217,0.06);border-radius:12px;border-left:4px solid #8B5CF6 !important;">
        <i class="fas fa-users" style="color:#6D28D9;font-size:1.2rem;"></i>
        <div>
            Resort ini saat ini memiliki <strong>{{ $totalAnggota }} anggota</strong> terdaftar.
            <a href="{{ route('admin.anggota.index', ['resort_id' => $resort->id]) }}" class="ms-2 fw-bold text-decoration-none" style="color:#6D28D9;">Lihat daftar →</a>
        </div>
    </div>
    @endif

    <div class="card panel-card">
        <div class="card-header panel-header d-flex align-items-center gap-2">
            <i class="fas fa-edit" style="color:#8B5CF6;"></i> Edit Data Resort
        </div>
        <div class="card-body p-4 p-md-5">
            <form method="POST" action="{{ route('admin.resort.update', $resort->id) }}" id="formResort">
                @csrf @method('PUT')

                <div class="row g-4">
                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="nama_resort" class="form-label fw-bold">Nama Resort <span class="text-danger">*</span></label>
                            <div class="position-relative">
                                <i class="fas fa-map-marker-alt position-absolute" style="top:50%;left:14px;transform:translateY(-50%);color:#8B5CF6;"></i>
                                <input type="text" name="nama_resort" id="nama_resort"
                                       class="form-control @error('nama_resort') is-invalid @enderror"
                                       style="padding-left:40px;"
                                       value="{{ old('nama_resort', $resort->nama_resort) }}" required>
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
                                       value="{{ old('kode_resort', $resort->kode_resort) }}" required
                                       oninput="this.value=this.value.toUpperCase()">
                            </div>
                            @error('kode_resort') <span class="text-danger small d-block">{{ $message }}</span> @enderror
                        </div>

                        <div class="mb-4">
                            <label for="wilayah" class="form-label fw-bold">Wilayah / Area</label>
                            <div class="position-relative">
                                <i class="fas fa-globe-asia position-absolute" style="top:50%;left:14px;transform:translateY(-50%);color:#8B5CF6;"></i>
                                <input type="text" name="wilayah" id="wilayah"
                                       class="form-control"
                                       style="padding-left:40px;"
                                       value="{{ old('wilayah', $resort->wilayah) }}">
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="mb-4">
                            <label for="keterangan" class="form-label fw-bold">Keterangan</label>
                            <textarea name="keterangan" id="keterangan" class="form-control" rows="4">{{ old('keterangan', $resort->keterangan) }}</textarea>
                        </div>

                        <div class="mb-4">
                            <label class="form-label fw-bold">Status Resort</label>
                            <div class="d-flex gap-4 mt-2">
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_active" id="statusAktif" value="1"
                                           {{ old('is_active', $resort->is_active ? '1' : '0') == '1' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-success" for="statusAktif">
                                        <i class="fas fa-check-circle me-1"></i> Aktif
                                    </label>
                                </div>
                                <div class="form-check form-check-inline">
                                    <input class="form-check-input" type="radio" name="is_active" id="statusNonaktif" value="0"
                                           {{ old('is_active', $resort->is_active ? '1' : '0') == '0' ? 'checked' : '' }}>
                                    <label class="form-check-label fw-semibold text-danger" for="statusNonaktif">
                                        <i class="fas fa-ban me-1"></i> Nonaktif
                                    </label>
                                </div>
                            </div>
                            <small class="text-muted">Resort nonaktif tidak muncul di pilihan pendaftaran anggota baru.</small>
                        </div>

                        <!-- Preview -->
                        <div style="background:rgba(109,40,217,0.04);border:1px solid rgba(109,40,217,0.12);border-radius:14px;padding:1.2rem;">
                            <div class="text-muted mb-2" style="font-size:0.8rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Pratinjau</div>
                            <div class="d-flex align-items-center gap-3">
                                <div style="width:44px;height:44px;border-radius:12px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div>
                                    <div id="prevNama" class="fw-bold" style="color:#1e293b;">{{ $resort->nama_resort }}</div>
                                    <div style="font-size:0.78rem;color:#64748b;">
                                        <span id="prevKode" class="me-2" style="font-weight:700;color:#6D28D9;">{{ $resort->kode_resort }}</span>
                                        <span id="prevWilayah">{{ $resort->wilayah ? '· ' . $resort->wilayah : '' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <hr style="border-color:rgba(139,92,246,0.1);margin:2rem 0;">

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.resort.index') }}" class="btn" style="background:rgba(100,116,139,0.1);color:#64748b;padding:0.7rem 1.5rem;border-radius:12px;font-weight:600;">
                        <i class="fas fa-arrow-left me-2"></i> Kembali
                    </a>
                    <button type="submit" class="btn" style="background:linear-gradient(135deg,#F59E0B,#F97316);color:white;padding:0.7rem 2rem;border-radius:12px;font-weight:600;box-shadow:0 4px 15px rgba(245,158,11,0.3);">
                        <i class="fas fa-save me-2"></i> Perbarui Resort
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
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