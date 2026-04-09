@extends('layouts.master')

@section('title', 'Statistik Rekam Transaksi')

@section('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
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
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: var(--purple-deep);
    }

    .stat-card {
        border-radius: 20px;
        position: relative;
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        border: none;
        padding: 2rem;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(139, 92, 246, 0.15) !important;
    }

    .stat-card::after {
        content: '';
        position: absolute;
        top: 0; right: 0; bottom: 0; left: 0;
        background: url('data:image/svg+xml;utf8,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.1)"/></svg>') center center/cover;
        opacity: 0.6;
        pointer-events: none;
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
        background: rgba(255, 255, 255, 0.8);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--violet-500);
        box-shadow: 0 0 0 0.25rem rgba(139, 92, 246, 0.25);
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">
    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-chart-pie"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Statistik Analitik Transaksi</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 mt-1" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--violet-500); text-decoration: none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.transaksi.index') }}" style="color: var(--violet-500); text-decoration: none;">Transaksi</a></li>
                        <li class="breadcrumb-item active" style="color: var(--text-muted);">Statistik & Laporan</li>
                    </ol>
                </nav>
            </div>
        </div>
        <a href="{{ route('admin.transaksi.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600;">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    <!-- Filter Statistik -->
    <div class="card panel-card mb-4" style="background: rgba(139, 92, 246, 0.02); border: 1px solid rgba(139, 92, 246, 0.15);">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.transaksi.statistik') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label" style="font-weight: 600; color: var(--text-primary);"><i class="far fa-calendar-alt me-1 text-muted"></i> Tahun Pembukuan</label>
                    <select name="year" class="form-select">
                        <option value="">Semua Tahun Aktif</option>
                        @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                            <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label" style="font-weight: 600; color: var(--text-primary);"><i class="far fa-calendar me-1 text-muted"></i> Bulan Pembukuan</label>
                    <select name="month" class="form-select">
                        <option value="">Sepanjang Tahun (Semua Bulan)</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex gap-2">
                    <button class="btn" type="submit" style="background: var(--violet-500); color: white; border-radius: 12px; font-weight: 600; padding: 0.75rem 1.5rem; flex: 1;">
                        <i class="fas fa-filter me-2"></i> Terapkan Filter
                    </button>
                    <a href="{{ route('admin.transaksi.statistik') }}" class="btn" style="background: rgba(245, 158, 11, 0.1); color: #D97706; border-radius: 12px; font-weight: 600; padding: 0.75rem 1.5rem;">
                        <i class="fas fa-sync-alt"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-5 g-4">
        <div class="col-md-6">
            <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white;">
                <div class="card-body p-0">
                    <div class="d-flex justify-content-between align-items-center position-relative" style="z-index: 2;">
                        <div>
                            <h6 style="color: rgba(255,255,255,0.8); font-weight: 600; letter-spacing: 1px; font-size: 0.9rem; margin-bottom: 0.5rem; text-transform: uppercase;">
                                Total Frekuensi Transaksi
                            </h6>
                            <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 2.5rem;">
                                {{ number_format($totalTransaksi) }} <span style="font-size: 1.2rem; font-weight: 500; opacity: 0.8;">Aktivitas</span>
                            </h2>
                        </div>
                        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
                            <i class="fas fa-exchange-alt fa-2x" style="color: white; opacity: 0.9;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card stat-card shadow-sm" style="background: linear-gradient(135deg, #059669, #10B981); color: white;">
                <div class="card-body p-0">
                    <div class="d-flex justify-content-between align-items-center position-relative" style="z-index: 2;">
                        <div>
                            <h6 style="color: rgba(255,255,255,0.8); font-weight: 600; letter-spacing: 1px; font-size: 0.9rem; margin-bottom: 0.5rem; text-transform: uppercase;">
                                Total Perputaran Nominal (Rupiah)
                            </h6>
                            <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; font-size: 2.5rem;">
                                Rp {{ number_format($totalNominal, 0, ',', '.') }}
                            </h2>
                        </div>
                        <div style="width: 80px; height: 80px; background: rgba(255,255,255,0.2); border-radius: 20px; display: flex; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
                            <i class="fas fa-money-bill-wave fa-2x" style="color: white; opacity: 0.9;"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row">
        <div class="col-xl-9 col-lg-10 mx-auto">
            <div class="card panel-card">
                <div class="card-header panel-header d-flex justify-content-between align-items-center" style="padding: 1.5rem 2rem;">
                    <div>
                        <i class="fas fa-chart-donut me-2 text-muted"></i>
                        <span style="font-size: 1.1rem;">Pemetaan Komposisi Transaksi Berdasarkan Jenis</span>
                    </div>
                </div>
                <div class="card-body p-5">
                    <div class="chart-pie mb-4" style="position: relative; height:350px;">
                        <canvas id="transaksiChart"></canvas>
                    </div>
                    <div class="mt-5 text-center d-flex flex-wrap justify-content-center gap-4">
                        @foreach($statistik as $stat)
                            <div class="d-flex align-items-center p-3" style="background: rgba(139, 92, 246, 0.03); border: 1px solid rgba(139, 92, 246, 0.1); border-radius: 15px;">
                                @if($stat->jenis_transaksi == 'simpanan')
                                    <div style="width: 15px; height: 15px; background: #10B981; border-radius: 5px; margin-right: 12px; box-shadow: 0 2px 5px rgba(16, 185, 129, 0.4);"></div>
                                    <div class="text-start">
                                        <div class="fw-bold" style="color: var(--text-primary);">Simpanan</div>
                                        <div style="color: #059669; font-weight: 700; font-family: monospace;">Rp {{ number_format($stat->total, 0, ',', '.') }}</div>
                                    </div>
                                @elseif($stat->jenis_transaksi == 'pinjaman')
                                    <div style="width: 15px; height: 15px; background: var(--violet-500); border-radius: 5px; margin-right: 12px; box-shadow: 0 2px 5px rgba(139, 92, 246, 0.4);"></div>
                                    <div class="text-start">
                                        <div class="fw-bold" style="color: var(--text-primary);">Pinjaman</div>
                                        <div style="color: var(--violet-600); font-weight: 700; font-family: monospace;">Rp {{ number_format($stat->total, 0, ',', '.') }}</div>
                                    </div>
                                @else
                                    <div style="width: 15px; height: 15px; background: #F59E0B; border-radius: 5px; margin-right: 12px; box-shadow: 0 2px 5px rgba(245, 158, 11, 0.4);"></div>
                                    <div class="text-start">
                                        <div class="fw-bold" style="color: var(--text-primary);">Angsuran</div>
                                        <div style="color: #D97706; font-weight: 700; font-family: monospace;">Rp {{ number_format($stat->total, 0, ',', '.') }}</div>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    var ctx = document.getElementById("transaksiChart");
    
    // Prepare data
    var labels = [];
    var dataValues = [];
    var backgroundColors = [];
    var hoverColors = [];
    
    @foreach($statistik as $stat)
        labels.push("{{ ucfirst($stat->jenis_transaksi) }}");
        dataValues.push({{ $stat->total }});
        
        @if($stat->jenis_transaksi == 'simpanan')
            backgroundColors.push('#10B981'); // Emerald 500
            hoverColors.push('#059669');
        @elseif($stat->jenis_transaksi == 'pinjaman')
            backgroundColors.push('#8B5CF6'); // Violet 500
            hoverColors.push('#6D28D9');
        @else
            backgroundColors.push('#F59E0B'); // Amber 500
            hoverColors.push('#D97706');
        @endif
    @endforeach
    
    // Fallback if no data
    if(dataValues.length === 0) {
        labels = ["Tidak ada rekaman data"];
        dataValues = [1];
        backgroundColors = ["#E2E8F0"];
        hoverColors = ["#CBD5E1"];
    }

    var myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: dataValues,
                backgroundColor: backgroundColors,
                hoverBackgroundColor: hoverColors,
                hoverBorderColor: "#ffffff",
                borderWidth: 5,
                borderColor: "#ffffff"
            }],
        },
        options: {
            maintainAspectRatio: false,
            layout: {
                padding: { left: 10, right: 10, top: 10, bottom: 10 }
            },
            tooltips: {
                backgroundColor: "rgba(255,255,255,0.95)",
                bodyFontColor: "#1E293B",
                borderColor: 'rgba(139, 92, 246, 0.2)',
                borderWidth: 1,
                xPadding: 15,    
                yPadding: 15,
                displayColors: true,
                caretPadding: 10,
                titleFontColor: '#64748B',
                titleFontSize: 13,
                bodyFontSize: 14,
                bodyFontStyle: 'bold',
                callbacks: {
                    label: function(tooltipItem, data) {
                        var dataset = data.datasets[tooltipItem.datasetIndex];
                        var meta = dataset._meta[Object.keys(dataset._meta)[0]];
                        var total = meta.total;
                        var currentValue = dataset.data[tooltipItem.index];
                        
                        if(labels[0] === "Tidak ada rekaman data") return "Kosong";
                        
                        var percentage = parseFloat((currentValue/total*100).toFixed(1));
                        return " Rp " + currentValue.toLocaleString('id-ID') + " (" + percentage + "%)";
                    }
                }
            },
            legend: {
                display: false
            },
            cutoutPercentage: 75,
            animation: {
                animateScale: true,
                animateRotate: true
            }
        },
    });
});
</script>
@endsection
