@extends('layouts.master')

@section('title', 'Manajemen Resort')

@section('styles')
<style>
    body { font-family: 'Outfit', 'Inter', sans-serif; background-color:#F5F7FA; }
    .stats-card {
        border-radius: 16px; border: none;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        background: white; transition: transform 0.2s;
    }
    .stats-card:hover { transform: translateY(-4px); }
    .resort-row { transition: all 0.2s; cursor: default; }
    .resort-row:hover { background: #faf5ff; }
    .badge-resort {
        background: rgba(109,40,217,0.1);
        color: #6D28D9;
        border: 1px solid rgba(109,40,217,0.2);
        padding: 4px 10px; border-radius: 8px;
        font-size: 0.78rem; font-weight: 700;
    }
    .badge-aktif { background: rgba(39,174,96,0.1); color:#27ae60; border:1px solid rgba(39,174,96,0.2); padding:4px 10px; border-radius:8px; font-size:0.78rem; font-weight:700; }
    .badge-nonaktif { background: rgba(220,53,69,0.1); color:#dc3545; border:1px solid rgba(220,53,69,0.2); padding:4px 10px; border-radius:8px; font-size:0.78rem; font-weight:700; }
    .table-modern th { background:#f8fafc; color:#64748b; font-weight:600; font-size:0.8rem; text-transform:uppercase; border-bottom:2px solid #e2e8f0; }
    .table-modern td { vertical-align:middle; border-bottom:1px solid #f1f5f9; padding:13px 16px; }
    .btn-action { margin:0 2px; transition:all 0.2s; border-radius:8px; }
    .btn-action:hover { transform:translateY(-2px) scale(1.05); box-shadow:0 4px 10px rgba(0,0,0,0.12); }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="mb-1" style="font-weight:700; color:#1e293b; font-family:'Outfit',sans-serif;">
                <i class="fas fa-map-marker-alt me-2" style="color:#8B5CF6;"></i>Manajemen Resort
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:0.85rem; font-weight:500;">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active text-muted">Daftar Resort</li>
                </ol>
            </nav>
        </div>
        <a href="{{ route('admin.resort.create') }}" class="btn btn-primary shadow-sm" style="border-radius:10px; font-weight:600;">
            <i class="fas fa-plus me-2"></i>Tambah Resort Baru
        </a>
    </div>

    {{-- Flash Messages --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3" style="background:#EEF9F2; color:#1E7C3A;">
            <i class="fas fa-check-circle fs-5"></i>
            <div style="font-weight:500;">{{ session('success') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3">
            <i class="fas fa-exclamation-triangle fs-5"></i>
            <div style="font-weight:500;">{{ session('error') }}</div>
            <button type="button" class="btn-close ms-auto" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Statistik -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stats-card p-3 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);display:flex;align-items:center;justify-content:center;color:white;font-size:20px;">
                    <i class="fas fa-map"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Total Resort</div>
                    <div class="h4 mb-0 fw-bold" style="color:#1e293b;">{{ $resorts->total() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card p-3 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#11998e,#38ef7d);display:flex;align-items:center;justify-content:center;color:white;font-size:20px;">
                    <i class="fas fa-check-circle"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Resort Aktif</div>
                    <div class="h4 mb-0 fw-bold" style="color:#1e293b;">{{ $resorts->getCollection()->where('is_active', true)->count() }}</div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stats-card p-3 d-flex align-items-center gap-3">
                <div style="width:48px;height:48px;border-radius:12px;background:linear-gradient(135deg,#f2994a,#f2c94c);display:flex;align-items:center;justify-content:center;color:white;font-size:20px;">
                    <i class="fas fa-users"></i>
                </div>
                <div>
                    <div class="text-muted" style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1px;">Total Anggota Terdaftar</div>
                    <div class="h4 mb-0 fw-bold" style="color:#1e293b;">{{ $resorts->getCollection()->sum('anggotas_count') }}</div>
                </div>
            </div>
        </div>
    </div>

    <!-- Search -->
    <div class="mb-3">
        <form method="GET" action="{{ route('admin.resort.index') }}" class="d-flex gap-2">
            <div class="input-group" style="width:300px; border-radius:10px; overflow:hidden;">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0" placeholder="Cari resort..." value="{{ request('search') }}">
            </div>
            <button type="submit" class="btn btn-secondary shadow-sm" style="border-radius:10px; font-weight:600;">Cari</button>
            @if(request('search'))
                <a href="{{ route('admin.resort.index') }}" class="btn btn-light shadow-sm" style="border-radius:10px;"><i class="fas fa-times"></i></a>
            @endif
        </form>
    </div>

    <!-- Tabel -->
    <div class="card shadow-sm border-0" style="border-radius:16px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover w-100 mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Kode Resort</th>
                            <th>Nama Resort</th>
                            <th>Wilayah</th>
                            <th>Jumlah Anggota</th>
                            <th>Total Pinjaman</th>
                            <th>Sisa Pembayaran</th>
                            <th>Status</th>
                            <th>Keterangan</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($resorts as $resort)
                        <tr class="resort-row">
                            <td class="ps-4">
                                <span class="badge-resort">{{ $resort->kode_resort }}</span>
                            </td>
                            <td>
                                <div style="font-weight:700; color:#1e293b;">{{ $resort->nama_resort }}</div>
                            </td>
                            <td>
                                @if($resort->wilayah)
                                    <span style="font-size:0.85rem; color:#475569;"><i class="fas fa-globe-asia me-1 text-muted"></i>{{ $resort->wilayah }}</span>
                                @else
                                    <span class="text-muted" style="font-size:0.85rem;">—</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('admin.anggota.index', ['resort_id' => $resort->id]) }}"
                                   class="text-decoration-none fw-bold" style="color:#6D28D9;">
                                    <i class="fas fa-users me-1"></i>{{ $resort->anggotas_count }} anggota
                                </a>
                            </td>
                            <td>
                                <div class="fw-bold text-dark">Rp {{ number_format($resort->pinjamans_sum_jumlah ?? 0, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #d946ef;">Rp {{ number_format($resort->pinjamans_sum_sisa_pinjaman ?? 0, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                @if($resort->is_active)
                                    <span class="badge-aktif"><i class="fas fa-check-circle me-1"></i>Aktif</span>
                                @else
                                    <span class="badge-nonaktif"><i class="fas fa-ban me-1"></i>Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <span style="font-size:0.83rem; color:#64748b;">{{ $resort->keterangan ?? '—' }}</span>
                            </td>
                            <td class="text-center pe-4">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.resort.edit', $resort->id) }}"
                                       class="btn btn-light btn-sm btn-action border shadow-sm text-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.resort.destroy', $resort->id) }}" method="POST" style="display:inline-block;"
                                          onsubmit="return confirm('Yakin hapus resort {{ addslashes($resort->nama_resort) }}? Resort yang masih memiliki anggota tidak bisa dihapus.')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="btn btn-light btn-sm btn-action border shadow-sm text-danger" title="Hapus">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="9" class="text-center py-5">
                                <div style="width:70px;height:70px;border-radius:20px;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 1.5rem;">
                                    <i class="fas fa-map-marker-slash fa-2x text-muted"></i>
                                </div>
                                <h5 class="text-muted fw-bold">Belum ada data resort</h5>
                                <a href="{{ route('admin.resort.create') }}" class="btn btn-primary mt-2 shadow-sm" style="border-radius:10px; font-weight:600;">
                                    <i class="fas fa-plus me-2"></i>Tambah Resort Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light" style="border-radius:0 0 16px 16px;">
                <div class="text-muted" style="font-size:0.85rem; font-weight:500;">
                    Menampilkan {{ $resorts->firstItem() ?? 0 }} - {{ $resorts->lastItem() ?? 0 }} dari {{ $resorts->total() }} resort
                </div>
                <div>{{ $resorts->appends(request()->query())->links() }}</div>
            </div>
        </div>
    </div>
</div>
@endsection