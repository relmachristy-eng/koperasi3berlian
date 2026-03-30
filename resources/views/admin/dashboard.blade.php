@extends('layouts.master')

@section('title', 'Dashboard Admin')

@section('styles')
<style>
    /* Styling for Dashboard Cards */
    .dashboard-card {
        border: none;
        border-radius: 15px;
        transition: all 0.3s ease;
        overflow: hidden;
        position: relative;
    }
    
    .dashboard-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1) !important;
    }
    
    .dashboard-card::after {
        content: '';
        position: absolute;
        top: 0;
        right: 0;
        bottom: 0;
        left: 0;
        background: linear-gradient(rgba(255,255,255,0.1), rgba(255,255,255,0));
        pointer-events: none;
    }
    
    .dashboard-icon-bg {
        position: absolute;
        right: -20px;
        bottom: -20px;
        font-size: 8rem;
        opacity: 0.15;
        transform: rotate(-15deg);
        transition: all 0.3s ease;
    }
    
    .dashboard-card:hover .dashboard-icon-bg {
        transform: rotate(0deg) scale(1.1);
        opacity: 0.25;
    }

    /* Gradients */
    .bg-gradient-anggota { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); }
    .bg-gradient-simpanan { background: linear-gradient(135deg, #43e97b 0%, #38f9d7 100%); }
    .bg-gradient-pinjaman { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    .bg-gradient-lunas { background: linear-gradient(135deg, #b224ef 0%, #7579ff 100%); }
    
    /* Chart Containers */
    .chart-container-modern {
        position: relative;
        height: 320px;
        width: 100%;
    }
    
    /* Table Styling */
    .table-modern {
        border-collapse: separate;
        border-spacing: 0 8px;
    }
    
    .table-modern tbody tr {
        box-shadow: 0 2px 10px rgba(0,0,0,0.02);
        transition: all 0.2s;
    }
    
    .table-modern tbody tr:hover {
        transform: scale(1.01);
        box-shadow: 0 5px 15px rgba(0,0,0,0.05);
        background-color: #f8f9fc !important;
    }
    
    .table-modern td {
        border: none !important;
        vertical-align: middle;
        padding: 15px;
    }
    
    .table-modern th {
        border: none !important;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        color: #6c757d;
        font-weight: 700;
        padding: 15px;
    }
    
    .table-modern td:first-child, .table-modern th:first-child { border-radius: 10px 0 0 10px; }
    .table-modern td:last-child, .table-modern th:last-child { border-radius: 0 10px 10px 0; }
</style>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
@endsection

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800 fw-bold">
            <i class="fas fa-chart-pie text-primary me-2"></i>Dashboard Koperasi
        </h1>
        <div class="text-muted small">
            <i class="far fa-calendar-alt me-1"></i> Data diperbarui: {{ now()->format('d M Y, H:i') }}
        </div>
    </div>

    <!-- Statistik Cards -->
    <div class="row mb-4">
        <!-- Anggota Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card dashboard-card bg-gradient-anggota text-white shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col position-relative z-index-1">
                            <h6 class="text-white text-uppercase fw-bold mb-1 letter-spacing-1" style="font-size: 0.8rem;">
                                Total Anggota
                            </h6>
                            <h2 class="mb-0 fw-bold display-6">{{ number_format($totalAnggota) }}</h2>
                            <div class="mt-2 small">
                                <span class="bg-white text-primary rounded px-2 py-1 fw-bold"><i class="fas fa-arrow-up me-1"></i>Aktif</span>
                            </div>
                        </div>
                        <i class="fas fa-users dashboard-icon-bg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Simpanan Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card dashboard-card bg-gradient-simpanan text-white shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col position-relative z-index-1">
                            <h6 class="text-white text-uppercase fw-bold mb-1 letter-spacing-1" style="font-size: 0.8rem;">
                                Dana Simpanan
                            </h6>
                            <h3 class="mb-0 fw-bold">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</h3>
                            <div class="mt-2 small">
                                <span class="bg-white text-success rounded px-2 py-1 fw-bold"><i class="fas fa-piggy-bank me-1"></i>Total Dana</span>
                            </div>
                        </div>
                        <i class="fas fa-wallet dashboard-icon-bg"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pinjaman Aktif Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card dashboard-card bg-gradient-pinjaman text-white shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col position-relative z-index-1">
                            <h6 class="text-white text-uppercase fw-bold mb-1 letter-spacing-1" style="font-size: 0.8rem;">
                                Pinjaman Beredar
                            </h6>
                            <h3 class="mb-0 fw-bold text-dark">Rp {{ number_format($totalPinjamanAktif, 0, ',', '.') }}</h3>
                            <div class="mt-2 small">
                                <span class="bg-white text-danger rounded px-2 py-1 fw-bold"><i class="fas fa-chart-line me-1"></i>Kredit Aktif</span>
                            </div>
                        </div>
                        <i class="fas fa-hand-holding-usd dashboard-icon-bg text-dark"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pinjaman Lunas Card -->
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card dashboard-card bg-gradient-lunas text-white shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="row align-items-center">
                        <div class="col position-relative z-index-1">
                            <h6 class="text-white text-uppercase fw-bold mb-1 letter-spacing-1" style="font-size: 0.8rem;">
                                Pinjaman Selesai
                            </h6>
                            <h2 class="mb-0 fw-bold display-6">{{ number_format($totalPinjamanLunas) }}</h2>
                            <div class="mt-2 small">
                                <span class="bg-white text-info rounded px-2 py-1 fw-bold"><i class="fas fa-check-circle me-1"></i>Lunas</span>
                            </div>
                        </div>
                        <i class="fas fa-award dashboard-icon-bg"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik Section -->
    <div class="row mb-4">
        <!-- Grafik Simpanan -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-success">
                        <i class="fas fa-chart-area me-2"></i>Trend Simpanan (6 Bulan Terakhir)
                    </h6>
                    <a href="{{ route('admin.simpanan.index') }}" class="btn btn-sm btn-light rounded-pill">Data Simpanan</a>
                </div>
                <div class="card-body px-4">
                    <div class="chart-container-modern">
                        <canvas id="simpananChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

        <!-- Grafik Pinjaman -->
        <div class="col-xl-6 col-lg-6 mb-4">
            <div class="card shadow-sm border-0 h-100 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-danger">
                        <i class="fas fa-chart-bar me-2"></i>Trend Pencairan Pinjaman
                    </h6>
                    <a href="{{ route('admin.pinjaman.index') }}" class="btn btn-sm btn-light rounded-pill">Data Pinjaman</a>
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
            <div class="card shadow-sm border-0 rounded-4">
                <div class="card-header bg-white border-0 pt-4 pb-3 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-history me-2"></i>Aktivitas Transaksi Terbaru
                    </h6>
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-sm btn-primary text-white rounded-pill px-3">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body px-4 pt-0 pb-4">
                    <div class="table-responsive">
                        <table class="table table-modern">
                            <thead>
                                <tr>
                                    <th>Tanggal & Waktu</th>
                                    <th>Data Anggota</th>
                                    <th>Jenis Transaksi</th>
                                    <th class="text-end">Nominal</th>
                                    <th>Keterangan</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($transaksiTerbaru as $transaksi)
                                <tr>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $transaksi->tanggal ? $transaksi->tanggal->format('d M Y') : '-' }}</div>
                                        <div class="text-muted small">{{ $transaksi->created_at->format('H:i') }} WIB</div>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="bg-light rounded-circle p-2 me-3 text-primary d-flex align-items-center justify-content-center" style="width: 40px; height: 40px;">
                                                <i class="fas fa-user"></i>
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark">{{ $transaksi->anggota->user->name ?? 'Tidak Diketahui' }}</div>
                                                <div class="text-muted small">NIK: {{ $transaksi->anggota->nik ?? '-' }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($transaksi->jenis_transaksi == 'simpanan')
                                            <span class="badge bg-success bg-opacity-10 text-success border border-success rounded-pill px-3 py-2"><i class="fas fa-piggy-bank me-1"></i> Simpanan</span>
                                        @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                            <span class="badge bg-primary bg-opacity-10 text-primary border border-primary rounded-pill px-3 py-2"><i class="fas fa-hand-holding-usd me-1"></i> Pinjaman</span>
                                        @else
                                            <span class="badge bg-warning bg-opacity-10 text-warning border border-warning rounded-pill px-3 py-2 text-dark"><i class="fas fa-money-bill-wave me-1"></i> Angsuran</span>
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        <span class="fw-bold {{ $transaksi->jenis_transaksi == 'pinjaman' ? 'text-primary' : 'text-success' }}">
                                            @if($transaksi->jenis_transaksi == 'pinjaman') - @else + @endif
                                            Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                                        </span>
                                    </td>
                                    <td>
                                        <span class="text-gray-600">{{ \Illuminate\Support\Str::limit($transaksi->keterangan, 40) }}</span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5">
                                        <div class="text-center text-muted">
                                            <i class="fas fa-inbox fa-3x mb-3 text-gray-300"></i>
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
    Chart.defaults.font.family = "'Nunito', '-apple-system', 'system-ui', 'BlinkMacSystemFont', 'Segoe UI', 'Roboto', 'Helvetica Neue', 'Arial', 'sans-serif'";
    Chart.defaults.color = '#858796';

    // Data from Controller
    const simpananData = {!! json_encode($simpananPerBulan->pluck('total')) !!};
    const simpananLabels = {!! json_encode($simpananPerBulan->map(function($item) { 
        return ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agt", "Sep", "Okt", "Nov", "Des"][$item->bulan - 1] . " '" . substr((string)$item->tahun, 2); 
    })) !!};

    const pinjamanData = {!! json_encode($pinjamanPerBulan->pluck('total')) !!};
    const pinjamanLabels = {!! json_encode($pinjamanPerBulan->map(function($item) { 
        return ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agt", "Sep", "Okt", "Nov", "Des"][$item->bulan - 1] . " '" . substr((string)$item->tahun, 2); 
    })) !!};

    // Grafik Area Simpanan (Smooth Curve Area Chart)
    const simpananCtx = document.getElementById('simpananChart').getContext('2d');
    
    // Create gradient
    let gradientSimpanan = simpananCtx.createLinearGradient(0, 0, 0, 300);
    gradientSimpanan.addColorStop(0, 'rgba(28, 200, 138, 0.5)'); // success color
    gradientSimpanan.addColorStop(1, 'rgba(28, 200, 138, 0.05)');

    new Chart(simpananCtx, {
        type: 'line',
        data: {
            labels: simpananLabels.length ? simpananLabels : ['Bulan ini'],
            datasets: [{
                label: 'Dana Masuk (Rp)',
                data: simpananData.length ? simpananData : [0],
                fill: true,
                backgroundColor: gradientSimpanan,
                borderColor: 'rgb(28, 200, 138)',
                borderWidth: 3,
                pointBackgroundColor: 'rgb(28, 200, 138)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgb(28, 200, 138)',
                pointRadius: 4,
                pointHoverRadius: 6,
                tension: 0.4 // Smooth curve
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            plugins: {
                legend: { display: false },
                tooltip: {
                    backgroundColor: "rgb(255,255,255)",
                    titleColor: "#5a5c69",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Total: Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { maxTicksLimit: 7 }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] },
                    ticks: {
                        maxTicksLimit: 5,
                        padding: 10,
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

    // Grafik Bar Pinjaman (Rounded Bars)
    const pinjamanCtx = document.getElementById('pinjamanChart').getContext('2d');
    
    // Create gradient wrapper
    let gradientPinjaman = pinjamanCtx.createLinearGradient(0, 0, 0, 300);
    gradientPinjaman.addColorStop(0, 'rgba(78, 115, 223, 1)'); // primary text color
    gradientPinjaman.addColorStop(1, 'rgba(78, 115, 223, 0.7)');

    new Chart(pinjamanCtx, {
        type: 'bar',
        data: {
            labels: pinjamanLabels.length ? pinjamanLabels : ['Bulan ini'],
            datasets: [{
                label: 'Pencairan (Rp)',
                data: pinjamanData.length ? pinjamanData : [0],
                backgroundColor: gradientPinjaman,
                hoverBackgroundColor: 'rgba(78, 115, 223, 0.9)',
                borderColor: 'transparent',
                borderWidth: 0,
                borderRadius: 4, // Rounded tops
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
                    backgroundColor: "rgb(255,255,255)",
                    titleColor: "#5a5c69",
                    bodyColor: "#858796",
                    borderColor: '#dddfeb',
                    borderWidth: 1,
                    padding: 12,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Total: Rp ' + new Intl.NumberFormat('id-ID').format(context.raw);
                        }
                    }
                }
            },
            scales: {
                x: {
                    grid: { display: false, drawBorder: false },
                    ticks: { maxTicksLimit: 7 }
                },
                y: {
                    beginAtZero: true,
                    grid: { color: "rgb(234, 236, 244)", zeroLineColor: "rgb(234, 236, 244)", drawBorder: false, borderDash: [2], zeroLineBorderDash: [2] },
                    ticks: {
                        maxTicksLimit: 5,
                        padding: 10,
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