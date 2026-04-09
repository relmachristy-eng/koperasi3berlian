@extends('layouts.master')

@section('title', 'Riwayat Transaksi')

@section('styles')
<style>
    /* Styling khusus transaksi selaras dengan tema baru */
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

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }
    .table-modern tbody tr {
        transition: all 0.2s;
    }
    .table-modern tbody tr:hover {
        background-color: #fcfbfe !important;
    }
    .table-modern th {
        border: none !important;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        font-weight: 700;
        padding: 15px;
        background: rgba(139, 92, 246, 0.02);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1) !important;
    }
    .table-modern td {
        vertical-align: middle;
        padding: 12px 15px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
    }

    /* Filter Card */
    .filter-card {
        border-radius: 16px;
        background: white;
        border: 1px solid rgba(139, 92, 246, 0.1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--violet-500);
        box-shadow: 0 0 0 0.25rem rgba(139, 92, 246, 0.25);
    }

    .badge-modern {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.02em;
        font-size: 0.72rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    {{-- ── Page Header ── --}}
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--fuchsia-500), var(--violet-500)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(217, 70, 239, 0.4);">
                <i class="fas fa-exchange-alt"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Riwayat Transaksi</h2>
                <p class="mb-0" style="font-size: 0.9rem; color: var(--text-muted); margin-top: 2px;">
                    Pantau semua aliran dana simpanan, pinjaman, dan angsuran.
                </p>
            </div>
        </div>
        
        <div class="d-flex flex-wrap gap-2">
            <a href="{{ route('admin.transaksi.export-pdf', request()->all()) }}" class="btn" style="background: rgba(239, 68, 68, 0.1); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.2); border-radius: 10px; font-weight: 600;" target="_blank">
                <i class="fas fa-file-pdf me-2"></i>Export PDF
            </a>
            <a href="{{ route('admin.transaksi.export-excel', request()->all()) }}" class="btn" style="background: rgba(34, 197, 94, 0.1); color: #16A34A; border: 1px solid rgba(34, 197, 94, 0.2); border-radius: 10px; font-weight: 600;" target="_blank">
                <i class="fas fa-file-excel me-2"></i>Export Excel
            </a>
            <a href="{{ route('admin.transaksi.statistik') }}" class="btn" style="background: linear-gradient(135deg, var(--violet-500), var(--cyan-400)); color: white; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.3);">
                <i class="fas fa-chart-pie me-2"></i>Statistik
            </a>
        </div>
    </div>

    {{-- ── Filter & Search ── --}}
    <div class="card filter-card mb-4">
        <div class="card-header panel-header d-flex align-items-center gap-2" style="padding: 1rem 1.5rem; background: transparent;">
            <div style="width: 24px; height: 24px; border-radius: 6px; background: rgba(139, 92, 246, 0.1); color: var(--violet-500); display: flex; align-items: center; justify-content: center; font-size: 0.75rem;">
                <i class="fas fa-search"></i>
            </div>
            Filter Laporan Transaksi
        </div>
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Akun Anggota</label>
                    <select name="anggota_id" class="form-select">
                        <option value="">Semua Anggota</option>
                        @foreach($anggotas as $anggota)
                            <option value="{{ $anggota->id }}" {{ request('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                {{ $anggota->nik }} - {{ $anggota->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Jenis Mutasi</label>
                    <select name="jenis_transaksi" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="simpanan" {{ request('jenis_transaksi') == 'simpanan' ? 'selected' : '' }}>💰 Simpanan</option>
                        <option value="pinjaman" {{ request('jenis_transaksi') == 'pinjaman' ? 'selected' : '' }}>💸 Pinjaman</option>
                        <option value="angsuran" {{ request('jenis_transaksi') == 'angsuran' ? 'selected' : '' }}>🔄 Angsuran</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn" type="submit" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; padding: 0.6rem 1.2rem; border-radius: 10px; font-weight: 600;">
                        Tampilkan
                    </button>
                    <a href="{{ route('admin.transaksi.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.6rem 1rem; border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-undo"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Tabel Transaksi ── --}}
    <div class="card panel-card">
        <div class="card-header panel-header d-flex justify-content-between align-items-center">
            <div class="d-flex align-items-center gap-2">
                <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4);">
                    <i class="fas fa-list"></i>
                </div>
                Data Lengkap Riwayat Transaksi
            </div>
            <span style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                {{ $transaksis->total() }} Data Ditemukan
            </span>
        </div>
        
        <div class="card-body p-0">
            @if($transaksis->isEmpty())
                <div class="text-center py-5 px-4">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(139, 92, 246, 0.05); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-folder-open" style="font-size: 2rem; color: var(--violet-300);"></i>
                    </div>
                    <h5 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Data Transaksi Kosong</h5>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Belum ada aktivitas transaksi atau filter tidak cocok.</p>
                </div>
            @else
            <div class="table-responsive">
                <table class="table table-modern mb-0" style="min-width: 900px;">
                    <thead>
                        <tr>
                            <th class="ps-4">No. Ref / Tgl</th>
                            <th>Aktor / Anggota</th>
                            <th class="text-center">Jenis Mutasi</th>
                            <th>Keterangan Sistem</th>
                            <th class="text-end">Jumlah</th>
                            <th class="pe-4 text-center">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksis as $index => $transaksi)
                        <tr>
                            <td class="ps-4">
                                <div style="font-weight: 700; color: var(--violet-600); font-size: 0.8rem;">TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</div>
                                <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $transaksi->tanggal ? $transaksi->tanggal->format('d M Y') : '-' }}</div>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(139, 92, 246, 0.1); color: var(--violet-500);">
                                        <i class="fas fa-user" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <div>
                                        <div style="font-weight: 600; font-size: 0.85rem; color: var(--text-primary);">{{ $transaksi->anggota->user->name ?? 'Anonim / Sistem' }}</div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">NIK: {{ $transaksi->anggota->nik ?? '-' }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-center">
                                @if($transaksi->jenis_transaksi == 'simpanan')
                                    <span class="badge-modern" style="background: rgba(34, 197, 94, 0.1); color: #16A34A; border: 1px solid rgba(34, 197, 94, 0.2);"><i class="fas fa-piggy-bank me-1"></i> Simpanan</span>
                                @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                    <span class="badge-modern" style="background: rgba(239, 68, 68, 0.1); color: #DC2626; border: 1px solid rgba(239, 68, 68, 0.2);"><i class="fas fa-hand-holding-usd me-1"></i> Pinjaman</span>
                                @else
                                    <span class="badge-modern" style="background: rgba(14, 165, 233, 0.1); color: #0284C7; border: 1px solid rgba(14, 165, 233, 0.2);"><i class="fas fa-sync-alt me-1"></i> Angsuran</span>
                                @endif
                            </td>
                            <td>
                                <div style="font-size: 0.85rem; color: var(--text-muted); max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;" title="{{ $transaksi->keterangan }}">
                                    {{ $transaksi->keterangan }}
                                </div>
                            </td>
                            <td class="text-end">
                                <span style="font-weight: 700; color: {{ $transaksi->jenis_transaksi == 'pinjaman' ? 'var(--fuchsia-500)' : 'var(--violet-600)' }};">
                                    @if($transaksi->jenis_transaksi == 'pinjaman') - @else + @endif
                                    Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                </span>
                            </td>
                            <td class="pe-4 text-center">
                                <a href="{{ route('admin.transaksi.show', $transaksi->id) }}" class="btn btn-sm" style="background: rgba(14, 165, 233, 0.1); color: #0284C7; font-weight: 600; border-radius: 8px; padding: 5px 12px;">
                                    <i class="fas fa-search me-1"></i> Tinjau
                                </a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top: 1px solid rgba(139, 92, 246, 0.1); background: rgba(139, 92, 246, 0.02);">
                <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 500;">
                    Menampilkan <span style="font-weight: 700; color: var(--violet-600);">{{ $transaksis->firstItem() ?? 0 }}</span> 
                    - <span style="font-weight: 700; color: var(--violet-600);">{{ $transaksis->lastItem() ?? 0 }}</span> 
                    dari <span style="font-weight: 700; color: var(--text-primary);">{{ $transaksis->total() }}</span> Entri Data
                </div>
                <div>
                    {{ $transaksis->appends(request()->query())->links() }}
                </div>
            </div>
            @endif
        </div>
    </div>
</div>
@endsection
