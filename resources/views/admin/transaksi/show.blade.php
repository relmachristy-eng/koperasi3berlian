@extends('layouts.master')

@section('title', 'Detail Transaksi Keuangan')

@section('styles')
<style>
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
        padding: 2rem;
        font-weight: 700;
        color: var(--purple-deep);
        position: relative;
    }
    
    .table-detail td {
        padding: 1.25rem 0;
        border-bottom: 1px dashed rgba(139, 92, 246, 0.15);
    }
    .table-detail tr:last-child td {
        border-bottom: none;
    }
    .table-detail td:first-child {
        color: var(--text-muted);
        font-weight: 600;
        width: 35%;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }
    .table-detail td:last-child {
        color: var(--text-primary);
        font-weight: 500;
    }
    
    .badge-soft {
        padding: 8px 16px;
        border-radius: 20px;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 1px;
        text-transform: uppercase;
    }
    
    .trx-icon {
        width: 100px;
        height: 100px;
        border-radius: 24px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 3rem;
        margin: 0 auto 1.5rem;
        box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    }
    
    .receipt-bottom {
        position: relative;
        height: 20px;
        background: white;
    }
    .receipt-bottom::after {
        content: "";
        position: absolute;
        top: 0; left: 0; right: 0;
        height: 10px;
        background-image: radial-gradient(circle at 10px 10px, transparent 10px, white 10px);
        background-size: 20px 20px;
        background-repeat: repeat-x;
        background-position: bottom;
        transform: rotate(180deg);
        filter: drop-shadow(0 5px 5px rgba(0,0,0,0.02));
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">
    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Rincian Rekam Transaksi</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 mt-1" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--violet-500); text-decoration: none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.transaksi.index') }}" style="color: var(--violet-500); text-decoration: none;">Transaksi</a></li>
                        <li class="breadcrumb-item active" style="color: var(--text-muted);">Tinjau Tanda Terima</li>
                    </ol>
                </nav>
            </div>
        </div>
        <a href="{{ route('admin.transaksi.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.6rem 1.5rem; border-radius: 12px; font-weight: 600;">
            <i class="fas fa-arrow-left me-2"></i> Kembali ke Daftar
        </a>
    </div>

    <!-- Receipt Card -->
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-9">
            <div class="card panel-card" style="background-color: #F8FAFC !important; border-bottom: none; border-bottom-left-radius: 0; border-bottom-right-radius: 0;">
                
                <div class="panel-header text-center" style="background: white; border-bottom: 2px dashed rgba(139, 92, 246, 0.2);">
                    
                    @if($transaksi->jenis_transaksi == 'simpanan')
                        <div class="trx-icon" style="background: linear-gradient(135deg, #34D399, #10B981); color: white;">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                    @elseif($transaksi->jenis_transaksi == 'pinjaman')
                        <div class="trx-icon" style="background: linear-gradient(135deg, var(--violet-400), var(--violet-600)); color: white;">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                    @else
                        <div class="trx-icon" style="background: linear-gradient(135deg, #FBBF24, #D97706); color: white;">
                            <i class="fas fa-coins"></i>
                        </div>
                    @endif
                    
                    <h5 class="mb-1" style="font-family: 'DM Sans', sans-serif; font-weight: 700; color: var(--text-muted);">
                        Nominal Dibukukan
                    </h5>
                    <h2 style="font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 2.5rem; margin-bottom: 1rem; color: var(--purple-deep);">
                        Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                    </h2>
                    
                    <div class="d-inline-block">
                        @if($transaksi->jenis_transaksi == 'simpanan')
                            <span class="badge-soft" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2);">Setoran Simpanan</span>
                        @elseif($transaksi->jenis_transaksi == 'pinjaman')
                            <span class="badge-soft" style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); border: 1px solid rgba(139, 92, 246, 0.2);">Pencairan Pinjaman</span>
                        @else
                            <span class="badge-soft" style="background: rgba(245, 158, 11, 0.1); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.2);">Setoran Angsuran</span>
                        @endif
                    </div>
                </div>
                
                <div class="card-body p-4 p-md-5" style="background: white;">
                    <table class="table table-borderless table-detail w-100 mb-0">
                        <tr>
                            <td><i class="fas fa-receipt me-2 text-muted" style="opacity:0.5;"></i> Nomor Transaksi</td>
                            <td class="text-end" style="font-family: 'DM Sans', monospace; font-size: 1.1rem; color: var(--purple-deep); font-weight: 700;">
                                TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}
                            </td>
                        </tr>
                        <tr>
                            <td><i class="far fa-calendar-alt me-2 text-muted" style="opacity:0.5;"></i> Tanggal Pencatatan</td>
                            <td class="text-end fw-bold">{{ $transaksi->tanggal ? $transaksi->tanggal->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-user-circle me-2 text-muted" style="opacity:0.5;"></i> Nama Anggota</td>
                            <td class="text-end">
                                <span class="d-block fw-bold text-dark" style="font-size: 1.1rem;">{{ $transaksi->anggota->user->name ?? '-' }}</span>
                                <span class="text-muted" style="font-size: 0.85rem; font-family: monospace;">NIK: {{ $transaksi->anggota->nik ?? '-' }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-align-left me-2 text-muted" style="opacity:0.5;"></i> Keterangan (Berita)</td>
                            <td class="text-end">
                                @if($transaksi->keterangan)
                                    <span style="background: rgba(139, 92, 246, 0.05); padding: 8px 12px; border-radius: 8px; border: 1px solid rgba(139, 92, 246, 0.1); display: inline-block;">
                                        {{ $transaksi->keterangan }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">Tanpa Berita Tambahan</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-clock me-2 text-muted" style="opacity:0.5;"></i> Bukti Perekaman Log</td>
                            <td class="text-end text-muted">
                                <span class="d-block">{{ $transaksi->created_at->format('d/m/Y') }}</span>
                                <span style="font-size: 0.85rem;"><i class="far fa-clock me-1"></i>{{ $transaksi->created_at->format('H:i:s') }}</span>
                            </td>
                        </tr>
                    </table>
                </div>

                <!-- Aksen Kertas Struk Sobek di bawah -->
                <div class="receipt-bottom"></div>
            </div>
            
            <div class="text-center mt-4 mb-5">
                <button type="button" class="btn" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; padding: 0.8rem 2.5rem; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);" onclick="window.print()">
                    <i class="fas fa-print me-2"></i> Cetak Tanda Bukti Sementara
                </button>
                <div class="mt-3 text-muted" style="font-size: 0.8rem;">
                    * Tanda bukti cetak (*print browser*) ini bersifat tidak resmi. Silakan gunakan menu PDF Transaksi.
                </div>
            </div>

        </div>
    </div>
</div>

@section('styles')
@parent
<style>
    @media print {
        body { visibility: hidden; }
        .panel-card { visibility: visible; position: absolute; left: 0; top: 0; width: 100%; box-shadow: none; border: 1px solid #ddd; }
        .dashboard-header, .breadcrumb, .btn { display: none !important; }
    }
</style>
@endsection
@endsection
