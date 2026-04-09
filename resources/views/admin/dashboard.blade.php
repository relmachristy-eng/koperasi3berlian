@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('styles')
<style>
    /* Styling for Dashboard Cards */
    .dashboard-header {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.05));
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(139, 92, 246, 0.2);
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.05);
    }
    
    .dashboard-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 20px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
        overflow: hidden;
        position: relative;
    }
    
    .dashboard-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15);
        border-color: rgba(139, 92, 246, 0.3);
    }
    
    .dashboard-card::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background: linear-gradient(rgba(255,255,255,0.1), rgba(255,255,255,0));
        pointer-events: none;
    }
    
    .dashboard-icon-bg {
        position: absolute;
        right: -15px;
        bottom: -15px;
        font-size: 7rem;
        opacity: 0.08;
        transform: rotate(-15deg);
        transition: all 0.3s ease;
    }
    
    .dashboard-card:hover .dashboard-icon-bg {
        transform: rotate(0deg) scale(1.1);
        opacity: 0.15;
    }

    /* Gradients for numbers/headers */
    .text-gradient-purple {
        background: linear-gradient(135deg, var(--violet-600), var(--fuchsia-500));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }
    
    .text-gradient-cyan {
        background: linear-gradient(135deg, var(--cyan-400), var(--violet-500));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    /* Chart Containers */
    .chart-container-modern {
        position: relative;
        height: 320px;
        width: 100%;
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
        color: var(--purple-deep);
    }

    /* Table Styling */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
        margin-bottom: 0;
    }
    
    .table-modern tbody tr {
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        transition: all 0.2s;
    }
    
    .table-modern tbody tr:hover {
        transform: scale(1.0);
        box-shadow: 0 5px 15px rgba(139, 92, 246, 0.08);
        background-color: #fcfbfe !important;
    }
    
    .table-modern td {
        border: none !important;
        vertical-align: middle;
        padding: 15px;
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
    }
    
    .table-modern td:first-child, .table-modern th:first-child { border-radius: 10px 0 0 10px; }
    .table-modern td:last-child, .table-modern th:last-child { border-radius: 0 10px 10px 0; }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
<div class="container-fluid pt-3 pb-5 px-4">
    
    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-600), var(--fuchsia-500)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Control Panel Utama</h2>
                <p class="mb-0" style="font-size: 0.9rem; color: var(--text-muted); margin-top: 2px;">
                    Sistem Manajemen Pusat Koperasi Tiga Berlian
                </p>
            </div>
        </div>
        <div class="d-flex align-items-center gap-3">
            <div style="text-align: right;">
                <p class="mb-0" style="font-size: 0.75rem; color: var(--text-muted); text-transform: uppercase; letter-spacing: 0.05em; font-weight: 600;">Status Sistem</p>
                <div style="font-weight: 700; color: var(--violet-500); font-size: 1.1rem;"><i class="fas fa-circle text-success" style="font-size: 0.5rem; vertical-align: middle;"></i> Aktif & Optimal</div>
            </div>
            <div style="background: white; border: 1px solid var(--purple-pale); border-radius: 12px; padding: 0.6rem 1rem; font-size: 0.85rem; color: var(--text-muted); display: flex; align-items: center; gap: 8px; box-shadow: 0 4px 10px rgba(0,0,0,0.02);">
                <i class="far fa-clock" style="color: var(--violet-500);"></i>
                {{ now()->format('d M Y, H:i') }}
            </div>
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <!-- Anggota Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center mb-3">
                        <div class="col-12 z-index-1">
                            <h6 class="text-uppercase fw-bold mb-1 letter-spacing-1 text-muted" style="font-size: 0.75rem;">
                                Total Anggota
                            </h6>
                            <h2 class="mb-0 fw-bold display-6" style="color: var(--violet-600); font-family: 'Outfit', sans-serif;">{{ number_format($totalAnggota) }}</h2>
                        </div>
                    </div>
                    <div class="small z-index-1">
                        <span style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); border-radius: 8px; padding: 4px 10px; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-users me-1"></i> Data Tercatat
                        </span>
                    </div>
                    <i class="fas fa-users dashboard-icon-bg" style="color: var(--violet-500);"></i>
                </div>
            </div>
        </div>

        <!-- Simpanan Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center mb-3">
                        <div class="col-12 z-index-1">
                            <h6 class="text-uppercase fw-bold mb-1 letter-spacing-1 text-muted" style="font-size: 0.75rem;">
                                Total Simpanan
                            </h6>
                            <h3 class="mb-0 fw-bold" style="color: var(--fuchsia-500); font-family: 'Outfit', sans-serif;">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                    <div class="small z-index-1">
                        <span style="background: rgba(217, 70, 239, 0.1); color: var(--fuchsia-500); border-radius: 8px; padding: 4px 10px; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-piggy-bank me-1"></i> Dana Mengendap
                        </span>
                    </div>
                    <i class="fas fa-wallet dashboard-icon-bg" style="color: var(--fuchsia-500);"></i>
                </div>
            </div>
        </div>

        <!-- Pinjaman Aktif Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center mb-3">
                        <div class="col-12 z-index-1">
                            <h6 class="text-uppercase fw-bold mb-1 letter-spacing-1 text-muted" style="font-size: 0.75rem;">
                                Pinjaman Beredar
                            </h6>
                            <h3 class="mb-0 fw-bold text-gradient-cyan" style="font-family: 'Outfit', sans-serif;">Rp {{ number_format($totalPinjamanAktif, 0, ',', '.') }}</h3>
                        </div>
                    </div>
                    <div class="small z-index-1">
                        <span style="background: rgba(34, 211, 238, 0.1); color: #0284C7; border-radius: 8px; padding: 4px 10px; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-chart-line me-1"></i> Kredit Aktif
                        </span>
                    </div>
                    <i class="fas fa-hand-holding-usd dashboard-icon-bg" style="color: var(--cyan-400);"></i>
                </div>
            </div>
        </div>

        <!-- Pinjaman Lunas Card -->
        <div class="col-xl-3 col-md-6">
            <div class="card dashboard-card h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center mb-3">
                        <div class="col-12 z-index-1">
                            <h6 class="text-uppercase fw-bold mb-1 letter-spacing-1 text-muted" style="font-size: 0.75rem;">
                                Pinjaman Selesai
                            </h6>
                            <h2 class="mb-0 fw-bold display-6" style="color: #10B981; font-family: 'Outfit', sans-serif;">{{ number_format($totalPinjamanLunas) }}</h2>
                        </div>
                    </div>
                    <div class="small z-index-1">
                        <span style="background: rgba(16, 185, 129, 0.1); color: #059669; border-radius: 8px; padding: 4px 10px; font-weight: 600; font-size: 0.8rem;">
                            <i class="fas fa-check-circle me-1"></i> Telah Dilunasi
                        </span>
                    </div>
                    <i class="fas fa-award dashboard-icon-bg" style="color: #10B981;"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Section -->
    <div class="row g-4 mb-4">
        <!-- Grafik Simpanan -->
        <div class="col-xl-6 col-lg-6">
            <div class="card panel-card h-100">
                <div class="card-header panel-header d-flex justify-content-between align-items-center">
                    <span class="d-flex align-items-center">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; margin-right: 10px;">
                            <i class="fas fa-chart-area"></i>
                        </div>
                        Trend Simpanan (6 Bulan)
                    </span>
                    <a href="{{ route('admin.simpanan.index') }}" class="btn btn-sm" style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); font-weight: 600; border-radius: 8px;">Detail Data</a>
                </div>
                <div class="card-body px-4">
                    <div class="chart-container-modern">
                        <canvas id="simpananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Pinjaman -->
        <div class="col-xl-6 col-lg-6">
            <div class="card panel-card h-100">
                <div class="card-header panel-header d-flex justify-content-between align-items-center">
                    <span class="d-flex align-items-center">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--fuchsia-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; margin-right: 10px;">
                            <i class="fas fa-chart-bar"></i>
                        </div>
                        Trend Pencairan Pinjaman
                    </span>
                    <a href="{{ route('admin.pinjaman.index') }}" class="btn btn-sm" style="background: rgba(217, 70, 239, 0.1); color: var(--fuchsia-500); font-weight: 600; border-radius: 8px;">Detail Kredit</a>
                </div>
                <div class="card-body px-4">
                    <div class="chart-container-modern">
                        <canvas id="pinjamanChart"></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Transaksi Terbaru -->
    <div class="row">
        <div class="col-12">
            <div class="card panel-card">
                <div class="card-header panel-header d-flex justify-content-between align-items-center">
                    <span class="d-flex align-items-center">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--cyan-400); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; margin-right: 10px;">
                            <i class="fas fa-history"></i>
                        </div>
                        Aktivitas Transaksi Skala Besar
                    </span>
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; font-weight: 600; border-radius: 8px;">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive px-3 pb-3 pt-2">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th class="ps-3">Tanggal & Waktu</th>
                                    <th>Data Anggota</th>
                                    <th>Jenis Transaksi</th>
                                    <th class="text-end">Nominal</th>
                                    <th class="pe-3">Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksiTerbaru as $transaksi)
                                <tr>
                                    <td class="ps-3">
                                        <div class="fw-bold" style="color: var(--text-primary); font-size: 0.85rem;">{{ $transaksi->tanggal ? $transaksi->tanggal->format('d M Y') : '-' }}</div>
                                        <div class="text-muted" style="font-size: 0.75rem;">{{ $transaksi->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 36px; height: 36px; background: rgba(139, 92, 246, 0.1); color: var(--violet-600);">
                                                <i class="fas fa-user font-size-sm"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold" style="color: var(--violet-600); font-size: 0.85rem;">{{ $transaksi->anggota->user->name ?? 'Tidak Diketahui' }}</div>
                                                <div class="text-muted" style="font-size: 0.75rem;">NIK: {{ $transaksi->anggota->nik ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'simpanan')
                                            <span style="font-size: 0.75rem; padding: 4px 10px; border-radius: 12px; background: rgba(34, 197, 94, 0.1); color: #16A34A; font-weight: 600;"><i class="fas fa-piggy-bank me-1"></i> Simpanan</span>
                                        @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                            <span style="font-size: 0.75rem; padding: 4px 10px; border-radius: 12px; background: rgba(239, 68, 68, 0.1); color: #DC2626; font-weight: 600;"><i class="fas fa-hand-holding-usd me-1"></i> Pinjaman</span>
                                        @else
                                            <span style="font-size: 0.75rem; padding: 4px 10px; border-radius: 12px; background: rgba(14, 165, 233, 0.1); color: #0284C7; font-weight: 600;"><i class="fas fa-money-bill-wave me-1"></i> Angsuran</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold" style="color: {{ $transaksi->jenis_transaksi == 'pinjaman' ? 'var(--fuchsia-500)' : 'var(--violet-600)' }};">
                                            @if($transaksi->jenis_transaksi == 'pinjaman') - @else + @endif
                                            Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td class="pe-3">
                                        <span style="color: var(--text-muted); font-size: 0.85rem;">{{ \Illuminate\Support\Str::limit($transaksi->keterangan, 40) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-center text-muted">
                                            <div style="width: 60px; height: 60px; border-radius: 50%; background: var(--bg-body); display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                                                <i class="fas fa-folder-open" style="font-size: 1.5rem; color: #cbd5e1;"></i>
                                            </div>
                                            <p class="mb-0">Belum ada aktivitas transaksi terbaru.</p>
                                        </div>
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
</div>

@push('scripts')
<script>
    // Format Month Names
    const monthNames = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agt", "Sep", "Okt", "Nov", "Des"];
    
    // Set default Chart.js defaults
    Chart.defaults.font.family = "'DM Sans', sans-serif";
    Chart.defaults.color = '#94A3B8';

    // Data from Controller
    const simpananData = {!! json_encode($simpananPerBulan->pluck('total')) !!};
    const simpananLabels = {!! json_encode($simpananPerBulan->map(function($item) { 
        return ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agt", "Sep", "Okt", "Nov", "Des"][$item->bulan - 1] . " '" . substr((string)$item->tahun, 2); 
    })) !!};

    const pinjamanData = {!! json_encode($pinjamanPerBulan->pluck('total')) !!};
    const pinjamanLabels = {!! json_encode($pinjamanPerBulan->map(function($item) { 
        return ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agt", "Sep", "Okt", "Nov", "Des"][$item->bulan - 1] . " '" . substr((string)$item->tahun, 2); 
    })) !!};

    // Grafik Area Simpanan
    const simpananCtx = document.getElementById('simpananChart').getContext('2d');
    let gradientSimpanan = simpananCtx.createLinearGradient(0, 0, 0, 300);
    gradientSimpanan.addColorStop(0, 'rgba(139, 92, 246, 0.4)'); // violet
    gradientSimpanan.addColorStop(1, 'rgba(139, 92, 246, 0.05)');

    new Chart(simpananCtx, {
        type: 'line',
        data: {
            labels: simpananLabels.length ? simpananLabels : ['Bulan ini'],
            datasets: [{
                label: 'Dana Masuk (Rp)',
                data: simpananData.length ? simpananData : [0],
                fill: true,
                backgroundColor: gradientSimpanan,
                borderColor: '#8B5CF6',
                borderWidth: 3,
                pointBackgroundColor: '#8B5CF6',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: '#8B5CF6',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.4
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "rgba(15, 23, 42, 0.9)",
                    titleColor: "#fff",
                    bodyColor: "#CBD5E1",
                    padding: 12,
                    displayColors: false,
                    callbacks: { label: function(context) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw); } }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: "rgba(148, 163, 184, 0.1)", borderDash: [4] },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                            return 'Rp ' + value;
                        }
                    }
                }
            }
        }
    });

    // Grafik Bar Pinjaman
    const pinjamanCtx = document.getElementById('pinjamanChart').getContext('2d');
    let gradientPinjaman = pinjamanCtx.createLinearGradient(0, 0, 0, 300);
    gradientPinjaman.addColorStop(0, 'rgba(217, 70, 239, 0.8)'); // Fuchsia
    gradientPinjaman.addColorStop(1, 'rgba(217, 70, 239, 0.2)');

    new Chart(pinjamanCtx, {
        type: 'bar',
        data: {
            labels: pinjamanLabels.length ? pinjamanLabels : ['Bulan ini'],
            datasets: [{
                label: 'Pencairan (Rp)',
                data: pinjamanData.length ? pinjamanData : [0],
                backgroundColor: gradientPinjaman,
                hoverBackgroundColor: 'rgba(217, 70, 239, 1)',
                borderColor: 'transparent',
                borderRadius: 6,
                barPercentage: 0.6,
                categoryPercentage: 0.8
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "rgba(15, 23, 42, 0.9)",
                    titleColor: "#fff",
                    bodyColor: "#CBD5E1",
                    padding: 12,
                    displayColors: false,
                    callbacks: { label: function(context) { return 'Rp ' + new Intl.NumberFormat('id-ID').format(context.raw); } }
                }
            },
            scales: {
                x: { grid: { display: false } },
                y: {
                    beginAtZero: true,
                    grid: { color: "rgba(148, 163, 184, 0.1)", borderDash: [4] },
                    ticks: {
                        callback: function(value) {
                            if (value >= 1000000) return 'Rp ' + (value / 1000000) + ' Jt';
                            if (value >= 1000) return 'Rp ' + (value / 1000) + ' Rb';
                            return 'Rp ' + value;
                        }
                    }
                }
            }
        }
    });
</script>
@endpush
@endsection