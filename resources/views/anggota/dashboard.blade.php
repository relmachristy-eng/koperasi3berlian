@extends('layouts.master')

@section('title', 'Dashboard Anggota')

@section('content')
<div class="container-fluid px-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 pt-2">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon">
                <i class="fas fa-tachometer-alt"></i>
            </div>
            <div>
                <h2 class="mb-0">Dashboard</h2>
                <p class="mb-0" style="font-size:0.77rem; color:var(--text-muted); letter-spacing:0.07em; text-transform:uppercase; margin-top:2px;">
                    Selamat datang, <strong style="color:var(--red-primary);">{{ Auth::user()->name }}</strong>
                </p>
            </div>
        </div>
        <div style="font-size:0.78rem; color:var(--text-muted); background:var(--white-pure); border:1px solid var(--neutral-200); border-radius:8px; padding:0.45rem 0.85rem;">
            <i class="fas fa-calendar-alt me-1" style="color:var(--red-primary);"></i>
            {{ now()->translatedFormat('d F Y') }}
        </div>
    </div>

    {{-- Divider --}}
    <div style="height:2px; background:linear-gradient(90deg,var(--red-primary),rgba(192,57,43,0.15),transparent); margin-bottom:2rem; border-radius:2px;"></div>

    {{-- ── Stat Cards ── --}}
    <div class="row g-3 mb-4">

        {{-- Total Simpanan --}}
        <div class="col-md-4">
            <div class="card h-100 stat-card position-relative overflow-hidden" style="border-top-color:var(--red-primary);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label mb-2">Total Simpanan</p>
                            <h3 class="stat-value mb-0">
                                Rp {{ number_format($totalSimpanan, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2" style="border-top:1px solid var(--neutral-200);">
                        <span style="font-size:0.72rem; color:var(--text-muted);">
                            <i class="fas fa-circle me-1" style="color:var(--red-primary); font-size:0.38rem; vertical-align:middle;"></i>
                            Total akumulasi simpanan
                        </span>
                    </div>
                </div>
                {{-- Decorative circle --}}
                <div style="position:absolute;top:-20px;right:-20px;width:90px;height:90px;border-radius:50%;background:var(--red-pale);opacity:0.6;"></div>
            </div>
        </div>

        {{-- Total Pinjaman --}}
        <div class="col-md-4">
            <div class="card h-100 stat-card position-relative overflow-hidden" style="border-top-color:#27AE60;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label mb-2">Total Pinjaman</p>
                            <h3 class="stat-value mb-0">
                                Rp {{ number_format($totalPinjaman, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="stat-icon" style="background:#E8F8ED; color:#27AE60;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2" style="border-top:1px solid var(--neutral-200);">
                        <span style="font-size:0.72rem; color:var(--text-muted);">
                            <i class="fas fa-circle me-1" style="color:#27AE60; font-size:0.38rem; vertical-align:middle;"></i>
                            Total keseluruhan pinjaman
                        </span>
                    </div>
                </div>
                <div style="position:absolute;top:-20px;right:-20px;width:90px;height:90px;border-radius:50%;background:#E8F8ED;opacity:0.6;"></div>
            </div>
        </div>

        {{-- Pinjaman Aktif --}}
        <div class="col-md-4">
            <div class="card h-100 stat-card position-relative overflow-hidden" style="border-top-color:#E67E22;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label mb-2">Pinjaman Aktif</p>
                            <h3 class="stat-value mb-0">
                                {{ $pinjamanAktif->count() }}
                                <span style="font-size:1rem; font-family:'DM Sans',sans-serif; color:var(--text-muted); font-weight:400;">pinjaman</span>
                            </h3>
                        </div>
                        <div class="stat-icon" style="background:#FEF5E7; color:#E67E22;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2" style="border-top:1px solid var(--neutral-200);">
                        <span style="font-size:0.72rem; color:var(--text-muted);">
                            <i class="fas fa-circle me-1" style="color:#E67E22; font-size:0.38rem; vertical-align:middle;"></i>
                            Sedang berjalan
                        </span>
                    </div>
                </div>
                <div style="position:absolute;top:-20px;right:-20px;width:90px;height:90px;border-radius:50%;background:#FEF5E7;opacity:0.6;"></div>
            </div>
        </div>
    </div>

    {{-- ── Simpanan & Riwayat ── --}}
    <div class="row g-3 mb-4">

        {{-- Simpanan per Jenis --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-chart-pie" style="color:var(--red-primary);font-size:0.78rem;"></i>
                    </div>
                    Simpanan per Jenis
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Jenis Simpanan</th>
                                    <th class="text-end px-4">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($simpananPerJenis as $simpanan)
                                <tr>
                                    <td class="px-4">
                                        <span style="display:inline-block;width:8px;height:8px;border-radius:50%;background:var(--red-primary);margin-right:8px;vertical-align:middle;opacity:0.7;"></span>
                                        {{ ucfirst($simpanan->jenis_simpanan) }}
                                    </td>
                                    <td class="text-end px-4" style="color:var(--red-primary); font-weight:600;">
                                        Rp {{ number_format($simpanan->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <div class="col-md-6">
            <div class="card h-100">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-history" style="color:var(--red-primary);font-size:0.78rem;"></i>
                    </div>
                    Riwayat Transaksi
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-sm mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Tanggal</th>
                                    <th>Jenis</th>
                                    <th class="text-end px-4">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatTransaksi as $transaksi)
                                <tr>
                                    <td class="px-4" style="font-size:0.82rem;">{{ $transaksi->tanggal->format('d/m/Y') }}</td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'simpanan')
                                            <span class="badge bg-success">
                                                <i class="fas fa-arrow-down me-1" style="font-size:0.55rem;"></i>Simpanan
                                            </span>
                                        @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-arrow-up me-1" style="font-size:0.55rem;"></i>Pinjaman
                                            </span>
                                        @else
                                            <span class="badge bg-info">
                                                <i class="fas fa-sync-alt me-1" style="font-size:0.55rem;"></i>Angsuran
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4" style="font-size:0.82rem; color:var(--text-primary); font-weight:500;">
                                        Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5" style="color:var(--text-muted); font-size:0.82rem;">
                                        <div style="width:48px;height:48px;border-radius:50%;background:var(--neutral-100);display:flex;align-items:center;justify-content:center;margin:0 auto 0.75rem;">
                                            <i class="fas fa-inbox" style="font-size:1.2rem; color:var(--neutral-400);"></i>
                                        </div>
                                        Tidak ada transaksi
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Pinjaman Aktif ── --}}
    @if($pinjamanAktif->count() > 0)
    <div class="card" style="border-top:3px solid var(--red-primary);">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-spinner" style="color:var(--red-primary);font-size:0.78rem;"></i>
                </div>
                Pinjaman Aktif
            </div>
            <span class="badge bg-danger">
                <i class="fas fa-circle me-1" style="font-size:0.38rem;vertical-align:middle;"></i>
                {{ $pinjamanAktif->count() }} Aktif
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead>
                        <tr>
                            <th class="px-4">Tanggal</th>
                            <th>Jumlah Pinjaman</th>
                            <th>Bunga</th>
                            <th>Total Bayar</th>
                            <th>Sisa</th>
                            <th>Angsuran/Bulan</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pinjamanAktif as $pinjaman)
                        <tr>
                            <td class="px-4" style="font-size:0.82rem;">{{ $pinjaman->tanggal_pengajuan->format('d/m/Y') }}</td>
                            <td style="font-weight:500; color:var(--text-primary);">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
                            <td>
                                <span class="badge bg-warning">{{ $pinjaman->bunga_persen }}%</span>
                            </td>
                            <td>Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}</td>
                            <td style="color:var(--red-primary); font-weight:600;">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}</td>
                            <td class="pe-4">
                                <span class="badge bg-success">
                                    <i class="fas fa-circle me-1" style="font-size:0.38rem;vertical-align:middle;"></i>Aktif
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    @endif

</div>
@endsection