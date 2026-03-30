@extends('layouts.master')

@section('title', 'Detail Pinjaman')

@section('content')
<div class="container-fluid px-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 pt-2">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div>
                <h2 class="mb-0">Detail Pinjaman</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0" style="font-size:0.75rem;">
                        <li class="breadcrumb-item">
                            <a href="{{ route('anggota.dashboard') }}" style="color:var(--red-primary); text-decoration:none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('anggota.pinjaman.index') }}" style="color:var(--red-primary); text-decoration:none;">Pinjaman</a>
                        </li>
                        <li class="breadcrumb-item active" style="color:var(--text-muted);">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
        <a href="{{ route('anggota.pinjaman.index') }}" class="btn btn-secondary btn-sm d-flex align-items-center gap-2">
            <i class="fas fa-arrow-left" style="font-size:0.75rem;"></i> Kembali
        </a>
    </div>

    {{-- Divider --}}
    <div style="height:2px; background:linear-gradient(90deg,var(--red-primary),rgba(192,57,43,0.15),transparent); margin-bottom:2rem; border-radius:2px;"></div>

    {{-- ── Status Banner ── --}}
    @if($pinjaman->status == 'menunggu')
        <div class="d-flex align-items-start gap-3 mb-4 p-4 rounded-3" style="background:#FFF8E6; border:1px solid #F6D860; border-left:4px solid #E67E22;">
            <div style="width:40px;height:40px;border-radius:50%;background:#FEF5E7;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-clock" style="color:#E67E22;"></i>
            </div>
            <div>
                <div style="font-weight:700; color:#7A5500; margin-bottom:3px;">Menunggu Verifikasi</div>
                <div style="font-size:0.83rem; color:#8A6000;">Pengajuan Anda sedang diproses oleh admin. Kami akan menginformasikan hasilnya segera.</div>
            </div>
        </div>

    @elseif($pinjaman->status == 'disetujui')
        <div class="d-flex align-items-start gap-3 mb-4 p-4 rounded-3" style="background:#EEF9F2; border:1px solid #A3D9B1; border-left:4px solid #27AE60;">
            <div style="width:40px;height:40px;border-radius:50%;background:#E8F8ED;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-check-circle" style="color:#27AE60;"></i>
            </div>
            <div>
                <div style="font-weight:700; color:#1E7C3A; margin-bottom:3px;">Pinjaman Disetujui</div>
                <div style="font-size:0.83rem; color:#1E7C3A; opacity:0.8;">Pinjaman Anda telah disetujui. Silakan lakukan pembayaran angsuran sesuai jadwal.</div>
            </div>
        </div>

    @elseif($pinjaman->status == 'ditolak')
        <div class="d-flex align-items-start gap-3 mb-4 p-4 rounded-3" style="background:var(--red-pale); border:1px solid #F1948A; border-left:4px solid var(--red-primary);">
            <div style="width:40px;height:40px;border-radius:50%;background:var(--red-pale);display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-times-circle" style="color:var(--red-primary);"></i>
            </div>
            <div>
                <div style="font-weight:700; color:var(--red-deep); margin-bottom:3px;">Pengajuan Ditolak</div>
                <div style="font-size:0.83rem; color:var(--red-deep); opacity:0.8;">Maaf, pengajuan pinjaman Anda ditolak. Silakan hubungi admin untuk informasi lebih lanjut.</div>
                @if($pinjaman->catatan_admin)
                    <div class="mt-2 p-2 rounded-2" style="background:rgba(192,57,43,0.08); font-size:0.82rem; color:var(--red-deep);">
                        <i class="fas fa-comment me-1"></i><strong>Catatan Admin:</strong> {{ $pinjaman->catatan_admin }}
                    </div>
                @endif
            </div>
        </div>

    @else
        <div class="d-flex align-items-start gap-3 mb-4 p-4 rounded-3" style="background:#EBF5FB; border:1px solid #AED6F1; border-left:4px solid #2E86C1;">
            <div style="width:40px;height:40px;border-radius:50%;background:#EBF5FB;display:flex;align-items:center;justify-content:center;flex-shrink:0;">
                <i class="fas fa-check-double" style="color:#2E86C1;"></i>
            </div>
            <div>
                <div style="font-weight:700; color:#1A5276; margin-bottom:3px;">Pinjaman Lunas</div>
                <div style="font-size:0.83rem; color:#1A5276; opacity:0.8;">Selamat! Pinjaman Anda telah lunas. Terima kasih telah memenuhi kewajiban tepat waktu.</div>
            </div>
        </div>
    @endif

    {{-- ── Info Cards ── --}}
    <div class="row g-3 mb-4">

        {{-- Informasi Pinjaman --}}
        <div class="col-md-6">
            <div class="card h-100" style="border-top:3px solid var(--red-primary);">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-info-circle" style="color:var(--red-primary);font-size:0.78rem;"></i>
                    </div>
                    Informasi Pinjaman
                </div>
                <div class="card-body p-0">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem; width:50%;">No. Pengajuan</td>
                                <td style="font-weight:700; color:var(--text-primary); padding:0.85rem 1.25rem;">
                                    PNJ-{{ str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT) }}
                                </td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Tanggal Pengajuan</td>
                                <td style="font-weight:600; color:var(--text-primary); padding:0.85rem 1.25rem;">
                                    {{ $pinjaman->tanggal_pengajuan->format('d F Y') }}
                                </td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Jumlah Pinjaman</td>
                                <td style="font-weight:700; color:var(--red-primary); font-size:1.05rem; padding:0.85rem 1.25rem;">
                                    Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Jenis Pinjaman</td>
                                <td style="padding:0.85rem 1.25rem;">
                                    <span class="badge bg-primary">{{ ucfirst($pinjaman->jenis_pinjaman) }}</span>
                                </td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Bunga</td>
                                <td style="padding:0.85rem 1.25rem;">
                                    @if($pinjaman->bunga_persen)
                                        <span class="badge bg-warning">{{ $pinjaman->bunga_persen }}%</span>
                                    @else
                                        <span style="font-size:0.8rem; color:var(--text-muted); font-style:italic;">Menunggu admin</span>
                                    @endif
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Lama Angsuran</td>
                                <td style="font-weight:600; color:var(--text-primary); padding:0.85rem 1.25rem;">
                                    @if($pinjaman->lama_angsuran)
                                        {{ $pinjaman->lama_angsuran }} Bulan
                                    @else
                                        <span style="font-size:0.8rem; color:var(--text-muted); font-style:italic;">—</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- Perhitungan --}}
        <div class="col-md-6">
            <div class="card h-100" style="border-top:3px solid #27AE60;">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:#E8F8ED;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-calculator" style="color:#27AE60;font-size:0.78rem;"></i>
                    </div>
                    Perhitungan
                </div>
                <div class="card-body p-0">
                    @if($pinjaman->total_bayar)
                        <table class="table table-borderless mb-0">
                            <tbody>
                                <tr style="border-bottom:1px solid var(--neutral-200);">
                                    <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem; width:55%;">Potongan Admin (8%)</td>
                                    <td style="font-weight:600; color:#E67E22; padding:0.85rem 1.25rem;">
                                        - Rp {{ number_format($pinjaman->jumlah * 0.08, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid var(--neutral-200);">
                                    <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Dana Diterima</td>
                                    <td style="font-weight:700; color:#27AE60; padding:0.85rem 1.25rem;">
                                        Rp {{ number_format($pinjaman->jumlah * 0.92, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid var(--neutral-200);">
                                    <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Total Bunga</td>
                                    <td style="font-weight:600; color:var(--text-primary); padding:0.85rem 1.25rem;">
                                        Rp {{ number_format($pinjaman->total_bayar - $pinjaman->jumlah, 0, ',', '.') }}
                                    </td>
                                </tr>
                                <tr style="border-bottom:1px solid var(--neutral-200);">
                                    <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Total Wajib Bayar</td>
                                    <td style="font-weight:700; color:var(--red-primary); font-size:1.05rem; padding:0.85rem 1.25rem;">
                                        Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @if($pinjaman->angsuran_per_bulan)
                                <tr>
                                    <td style="font-size:0.8rem; color:var(--text-muted); padding:0.85rem 1.25rem;">Angsuran / Bulan</td>
                                    <td style="font-weight:700; color:var(--red-primary); padding:0.85rem 1.25rem;">
                                        Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    @else
                        <div class="text-center py-5 px-3">
                            <div style="width:52px;height:52px;border-radius:50%;background:var(--neutral-100);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                                <i class="fas fa-hourglass-half" style="color:var(--neutral-400); font-size:1.2rem;"></i>
                            </div>
                            <p style="font-size:0.85rem; color:var(--text-muted); margin:0;">Perhitungan akan tersedia setelah admin menyetujui dan mengisi bunga pinjaman.</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- ── Progress Pembayaran ── --}}
    @if($pinjaman->status == 'disetujui' && $pinjaman->total_bayar)
    @php
        $totalBayar  = $pinjaman->angsurans->sum('jumlah_bayar');
        $persentase  = $pinjaman->total_bayar > 0 ? ($totalBayar / $pinjaman->total_bayar) * 100 : 0;
    @endphp
    <div class="card mb-4" style="border-top:3px solid #2E86C1;">
        <div class="card-header d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;border-radius:6px;background:#EBF5FB;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-chart-line" style="color:#2E86C1;font-size:0.78rem;"></i>
            </div>
            Progress Pembayaran
        </div>
        <div class="card-body p-4">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <span style="font-size:0.8rem; color:var(--text-muted);">
                    {{ $pinjaman->angsurans->count() }} dari {{ $pinjaman->lama_angsuran ?? '?' }} angsuran
                </span>
                <span style="font-weight:700; color:var(--text-primary); font-size:0.9rem;">
                    {{ number_format($persentase, 1) }}%
                </span>
            </div>
            <div style="height:10px; background:var(--neutral-200); border-radius:5px; overflow:hidden; margin-bottom:1.25rem;">
                <div style="height:100%; width:{{ $persentase }}%; background:linear-gradient(90deg, var(--red-primary), var(--red-light)); border-radius:5px; transition:width 0.4s;"></div>
            </div>
            <div class="row g-3">
                <div class="col-4">
                    <div class="card stat-card" style="border-top-color:#27AE60;">
                        <div class="card-body p-3">
                            <div class="stat-label mb-1">Terbayar</div>
                            <div style="font-family:'Playfair Display',serif; font-weight:700; color:#27AE60; font-size:1rem;">
                                Rp {{ number_format($totalBayar, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card stat-card" style="border-top-color:var(--red-primary);">
                        <div class="card-body p-3">
                            <div class="stat-label mb-1">Sisa</div>
                            <div style="font-family:'Playfair Display',serif; font-weight:700; color:var(--red-primary); font-size:1rem;">
                                Rp {{ number_format($pinjaman->sisa_pinjaman ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <div class="card stat-card" style="border-top-color:var(--neutral-400);">
                        <div class="card-body p-3">
                            <div class="stat-label mb-1">Total</div>
                            <div style="font-family:'Playfair Display',serif; font-weight:700; color:var(--text-primary); font-size:1rem;">
                                Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Riwayat Angsuran ── --}}
    <div class="card" style="border-top:3px solid #27AE60;">
        <div class="card-header d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;border-radius:6px;background:#E8F8ED;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-history" style="color:#27AE60;font-size:0.78rem;"></i>
            </div>
            Riwayat Pembayaran Angsuran
        </div>
        <div class="card-body p-0">
            @if($pinjaman->angsurans->isEmpty())
                <div class="text-center py-5 px-4">
                    <div style="width:56px;height:56px;border-radius:50%;background:var(--neutral-100);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="fas fa-money-bill-wave" style="font-size:1.3rem; color:var(--neutral-400);"></i>
                    </div>
                    <p style="color:var(--text-muted); font-size:0.85rem; margin:0;">Belum ada pembayaran angsuran.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">No</th>
                                <th>Tanggal Bayar</th>
                                <th class="text-end">Jumlah Bayar</th>
                                <th class="text-end px-4">Sisa Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjaman->angsurans as $index => $angsuran)
                            <tr>
                                <td class="px-4" style="color:var(--text-muted); font-size:0.8rem;">{{ $index + 1 }}</td>
                                <td style="font-size:0.85rem;">{{ $angsuran->tanggal_bayar->format('d/m/Y') }}</td>
                                <td class="text-end" style="font-weight:700; color:#27AE60;">
                                    Rp {{ number_format($angsuran->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-end px-4" style="color:var(--red-primary); font-weight:600;">
                                    Rp {{ number_format($angsuran->sisa_pinjaman, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:var(--neutral-100); font-weight:700;">
                                <td colspan="2" class="text-end px-4" style="font-size:0.82rem; color:var(--text-secondary);">Total Terbayar:</td>
                                <td class="text-end" style="color:#27AE60;">
                                    Rp {{ number_format($pinjaman->angsurans->sum('jumlah_bayar'), 0, ',', '.') }}
                                </td>
                                <td class="text-end px-4" style="color:var(--red-primary);">
                                    Rp {{ number_format($pinjaman->sisa_pinjaman ?? 0, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection