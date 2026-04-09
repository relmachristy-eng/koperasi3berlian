@extends('layouts.master')

@section('title', 'Manajemen Simpanan')

@section('styles')
<style>
    /* Modern Premium Resets */
    body { font-family: 'Outfit', 'Inter', sans-serif; background-color:#F5F7FA; }
    
    .btn-action {
        margin: 0 2px;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        border-radius: 8px;
    }
    .btn-action:hover {
        transform: translateY(-3px) scale(1.05);
        box-shadow: 0 4px 10px rgba(0,0,0,0.15);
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
    .badge-modern { padding: 5px 10px; border-radius: 6px; font-weight: 600; font-size:0.75rem; letter-spacing:0.02em; }
    .table-modern th { background: #f8fafc; color:#64748b; font-weight:600; font-size:0.8rem; text-transform:uppercase; border-bottom:2px solid #e2e8f0; }
    .table-modern td { vertical-align: middle; border-bottom: 1px solid #f1f5f9; padding: 12px 16px; font-size:0.875rem; }
    
    .table-modern tbody tr { transition: all 0.2s; }
    .table-modern tbody tr:hover { background-color: #f8fafc; transform: translateX(2px); box-shadow: 0 2px 10px rgba(0,0,0,0.02); }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    <!-- Header -->
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div>
            <h2 class="mb-1" style="font-weight:700; color:var(--purple-deep); font-family:'Outfit', sans-serif;">
                <i class="fas fa-piggy-bank me-2" style="color:var(--purple-primary);"></i>Manajemen Simpanan
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb mb-0" style="font-size:0.85rem; font-weight:500;">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" class="text-primary text-decoration-none" style="color:var(--purple-primary) !important;">Dashboard</a></li>
                    <li class="breadcrumb-item active text-muted">Buku Simpanan</li>
                </ol>
            </nav>
        </div>
        <div>
            <a href="{{ route('admin.simpanan.create') }}" class="btn btn-purple shadow-sm btn-primary">
                <i class="fas fa-plus me-2"></i>Tambah Simpanan
            </a>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, var(--purple-deep), var(--purple-primary));">
                        <i class="fas fa-coins"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Total Keseluruhan</div>
                        <div class="h4 mb-0 font-weight-bold" style="color:#1e293b;">Rp {{ number_format($simpanans->sum('jumlah') ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #10B981, #34D399);">
                        <i class="fas fa-hand-holding-heart"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Simpanan Pokok</div>
                        <div class="h5 mb-0 font-weight-bold" style="color:#1e293b;">Rp {{ number_format($simpanans->where('jenis_simpanan', 'pokok')->sum('jumlah') ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #F59E0B, #FBBF24);">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Simpanan Wajib</div>
                        <div class="h5 mb-0 font-weight-bold" style="color:#1e293b;">Rp {{ number_format($simpanans->where('jenis_simpanan', 'wajib')->sum('jumlah') ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6">
            <div class="stats-card h-100 p-3">
                <div class="d-flex align-items-center">
                    <div class="stats-icon text-white me-3 shadow-sm" style="background: linear-gradient(135deg, #3B82F6, #60A5FA);">
                        <i class="fas fa-hand-holding-usd"></i>
                    </div>
                    <div>
                        <div class="text-uppercase text-muted" style="font-size:0.75rem; font-weight:700; letter-spacing:1px;">Simpanan Sukarela</div>
                        <div class="h5 mb-0 font-weight-bold" style="color:#1e293b;">Rp {{ number_format($simpanans->where('jenis_simpanan', 'sukarela')->sum('jumlah') ?? 0, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card shadow-sm border-0 mb-4" style="border-radius:16px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-0">
            <h6 class="m-0" style="font-weight:700; color:var(--text-primary);">
                <i class="fas fa-search me-2 text-muted"></i>Filter Data
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.simpanan.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-muted" style="font-size:0.75rem;">Jenis Simpanan</label>
                    <select name="jenis" class="form-select shadow-sm border-0 bg-light" style="border-radius:10px;">
                        <option value="">Semua Jenis</option>
                        <option value="pokok" {{ request('jenis') == 'pokok' ? 'selected' : '' }}>Pokok</option>
                        <option value="wajib" {{ request('jenis') == 'wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="sukarela" {{ request('jenis') == 'sukarela' ? 'selected' : '' }}>Sukarela</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted" style="font-size:0.75rem;">Dari Tanggal</label>
                    <input type="date" name="tanggal_awal" class="form-control shadow-sm border-0 bg-light" style="border-radius:10px;" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted" style="font-size:0.75rem;">Sampai Tanggal</label>
                    <input type="date" name="tanggal_akhir" class="form-control shadow-sm border-0 bg-light" style="border-radius:10px;" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted" style="font-size:0.75rem;">Pencarian (Nama/NIK)</label>
                    <div class="input-group drop-shadow-sm" style="border-radius:10px; overflow:hidden;">
                        <input type="text" name="search" class="form-control border-0 bg-light" placeholder="Cari..." value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit" style="border-radius:0 10px 10px 0;">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tabel Simpanan -->
    <div class="card shadow-sm border-0" style="border-radius:16px;">
        <div class="card-header bg-white border-bottom-0 pt-4 pb-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0" style="font-weight:700; color:var(--text-primary);">
                <i class="fas fa-list me-2 text-muted"></i>Histori Simpanan
            </h6>
            <span class="badge" style="background:var(--purple-pale); color:var(--purple-primary);">Total: {{ $simpanans->total() }} Data</span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-modern w-100 mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">No</th>
                            <th>Anggota</th>
                            <th>Tanggal</th>
                            <th>Jenis Simpanan</th>
                            <th class="text-end text-right">Jumlah (Rp)</th>
                            <th class="text-center pe-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($simpanans as $index => $simpanan)
                        <tr>
                            <td class="ps-4 text-muted">{{ $simpanans->firstItem() + $index }}</td>
                            <td>
                                <div style="font-weight:700; color:var(--text-primary);">{{ $simpanan->anggota->user->name }}</div>
                                <div style="font-size:0.75rem; color:var(--text-muted);"><i class="far fa-id-card me-1"></i> {{ $simpanan->anggota->nik }}</div>
                            </td>
                            <td>
                                <span style="font-weight:600; color:var(--text-secondary);">{{ $simpanan->tanggal->format('d M Y') }}</span>
                            </td>
                            <td>
                                @if($simpanan->jenis_simpanan == 'pokok')
                                    <span class="badge-modern bg-primary-pale text-primary"><i class="fas fa-certificate me-1"></i> Pokok</span>
                                @elseif($simpanan->jenis_simpanan == 'wajib')
                                    <span class="badge-modern bg-success text-white"><i class="fas fa-calendar-check me-1"></i> Wajib</span>
                                @else
                                    <span class="badge-modern bg-info text-white"><i class="fas fa-hand-holding-heart me-1"></i> Sukarela</span>
                                @endif
                            </td>
                            <td class="text-end text-right fw-bold" style="color:var(--purple-primary);">
                                {{ number_format($simpanan->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="text-center pe-4">
                                <button type="button" class="btn btn-light btn-sm btn-action border shadow-sm text-info" data-bs-toggle="modal" data-bs-target="#detailModal{{ $simpanan->id }}" title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" class="btn btn-light btn-sm btn-action border shadow-sm text-danger" data-bs-toggle="modal" data-bs-target="#hapusModal{{ $simpanan->id }}" title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal{{ $simpanan->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius:16px;">
                                    <div class="modal-header border-0 bg-info pb-3">
                                        <h5 class="modal-title text-white fw-bold">
                                            <i class="fas fa-file-invoice-dollar me-2"></i>Rincian Simpanan
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body p-4 bg-light">
                                        <div class="bg-white p-3 rounded-3 shadow-sm border border-light">
                                            <table class="table table-borderless mb-0" style="font-size:0.9rem;">
                                                <tr>
                                                    <td width="130" class="text-muted fw-bold">Tanggal</td>
                                                    <td width="10">:</td>
                                                    <td class="font-weight-bold">{{ $simpanan->tanggal->format('d F Y') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-bold">Nama Anggota</td>
                                                    <td>:</td>
                                                    <td class="font-weight-bold">{{ $simpanan->anggota->user->name }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-bold">NIK</td>
                                                    <td>:</td>
                                                    <td class="font-weight-bold">{{ $simpanan->anggota->nik }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-bold">Jenis Simpanan</td>
                                                    <td>:</td>
                                                    <td class="font-weight-bold text-uppercase">{{ $simpanan->jenis_simpanan }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-bold">Nominal</td>
                                                    <td>:</td>
                                                    <td class="fw-bold" style="color:var(--purple-primary); font-size:1.1rem;">Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</td>
                                                </tr>
                                                <tr>
                                                    <td class="text-muted fw-bold">Diinput Pada</td>
                                                    <td>:</td>
                                                    <td>{{ $simpanan->created_at->format('d/m/Y H:i') }}</td>
                                                </tr>
                                            </table>
                                        </div>
                                    </div>
                                    <div class="modal-footer border-0">
                                        <button type="button" class="btn btn-secondary shadow-sm" data-bs-dismiss="modal" style="border-radius:8px;">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Hapus -->
                        <div class="modal fade" id="hapusModal{{ $simpanan->id }}" tabindex="-1">
                            <div class="modal-dialog modal-dialog-centered">
                                <div class="modal-content" style="border-radius:16px;">
                                    <div class="modal-header border-0 pb-0 pt-4 px-4">
                                        <h5 class="modal-title fw-bold text-danger">
                                            <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                                        </h5>
                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.simpanan.destroy', $simpanan->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-body px-4 pt-4 pb-3">
                                            <p class="text-muted">Apakah Anda yakin ingin membatalkan dan menghapus data simpanan ini?</p>
                                            <div class="bg-danger px-3 py-2 rounded-3 text-white mb-3 shadow-sm" style="font-size:0.85rem; background-color:#FEE2E2 !important; color:#991B1B !important;">
                                                <i class="fas fa-info-circle me-1"></i> Data yang dihapus tidak dapat dipulihkan!
                                            </div>
                                            
                                            <div class="bg-light p-3 rounded-3 border">
                                                <div class="small mb-1"><strong>Tertanggal:</strong> {{ $simpanan->tanggal->format('d/m/Y') }}</div>
                                                <div class="small mb-1"><strong>Anggota:</strong> {{ $simpanan->anggota->user->name }}</div>
                                                <div class="small"><strong>Nominal:</strong> Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer border-0 px-4 pb-4">
                                            <button type="button" class="btn btn-light shadow-sm" data-bs-dismiss="modal" style="border-radius:8px; font-weight:600;">Batal</button>
                                            <button type="submit" class="btn btn-danger shadow-sm" style="border-radius:8px; font-weight:600;">Ya, Hapus Simpanan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <div style="width:70px; height:70px; border-radius:20px; background:#f1f5f9; display:flex; align-items:center; justify-content:center; margin:0 auto 1.5rem;">
                                    <i class="fas fa-receipt fa-2x text-muted"></i>
                                </div>
                                <h5 class="text-muted fw-bold">Tidak ada riwayat simpanan</h5>
                                <p class="text-muted" style="font-size:0.9rem;">Belum ada simpanan yang masuk atau cocok dengan filter.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center p-3 border-top bg-light pb-2 pt-3" style="border-radius:0 0 16px 16px;">
                <div class="text-muted" style="font-size:0.85rem; font-weight:500;">
                    Menampilkan {{ $simpanans->firstItem() ?? 0 }} - {{ $simpanans->lastItem() ?? 0 }} dari {{ $simpanans->total() }} pencatatan
                </div>
                <div>
                    {{ $simpanans->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection