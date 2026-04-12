@extends('layouts.master')

@section('title', 'Manajemen Anggota')

@section('styles')
<style>
    /* Modern Premium Resets */
    body { font-family: 'Outfit', 'Inter', sans-serif; background-color:#F5F7FA; }
    .card-header-modern {
        background: linear-gradient(135deg, #6D28D9 0%, #8B5CF6 100%);
        color: white;
        border-radius: 12px 12px 0 0 !important;
        border: none;
    }
    .btn-action {
        margin: 0 2px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 8px;
    }
    .btn-action:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
    }
    .member-card {
        transition: all 0.2s;
        border-left: 4px solid transparent;
        cursor: pointer;
        background: white;
    }
    .member-card:hover {
        transform: translateX(4px);
        border-left-color: #8B5CF6;
        background-color: #f8fafc;
        box-shadow: 0 2px 15px rgba(0,0,0,0.04);
    }
    .stats-card {
        border-radius: 16px;
        border: none;
        box-shadow: 0 8px 24px rgba(0,0,0,0.04);
        background: white;
        transition: transform 0.2s;
    }
    .stats-card:hover { transform: translateY(-4px); }
    .stats-icon {
        width: 48px;
        height: 48px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 20px;
    }
    .avatar-circle {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        background: linear-gradient(135deg, #6D28D9 0%, #8B5CF6 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 16px;
        border: 2px solid white;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .badge-modern { padding: 5px 10px; border-radius: 6px; font-weight: 600; font-size:0.75rem; letter-spacing:0.02em; }
    .table-modern th { background: #f8fafc; color:#64748b; font-weight:600; font-size:0.8rem; text-transform:uppercase; border-bottom:2px solid #e2e8f0; }
    .table-modern td { vertical-align: middle; border-bottom: 1px solid #f1f5f9; padding: 12px 16px; }
    
    /* Gagal Bayar Badge */
    .status-bermasalah {
        background: rgba(220, 53, 69, 0.1);
        color: #dc3545;
        border: 1px solid rgba(220, 53, 69, 0.2);
    }
    .status-baik {
        background: rgba(39, 174, 96, 0.1);
        color: #27ae60;
        border: 1px solid rgba(39, 174, 96, 0.2);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="mb-1" style="font-weight:700; color:#1e293b; font-family:'Outfit', sans-serif;">
                <i class="fas fa-users-cog me-2" style="color:#8B5CF6;"></i>Manajemen Anggota
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:0.85rem; font-weight:500;">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none">Dashboard</a></li>
                    <li class="breadcrumb-item active text-muted">Daftar Anggota Koperasi</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary shadow-sm" style="border-radius:10px; font-weight:600;">
                <i class="fas fa-user-plus me-2"></i>Tambah Anggota Baru
            </a>
        </div>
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

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #6D28D9, #8B5CF6);">
                        <i class="fas fa-users"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Total Anggota</div>
                        <div class="h4 mb-0 font-weight-bold" style="color:#1e293b;">{{ $totalAnggota ?? $anggotas->total() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #11998e, #38ef7d);">
                        <i class="fas fa-user-check"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Anggota Aktif</div>
                        <div class="h4 mb-0 font-weight-bold" style="color:#1e293b;">{{ $anggotaAktif ?? $anggotas->count() }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #ff9966, #ff5e62);">
                        <i class="fas fa-piggy-bank"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Total Simpanan</div>
                        <div class="h5 mb-0 font-weight-bold" style="color:#1e293b;">
                            Rp {{ number_format($totalSimpanan ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #F2994A, #F2C94C);">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Total Pinjaman</div>
                        <div class="h5 mb-0 font-weight-bold" style="color:#1e293b;">
                            Rp {{ number_format($totalPinjaman ?? 0, 0, ',', '.') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Tombol Lain -->
    <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
        <form method="GET" action="{{ route('admin.anggota.index') }}" class="d-flex gap-2">
            <div class="input-group drop-shadow-sm" style="width: 300px; border-radius:10px; overflow:hidden;">
                <span class="input-group-text bg-white border-end-0 text-muted"><i class="fas fa-search"></i></span>
                <input type="text" name="search" class="form-control border-start-0 ps-0" placeholder="Cari nama, NIK..." value="{{ request('search') }}">
            </div>
            <button class="btn btn-secondary shadow-sm" type="submit" style="border-radius:10px; font-weight:600;">Cari</button>
            @if(request('search'))
            <a href="{{ route('admin.anggota.index') }}" class="btn btn-light shadow-sm" style="border-radius:10px;"><i class="fas fa-times"></i></a>
            @endif
        </form>

        <div class="d-flex gap-2">
            <button type="button" class="btn btn-success shadow-sm" data-bs-toggle="modal" data-bs-target="#importModal" style="border-radius:10px; font-weight:600;">
                <i class="fas fa-file-import me-2"></i>Import Excel
            </button>
            <div class="dropdown">
                <button class="btn btn-outline-primary shadow-sm dropdown-toggle" type="button" data-bs-toggle="dropdown" style="border-radius:10px; font-weight:600;">
                    <i class="fas fa-download me-2"></i>Export Data
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportPDF()"><i class="fas fa-file-pdf me-2 text-danger"></i>PDF</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportExcel()"><i class="fas fa-file-excel me-2 text-success"></i>Excel</a></li>
                </ul>
            </div>
        </div>
    </div>

    <!-- Tabel Anggota -->
    <div class="card shadow-sm border-0" style="border-radius:16px;">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern table-hover w-100 mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Anggota</th>
                            <th>Kontak</th>
                            <th>Tgl Daftar</th>
                            <th>Total Pinjaman</th>
                            <th>Sisa Pembayaran</th>
                            <th>Status Keanggotaan</th>
                            <th>Status Pembayaran</th>
                            <th class="text-center pe-4">Aksi Konfigurasi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $index => $anggota)
                        <tr class="member-card" data-href="{{ route('admin.anggota.show', $anggota->id) }}">
                            <td class="ps-4">
                                <div class="d-flex align-items-center gap-3">
                                    @if($anggota->foto)
                                        <img src="{{ asset('storage/' . $anggota->foto) }}" class="avatar-circle shadow-sm" style="object-fit:cover;">
                                    @else
                                        <div class="avatar-circle shadow-sm">{{ strtoupper(substr($anggota->user->name, 0, 2)) }}</div>
                                    @endif
                                    <div>
                                        <div style="font-weight:700; color:#1e293b;">{{ $anggota->user->name }}</div>
                                        <div style="font-size:0.75rem; color:#64748b;"><i class="far fa-id-card me-1"></i> NIK: {{ $anggota->nik }}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div style="font-size:0.85rem; font-weight:500;"><i class="fas fa-phone-alt text-muted me-2" style="font-size:0.7rem;"></i>{{ $anggota->no_hp }}</div>
                                <div style="font-size:0.85rem; color:#64748b;"><i class="fas fa-envelope text-muted me-2" style="font-size:0.7rem;"></i>{{ $anggota->user->email }}</div>
                            </td>
                            <td>
                                <span style="font-weight:600; font-size:0.85rem; color:#475569;">{{ $anggota->tanggal_daftar->format('d M Y') }}</span>
                            </td>
                            <td>
                                <div class="fw-bold text-dark" style="font-size: 0.85rem;">Rp {{ number_format($anggota->pinjamans_sum_jumlah ?? 0, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                <div class="fw-bold" style="color: #d946ef; font-size: 0.85rem;">Rp {{ number_format($anggota->pinjamans_sum_sisa_pinjaman ?? 0, 0, ',', '.') }}</div>
                            </td>
                            <td>
                                @if($anggota->user->is_active ?? true)
                                    <span class="badge-modern bg-success text-white"><i class="fas fa-check-circle me-1"></i> Aktif</span>
                                @else
                                    <span class="badge-modern bg-danger text-white"><i class="fas fa-ban me-1"></i> Terbanned</span>
                                @endif
                            </td>
                            <td>
                                {{-- Menampilkan Catatan Keuangan --}}
                                @if(isset($anggota->status_keuangan) && $anggota->status_keuangan == 'bermasalah')
                                    <span class="badge-modern status-bermasalah" title="{{ $anggota->catatan_sistem }}">
                                        <i class="fas fa-exclamation-triangle"></i> Bermasalah
                                    </span>
                                @else
                                    <span class="badge-modern status-baik">
                                        <i class="fas fa-check"></i> Riwayat Baik
                                    </span>
                                @endif
                            </td>
                            <td class="text-center pe-4" onclick="event.stopPropagation()">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('admin.anggota.show', $anggota->id) }}" class="btn btn-light btn-sm btn-action border shadow-sm text-primary" title="Detail">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.anggota.edit', $anggota->id) }}" class="btn btn-light btn-sm btn-action border shadow-sm text-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form action="{{ route('admin.anggota.reset-password', $anggota->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Reset password {{ addslashes($anggota->user->name) }} menjadi password123?')">
                                        @csrf @method('PUT')
                                        <button type="submit" class="btn btn-light btn-sm btn-action border shadow-sm text-info" title="Reset Password">
                                            <i class="fas fa-key"></i>
                                        </button>
                                    </form>
                                    <form action="{{ route('admin.anggota.destroy', $anggota->id) }}" method="POST" style="display:inline-block;" onsubmit="return confirm('Yakin ingin menghapus anggota {{ addslashes($anggota->user->name) }}? Data tidak dapat dikembalikan!')">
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
                            <td colspan="8" class="text-center py-5">
                                <div style="width:70px; height:70px; border-radius:20px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem;">
                                    <i class="fas fa-users-slash fa-2x text-muted"></i>
                                </div>
                                <h5 class="text-muted fw-bold">Tidak ada data anggota koperasi</h5>
                                <p class="text-muted" style="font-size:0.9rem;">Mungkin filter terlalu ketat atau belum ada yang mendaftar.</p>
                                <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary mt-2 shadow-sm" style="border-radius:10px; font-weight:600;">
                                    <i class="fas fa-plus me-2"></i>Daftarkan Anggota Baru
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light pb-2 pt-3" style="border-radius:0 0 16px 16px;">
                <div class="text-muted" style="font-size:0.85rem; font-weight:500;">
                    Dilihat {{ $anggotas->firstItem() ?? 0 }} - {{ $anggotas->lastItem() ?? 0 }} dari {{ $anggotas->total() }} anggota
                </div>
                <div>
                    {{ $anggotas->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content" style="border-radius:16px; overflow:hidden; border:none; box-shadow:0 10px 40px rgba(0,0,0,0.1);">
            <div class="modal-header bg-success text-white" style="border:none;">
                <h5 class="modal-title" style="font-weight:700;"><i class="fas fa-file-excel me-2"></i>Import Anggota Massal</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.anggota.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-4">
                    <div class="mb-4">
                        <label class="form-label" style="font-weight:600;">Unggah File Excel/CSV</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required style="border-radius:10px; padding:10px;">
                    </div>
                    <div class="alert alert-info border-0 shadow-sm" style="border-radius:10px;">
                        <i class="fas fa-info-circle me-2"></i> Pastikan urutan kolom sesuai dengan format sistem kami. 
                        <a href="{{ route('admin.anggota.template') }}" class="fw-bold text-decoration-underline ms-1">Unduh Template Default</a>
                    </div>
                </div>
                <div class="modal-footer" style="border-top:1px solid #f1f5f9;">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal" style="border-radius:8px; font-weight:600;">Kembali</button>
                    <button type="submit" class="btn btn-success shadow-sm" style="border-radius:8px; font-weight:600;"><i class="fas fa-cloud-upload-alt me-1"></i> Mulai Import</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        document.querySelectorAll('.member-card').forEach(row => {
            row.addEventListener('click', function(e) {
                if (e.target.closest('.btn-action') || e.target.closest('button') || e.target.closest('a') || e.target.closest('form')) {
                    return;
                }
                const href = this.getAttribute('data-href');
                if (href) window.location.href = href;
            });
        });
    });

    function exportPDF() {
        var params = window.location.search ? window.location.search.substring(1) : '';
        window.location.href = '{{ route("admin.anggota.export") }}?format=pdf&' + params;
    }

    function exportExcel() {
        var params = window.location.search ? window.location.search.substring(1) : '';
        window.location.href = '{{ route("admin.anggota.export") }}?format=excel&' + params;
    }
</script>
@endsection
