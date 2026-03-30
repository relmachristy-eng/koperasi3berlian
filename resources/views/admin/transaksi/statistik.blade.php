@extends('layouts.master')

@section('title', 'Statistik Transaksi')

@section('styles')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
    .summary-card {
        transition: transform 0.2s;
    }
    .summary-card:hover {
        transform: translateY(-5px);
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-pie me-2"></i>Statistik Transaksi
        </h2>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <!-- Filter Statistik -->
    <div class="card shadow mb-4">
        <div class="card-body">
            <form method="GET" action="{{ route('admin.transaksi.statistik') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label">Tahun</label>
                    <select name="year" class="form-select">
                        <option value="">Semua Tahun</option>
                        @for($i = date('Y'); $i >= date('Y') - 5; $i--)
                            <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>{{ $i }}</option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Bulan</label>
                    <select name="month" class="form-select">
                        <option value="">Semua Bulan</option>
                        @foreach(range(1, 12) as $m)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ date('F', mktime(0, 0, 0, $m, 1)) }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                    <a href="{{ route('admin.transaksi.statistik') }}" class="btn btn-secondary ms-2">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card bg-primary text-white shadow summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total Frekuensi Transaksi</h6>
                            <h3 class="mb-0">{{ number_format($totalTransaksi) }} Transaksi</h3>
                        </div>
                        <i class="fas fa-exchange-alt fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card bg-success text-white shadow summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total Perputaran Uang (Rupiah)</h6>
                            <h3 class="mb-0">Rp {{ number_format($totalNominal, 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-money-bill-wave fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Chart -->
    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Komposisi Transaksi Berdasarkan Jenis</h6>
                </div>
                <div class="card-body">
                    <div class="chart-pie pt-4 pb-2" style="position: relative; height:300px;">
                        <canvas id="transaksiChart"></canvas>
                    </div>
                    <div class="mt-4 text-center small">
                        @foreach($statistik as $stat)
                            <span class="mr-2">
                                @if($stat->jenis_transaksi == 'simpanan')
                                    <i class="fas fa-circle text-success"></i> Simpanan
                                @elseif($stat->jenis_transaksi == 'pinjaman')
                                    <i class="fas fa-circle text-primary"></i> Pinjaman
                                @else
                                    <i class="fas fa-circle text-warning"></i> Angsuran
                                @endif
                                (Rp {{ number_format($stat->total, 0, ',', '.') }})
                            </span>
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
    
    @foreach($statistik as $stat)
        labels.push("{{ ucfirst($stat->jenis_transaksi) }}");
        dataValues.push({{ $stat->total }});
        
        @if($stat->jenis_transaksi == 'simpanan')
            backgroundColors.push('#1cc88a'); // Success (Green)
        @elseif($stat->jenis_transaksi == 'pinjaman')
            backgroundColors.push('#4e73df'); // Primary (Blue)
        @else
            backgroundColors.push('#f6c23e'); // Warning (Yellow)
        @endif
    @endforeach
    
    // Fallback if no data
    if(dataValues.length === 0) {
        labels = ["Tidak ada data"];
        dataValues = [1];
        backgroundColors = ["#e3e6f0"];
    }

    var myPieChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: dataValues,
                backgroundColor: backgroundColors,
                hoverBorderColor: "rgba(234, 236, 244, 1)",
            }],
        },
        options: {
            maintainAspectRatio: false,
            tooltips: {
                backgroundColor: "rgb(255,255,255)",
                bodyFontColor: "#858796",
                borderColor: '#dddfeb',
                borderWidth: 1,
                xPadding: 15,
                yPadding: 15,
                displayColors: false,
                caretPadding: 10,
                callbacks: {
                    label: function(tooltipItem, data) {
                        var dataset = data.datasets[tooltipItem.datasetIndex];
                        var meta = dataset._meta[Object.keys(dataset._meta)[0]];
                        var total = meta.total;
                        var currentValue = dataset.data[tooltipItem.index];
                        
                        if(labels[0] === "Tidak ada data") return "Tidak ada data";
                        
                        var percentage = parseFloat((currentValue/total*100).toFixed(1));
                        return data.labels[tooltipItem.index] + ": Rp " + currentValue.toLocaleString('id-ID') + " (" + percentage + "%)";
                    }
                }
            },
            legend: {
                display: false
            },
            cutoutPercentage: 80,
        },
    });
});
</script>
@endsection
