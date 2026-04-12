@extends('layouts.master')

@section('title', 'Dashboard Anggota')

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

    .glass-stat-card {
        background: rgba(255, 255, 255, 0.8);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
    }
    .glass-stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15);
        border-color: rgba(139, 92, 246, 0.3);
    }

    .resort-card {
        border-radius: 20px;
        border: 1px solid rgba(109, 40, 217, 0.2);
        box-shadow: 0 10px 30px rgba(109, 40, 217, 0.06);
        background: linear-gradient(135deg, rgba(109,40,217,0.04), rgba(217,70,239,0.02));
        transition: all 0.3s ease;
        overflow: hidden;
    }
    .resort-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 15px 40px rgba(109, 40, 217, 0.12);
        border-color: rgba(109, 40, 217, 0.35);
    }

    .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(139, 92, 246, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }
    .panel-header {
        background: rgba(139, 92, 246, 0.04);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: #1e293b;
    }

    .table-modern th {
        background: rgba(139, 92, 246, 0.02);
        color: #64748b;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
    }
    .table-modern td {
        vertical-align: middle;
        padding: 1rem;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
    }

    .badge-resort {
        background: rgba(109,40,217,0.1);
        color: #6D28D9;
        border: 1px solid rgba(109,40,217,0.2);
        padding: 3px 10px;
        border-radius: 6px;
        font-size: 0.78rem;
        font-weight: 700;
    }
    .badge-aktif {
        background: rgba(34,197,94,0.1);
        color: #16A34A;
        border: 1px solid rgba(34,197,94,0.2);
        padding: 5px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
    }
    .badge-nonaktif {
        background: rgba(220,53,69,0.1);
        color: #dc3545;
        border: 1px solid rgba(220,53,69,0.2);
        padding: 5px 14px;
        border-radius: 10px;
        font-size: 0.8rem;
        font-weight: 700;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">

    {{-- ══════════════════════════════════════
         PAGE HEADER
    ══════════════════════════════════════ --}}
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width:55px;height:55px;border-radius:16px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);color:white;display:flex;align-items:center;justify-content:center;font-size:1.5rem;box-shadow:0 8px 20px rgba(139,92,246,0.4);">
                <i class="fas fa-layer-group"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#1e293b;">Dashboard Utama</h2>
                <p class="mb-0" style="font-size:0.9rem;color:#64748b;margin-top:2px;">
                    Portal Finansial Koperasi Digital Tiga Berlian
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div style="text-align:right;">
                <p class="mb-0" style="font-size:0.75rem;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;font-weight:600;">Anggota Koperasi</p>
                <div style="font-weight:700;color:#6D28D9;font-size:1.1rem;">{{ Auth::user()->name }}</div>
            </div>
            <div style="background:white;border:1px solid rgba(139,92,246,0.15);border-radius:12px;padding:0.6rem 1rem;font-size:0.85rem;color:#64748b;display:flex;align-items:center;gap:8px;box-shadow:0 4px 10px rgba(0,0,0,0.02);">
                <i class="fas fa-calendar-alt" style="color:#6D28D9;"></i>
                {{ now()->translatedFormat('d F Y') }}
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════
         STAT CARDS
    ══════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Total Simpanan --}}
        <div class="col-md-4">
            <div class="card h-100 glass-stat-card position-relative overflow-hidden">
                <div class="card-body p-4" style="position:relative;z-index:1;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p style="font-size:0.85rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:8px;">Total Simpanan</p>
                            <h3 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#6D28D9;">
                                Rp {{ number_format($totalSimpanan, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div style="width:48px;height:48px;border-radius:12px;background:rgba(139,92,246,0.1);color:#6D28D9;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3" style="border-top:1px dashed rgba(139,92,246,0.2);">
                        <span style="font-size:0.75rem;color:#64748b;">
                            <i class="fas fa-circle me-1" style="color:#6D28D9;font-size:0.4rem;"></i> Akumulasi seluruh simpanan
                        </span>
                    </div>
                </div>
                <div style="position:absolute;right:-20px;bottom:-20px;width:100px;height:100px;background:linear-gradient(135deg,transparent,rgba(139,92,246,0.08));border-radius:50%;z-index:0;"></div>
            </div>
        </div>

        {{-- Total Pinjaman --}}
        <div class="col-md-4">
            <div class="card h-100 glass-stat-card position-relative overflow-hidden">
                <div class="card-body p-4" style="position:relative;z-index:1;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p style="font-size:0.85rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:8px;">Total Pinjaman</p>
                            <h3 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#D946EF;">
                                Rp {{ number_format($totalPinjaman, 0, ',', '.') }}
                            </h3>
                        </div>
                        <div style="width:48px;height:48px;border-radius:12px;background:rgba(217,70,239,0.1);color:#D946EF;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3" style="border-top:1px dashed rgba(217,70,239,0.2);">
                        <span style="font-size:0.75rem;color:#64748b;">
                            <i class="fas fa-circle me-1" style="color:#D946EF;font-size:0.4rem;"></i> Kredit keseluruhan
                        </span>
                    </div>
                </div>
                <div style="position:absolute;right:-20px;bottom:-20px;width:100px;height:100px;background:linear-gradient(135deg,transparent,rgba(217,70,239,0.08));border-radius:50%;z-index:0;"></div>
            </div>
        </div>

        {{-- Pinjaman Aktif --}}
        <div class="col-md-4">
            <div class="card h-100 glass-stat-card position-relative overflow-hidden">
                <div class="card-body p-4" style="position:relative;z-index:1;">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <p style="font-size:0.85rem;font-weight:600;color:#64748b;text-transform:uppercase;letter-spacing:0.05em;margin-bottom:8px;">Pinjaman Aktif</p>
                            <h3 class="mb-0" style="font-family:'Outfit',sans-serif;font-weight:800;color:#22D3EE;">
                                {{ $pinjamanAktif->count() }}
                                <span style="font-size:1rem;font-weight:500;color:#64748b;">berjalan</span>
                            </h3>
                        </div>
                        <div style="width:48px;height:48px;border-radius:12px;background:rgba(34,211,238,0.1);color:#22D3EE;display:flex;align-items:center;justify-content:center;font-size:1.3rem;">
                            <i class="fas fa-bolt"></i>
                        </div>
                    </div>
                    <div class="mt-4 pt-3" style="border-top:1px dashed rgba(34,211,238,0.2);">
                        <span style="font-size:0.75rem;color:#64748b;">
                            <i class="fas fa-circle me-1" style="color:#22D3EE;font-size:0.4rem;"></i> Sedang berlangsung
                        </span>
                    </div>
                </div>
                <div style="position:absolute;right:-20px;bottom:-20px;width:100px;height:100px;background:linear-gradient(135deg,transparent,rgba(34,211,238,0.08));border-radius:50%;z-index:0;"></div>
            </div>
        </div>
    </div>

    {{-- ══════════════════════════════════════
         RESORT CARD
    ══════════════════════════════════════ --}}
    @if($anggota->resort)
    <div class="resort-card mb-4 p-4">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">

            {{-- Kiri: ikon + info --}}
            <div class="d-flex align-items-center gap-4">
                <div style="width:60px;height:60px;border-radius:18px;background:linear-gradient(135deg,#6D28D9,#8B5CF6);color:white;display:flex;align-items:center;justify-content:center;font-size:1.5rem;box-shadow:0 8px 20px rgba(109,40,217,0.35);flex-shrink:0;">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <div>
                    <p class="mb-0" style="font-size:0.75rem;font-weight:700;text-transform:uppercase;letter-spacing:1.2px;color:#64748b;">Resort Penempatan Saya</p>
                    <h5 class="mb-1 mt-1" style="font-family:'Outfit',sans-serif;font-weight:800;color:#1e293b;font-size:1.15rem;">
                        {{ $anggota->resort->nama_resort }}
                    </h5>
                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <span class="badge-resort">
                            <i class="fas fa-hashtag me-1" style="font-size:0.65rem;"></i>{{ $anggota->resort->kode_resort }}
                        </span>
                        @if($anggota->resort->wilayah)
                        <span style="font-size:0.82rem;color:#64748b;">
                            <i class="fas fa-globe-asia me-1" style="color:#8B5CF6;"></i>{{ $anggota->resort->wilayah }}
                        </span>
                        @endif
                        @if($anggota->resort->keterangan)
                        <span style="font-size:0.8rem;color:#94a3b8;">
                            <i class="fas fa-info-circle me-1"></i>{{ $anggota->resort->keterangan }}
                        </span>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Kanan: status + tombol --}}
            <div class="d-flex align-items-center gap-3">
                @if($anggota->resort->is_active)
                    <span class="badge-aktif">
                        <i class="fas fa-check-circle me-1"></i>Resort Aktif
                    </span>
                @else
                    <span class="badge-nonaktif">
                        <i class="fas fa-ban me-1"></i>Resort Nonaktif
                    </span>
                @endif
            </div>
        </div>

        {{-- Garis dekorasi bawah --}}
        <div class="mt-3 pt-3" style="border-top:1px dashed rgba(109,40,217,0.15);">
            <div class="d-flex align-items-center gap-2" style="font-size:0.78rem;color:#94a3b8;">
                <i class="fas fa-users" style="color:#8B5CF6;"></i>
                Anda terdaftar sebagai anggota di resort ini.
                @if($anggota->tanggal_daftar)
                    Bergabung sejak <strong style="color:#6D28D9;">{{ $anggota->tanggal_daftar->format('d F Y') }}</strong>.
                @endif
            </div>
        </div>
    </div>
    @else
    {{-- Belum punya resort --}}
    <div class="mb-4 p-4" style="border-radius:20px;border:1px dashed rgba(220,53,69,0.3);background:rgba(220,53,69,0.03);">
        <div class="d-flex align-items-center gap-3">
            <div style="width:48px;height:48px;border-radius:14px;background:rgba(220,53,69,0.1);color:#dc3545;display:flex;align-items:center;justify-content:center;font-size:1.2rem;flex-shrink:0;">
                <i class="fas fa-exclamation-triangle"></i>
            </div>
            <div>
                <div style="font-weight:700;color:#1e293b;font-size:0.95rem;">Belum Ada Resort</div>
                <div style="font-size:0.83rem;color:#64748b;">Anda belum ditempatkan di resort manapun. Hubungi admin koperasi untuk informasi lebih lanjut.</div>
            </div>
        </div>
    </div>
    @endif

    {{-- ══════════════════════════════════════
         SIMPANAN & RIWAYAT TRANSAKSI
    ══════════════════════════════════════ --}}
    <div class="row g-4 mb-4">

        {{-- Distribusi Simpanan --}}
        <div class="col-md-5">
            <div class="card panel-card h-100">
                <div class="card-header panel-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:8px;background:#6D28D9;color:white;display:flex;align-items:center;justify-content:center;font-size:0.8rem;box-shadow:0 4px 10px rgba(109,40,217,0.4);">
                        <i class="fas fa-chart-pie"></i>
                    </div>
                    Distribusi Simpanan
                </div>
                <div class="card-body p-0">
                    @if($simpananPerJenis->isEmpty())
                        <div class="text-center py-5">
                            <div style="width:55px;height:55px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 12px;">
                                <i class="fas fa-piggy-bank" style="font-size:1.3rem;color:#cbd5e1;"></i>
                            </div>
                            <p style="color:#94a3b8;font-size:0.88rem;margin-bottom:0;">Belum ada simpanan</p>
                        </div>
                    @else
                    <div class="table-responsive">
                        <table class="table table-borderless table-modern mb-0">
                            <thead>
                                <tr>
                                    <th class="px-4">Kategori Simpanan</th>
                                    <th class="text-end px-4">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($simpananPerJenis as $simpanan)
                                <tr>
                                    <td class="px-4 text-capitalize">
                                        <div class="d-flex align-items-center gap-2">
                                            <div style="width:8px;height:8px;border-radius:50%;background:linear-gradient(135deg,#6D28D9,#D946EF);flex-shrink:0;"></div>
                                            {{ $simpanan->jenis_simpanan }}
                                        </div>
                                    </td>
                                    <td class="text-end px-4" style="font-weight:700;color:#1e293b;">
                                        Rp {{ number_format($simpanan->total, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Riwayat Transaksi --}}
        <div class="col-md-7">
            <div class="card panel-card h-100">
                <div class="card-header panel-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:8px;background:#D946EF;color:white;display:flex;align-items:center;justify-content:center;font-size:0.8rem;box-shadow:0 4px 10px rgba(217,70,239,0.4);">
                        <i class="fas fa-history"></i>
                    </div>
                    Riwayat Transaksi Terbaru
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-borderless table-modern mb-0" style="min-width:500px;">
                            <thead>
                                <tr>
                                    <th class="px-4">Tanggal</th>
                                    <th>Jenis Mutasi</th>
                                    <th class="text-end px-4">Jumlah Dana</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($riwayatTransaksi as $transaksi)
                                <tr>
                                    <td class="px-4" style="font-size:0.85rem;color:#64748b;">
                                        {{ \Carbon\Carbon::parse($transaksi->tanggal ?? $transaksi->created_at)->format('d M Y') }}
                                    </td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'simpanan')
                                            <span style="display:inline-block;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;background:rgba(34,197,94,0.1);color:#16A34A;">
                                                <i class="fas fa-arrow-down me-1"></i> Deposit Simpanan
                                            </span>
                                        @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                            <span style="display:inline-block;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;background:rgba(239,68,68,0.1);color:#DC2626;">
                                                <i class="fas fa-arrow-up me-1"></i> Pencairan Pinjaman
                                            </span>
                                        @else
                                            <span style="display:inline-block;padding:4px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;background:rgba(14,165,233,0.1);color:#0284C7;">
                                                <i class="fas fa-sync-alt me-1"></i> Angsuran
                                            </span>
                                        @endif
                                    </td>
                                    <td class="text-end px-4" style="font-weight:700;color:#1e293b;">
                                        Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-5">
                                        <div style="width:60px;height:60px;border-radius:50%;background:#f1f5f9;display:flex;align-items:center;justify-content:center;margin:0 auto 15px;">
                                            <i class="fas fa-folder-open" style="font-size:1.5rem;color:#cbd5e1;"></i>
                                        </div>
                                        <p style="color:#94a3b8;font-size:0.9rem;margin-bottom:0;">Belum ada riwayat transaksi</p>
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

    {{-- ══════════════════════════════════════
         RINCIAN PINJAMAN AKTIF
    ══════════════════════════════════════ --}}
    @if($pinjamanAktif->count() > 0)
    <div class="card panel-card mb-4" style="border-top:4px solid #6D28D9;">
        <div class="card-header panel-header d-flex align-items-center justify-content-between bg-white">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:8px;background:rgba(109,40,217,0.1);color:#6D28D9;display:flex;align-items:center;justify-content:center;font-size:0.8rem;">
                    <i class="fas fa-file-invoice-dollar"></i>
                </div>
                Rincian Pinjaman Aktif
            </div>
            <span style="background:rgba(34,211,238,0.1);color:#0369A1;padding:4px 12px;border-radius:20px;font-size:0.8rem;font-weight:600;">
                {{ $pinjamanAktif->count() }} Data Aktif
            </span>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-modern mb-0">
                    <thead>
                        <tr>
                            <th class="px-4">Tgl Pengajuan</th>
                            <th>Plafon Pinjaman</th>
                            <th>Bunga</th>
                            <th>Total Kewajiban</th>
                            <th>Sisa Tagihan</th>
                            <th>Angsuran/Bulan</th>
                            <th class="pe-4">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($pinjamanAktif as $pinjaman)
                        <tr>
                            <td class="px-4 py-3" style="font-size:0.85rem;">
                                {{ $pinjaman->tanggal_pengajuan->format('d M Y') }}
                            </td>
                            <td class="py-3" style="font-weight:600;">
                                Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="py-3">
                                <span style="background:rgba(109,40,217,0.08);color:#6D28D9;padding:3px 8px;border-radius:6px;font-size:0.8rem;font-weight:600;">
                                    {{ $pinjaman->bunga_persen ?? '-' }}%
                                </span>
                            </td>
                            <td class="py-3">
                                Rp {{ number_format($pinjaman->total_bayar ?? $pinjaman->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="py-3" style="color:#D946EF;font-weight:700;">
                                Rp {{ number_format($pinjaman->sisa_pinjaman ?? $pinjaman->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="py-3" style="font-weight:600;">
                                Rp {{ number_format($pinjaman->angsuran_per_bulan ?? 0, 0, ',', '.') }}
                            </td>
                            <td class="pe-4 py-3">
                                <span style="display:inline-block;padding:5px 12px;border-radius:20px;font-size:0.75rem;font-weight:600;background:linear-gradient(135deg,#22C55E,#16A34A);color:white;box-shadow:0 4px 10px rgba(34,197,94,0.3);">
                                    Sedang Berjalan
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