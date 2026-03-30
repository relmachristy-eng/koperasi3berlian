@extends('layouts.master')

@section('title', 'Riwayat Pinjaman Saya')

@section('content')
<div class="container-fluid px-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 pt-2">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div>
                <h2 class="mb-0">Riwayat Pinjaman</h2>
                <nav aria-label="breadcrumb" class="mb-0">
                    <ol class="breadcrumb mb-0" style="font-size:0.75rem; --bs-breadcrumb-divider-color: var(--text-muted);">
                        <li class="breadcrumb-item">
                            <a href="{{ route('anggota.dashboard') }}" style="color:var(--red-primary); text-decoration:none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item active" style="color:var(--text-muted);">Pinjaman</li>
                    </ol>
                </nav>
            </div>
        </div>
        <a href="{{ route('anggota.pinjaman.create') }}" class="btn btn-primary btn-sm d-flex align-items-center gap-2">
            <i class="fas fa-plus-circle" style="font-size:0.8rem;"></i>
            Ajukan Pinjaman Baru
        </a>
    </div>

    {{-- Divider --}}
    <div style="height:2px; background:linear-gradient(90deg,var(--red-primary),rgba(192,57,43,0.15),transparent); margin-bottom:2rem; border-radius:2px;"></div>

    {{-- ── Summary Cards ── --}}
    <div class="row g-3 mb-4">

        {{-- Total Pinjaman --}}
        <div class="col-md-4">
            <div class="card stat-card h-100 position-relative overflow-hidden" style="border-top-color:var(--red-primary);">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label mb-2">Total Pinjaman</p>
                            <h3 class="stat-value mb-0" style="font-size:1.45rem;">
                                Rp {{ number_format($pinjamans->sum('jumlah'), 0, ',', '.') }}
                            </h3>
                        </div>
                        <div class="stat-icon">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2" style="border-top:1px solid var(--neutral-200);">
                        <span style="font-size:0.72rem; color:var(--text-muted);">
                            <i class="fas fa-circle me-1" style="color:var(--red-primary); font-size:0.38rem; vertical-align:middle;"></i>
                            Keseluruhan pengajuan
                        </span>
                    </div>
                </div>
                <div style="position:absolute;top:-20px;right:-20px;width:90px;height:90px;border-radius:50%;background:var(--red-pale);opacity:0.6;"></div>
            </div>
        </div>

        {{-- Disetujui --}}
        <div class="col-md-4">
            <div class="card stat-card h-100 position-relative overflow-hidden" style="border-top-color:#27AE60;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label mb-2">Pinjaman Disetujui</p>
                            <h3 class="stat-value mb-0">
                                {{ $pinjamans->where('status', 'disetujui')->count() }}
                                <span style="font-size:1rem; font-family:'DM Sans',sans-serif; color:var(--text-muted); font-weight:400;">pengajuan</span>
                            </h3>
                        </div>
                        <div class="stat-icon" style="background:#E8F8ED; color:#27AE60;">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2" style="border-top:1px solid var(--neutral-200);">
                        <span style="font-size:0.72rem; color:var(--text-muted);">
                            <i class="fas fa-circle me-1" style="color:#27AE60; font-size:0.38rem; vertical-align:middle;"></i>
                            Telah diverifikasi admin
                        </span>
                    </div>
                </div>
                <div style="position:absolute;top:-20px;right:-20px;width:90px;height:90px;border-radius:50%;background:#E8F8ED;opacity:0.6;"></div>
            </div>
        </div>

        {{-- Menunggu --}}
        <div class="col-md-4">
            <div class="card stat-card h-100 position-relative overflow-hidden" style="border-top-color:#E67E22;">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p class="stat-label mb-2">Menunggu Verifikasi</p>
                            <h3 class="stat-value mb-0">
                                {{ $pinjamans->where('status', 'menunggu')->count() }}
                                <span style="font-size:1rem; font-family:'DM Sans',sans-serif; color:var(--text-muted); font-weight:400;">pengajuan</span>
                            </h3>
                        </div>
                        <div class="stat-icon" style="background:#FEF5E7; color:#E67E22;">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                    <div class="mt-3 pt-2" style="border-top:1px solid var(--neutral-200);">
                        <span style="font-size:0.72rem; color:var(--text-muted);">
                            <i class="fas fa-circle me-1" style="color:#E67E22; font-size:0.38rem; vertical-align:middle;"></i>
                            Sedang diproses
                        </span>
                    </div>
                </div>
                <div style="position:absolute;top:-20px;right:-20px;width:90px;height:90px;border-radius:50%;background:#FEF5E7;opacity:0.6;"></div>
            </div>
        </div>
    </div>

    {{-- ── Tabel Riwayat ── --}}
    <div class="card" style="border-top:3px solid var(--red-primary);">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-history" style="color:var(--red-primary);font-size:0.78rem;"></i>
                </div>
                Riwayat Pengajuan Pinjaman
            </div>
            <span class="badge bg-secondary">
                {{ $pinjamans->total() }} Pengajuan
            </span>
        </div>

        <div class="card-body p-0">
            @if($pinjamans->isEmpty())
                {{-- Empty state --}}
                <div class="text-center py-5 px-4">
                    <div style="width:72px;height:72px;border-radius:50%;background:var(--red-pale);display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
                        <i class="fas fa-hand-holding-usd" style="font-size:1.8rem; color:var(--red-primary); opacity:0.6;"></i>
                    </div>
                    <h5 style="font-family:'Playfair Display',serif; color:var(--text-primary); margin-bottom:0.5rem;">Belum Ada Pengajuan</h5>
                    <p style="color:var(--text-muted); font-size:0.875rem; margin-bottom:1.5rem;">Anda belum pernah mengajukan pinjaman.</p>
                    <a href="{{ route('anggota.pinjaman.create') }}" class="btn btn-primary btn-sm">
                        <i class="fas fa-plus-circle me-2"></i>Ajukan Pinjaman Sekarang
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">No</th>
                                <th>Tanggal</th>
                                <th>Jumlah Pinjaman</th>
                                <th class="text-center">Bunga</th>
                                <th>Total Bayar</th>
                                <th class="text-center">Angsuran</th>
                                <th>Per Bulan</th>
                                <th>Sisa & Progress</th>
                                <th>Status</th>
                                <th class="px-4">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjamans as $index => $pinjaman)
                            <tr onclick="viewDetail({{ $pinjaman->id }})" style="cursor:pointer;">
                                <td class="px-4" style="color:var(--text-muted); font-size:0.8rem;">
                                    {{ $pinjamans->firstItem() + $index }}
                                </td>
                                <td style="font-size:0.82rem;">
                                    {{ $pinjaman->tanggal_pengajuan->format('d/m/Y') }}
                                </td>
                                <td style="font-weight:600; color:var(--text-primary);">
                                    Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-warning">{{ $pinjaman->bunga_persen }}%</span>
                                </td>
                                <td style="font-weight:600; color:var(--red-primary);">
                                    Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-center" style="font-size:0.82rem;">
                                    {{ $pinjaman->lama_angsuran }} bln
                                </td>
                                <td style="font-weight:500;">
                                    Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}
                                </td>
                                <td style="min-width:160px;">
                                    @if($pinjaman->status == 'disetujui')
                                        @php
                                            $persentase = $pinjaman->total_bayar > 0
                                                ? ($pinjaman->total_terbayar / $pinjaman->total_bayar) * 100
                                                : 0;
                                        @endphp
                                        <div style="font-size:0.8rem; font-weight:500; color:var(--red-primary); margin-bottom:4px;">
                                            Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}
                                        </div>
                                        <div style="height:5px; background:var(--neutral-200); border-radius:3px; overflow:hidden;">
                                            <div style="height:100%; width:{{ $persentase }}%; background:linear-gradient(90deg, var(--red-primary), var(--red-light)); border-radius:3px; transition:width 0.4s;"></div>
                                        </div>
                                        <div style="font-size:0.68rem; color:var(--text-muted); margin-top:3px;">{{ number_format($persentase, 1) }}% terbayar</div>
                                    @else
                                        <span style="color:var(--text-muted); font-size:0.82rem;">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pinjaman->status == 'menunggu')
                                        <span class="badge bg-warning">
                                            <i class="fas fa-clock me-1" style="font-size:0.55rem;"></i>Menunggu
                                        </span>
                                    @elseif($pinjaman->status == 'disetujui')
                                        <span class="badge bg-success">
                                            <i class="fas fa-check me-1" style="font-size:0.55rem;"></i>Disetujui
                                        </span>
                                    @elseif($pinjaman->status == 'ditolak')
                                        <span class="badge bg-danger">
                                            <i class="fas fa-times me-1" style="font-size:0.55rem;"></i>Ditolak
                                        </span>
                                    @else
                                        <span class="badge bg-info">
                                            <i class="fas fa-check-double me-1" style="font-size:0.55rem;"></i>Lunas
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4" onclick="event.stopPropagation()">
                                    <a href="{{ route('anggota.pinjaman.show', $pinjaman->id) }}"
                                       class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-eye" style="font-size:0.7rem;"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid var(--neutral-200);">
                    <div style="font-size:0.8rem; color:var(--text-muted);">
                        Menampilkan <strong style="color:var(--text-primary);">{{ $pinjamans->firstItem() }}</strong>
                        – <strong style="color:var(--text-primary);">{{ $pinjamans->lastItem() }}</strong>
                        dari <strong style="color:var(--text-primary);">{{ $pinjamans->total() }}</strong> data
                    </div>
                    <div>
                        {{ $pinjamans->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    function viewDetail(id) {
        window.location.href = '/anggota/pinjaman/' + id;
    }
</script>
@endsection