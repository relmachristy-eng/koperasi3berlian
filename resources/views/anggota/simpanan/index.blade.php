@extends('layouts.master')

@section('title', 'Riwayat Simpanan Saya')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }
    .summary-card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .summary-card:hover {
        transform: translateY(-5px);
    }
    .summary-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .table > tbody > tr:hover {
        background-color: #f8f9fa;
    }
    .badge-pokok {
        background-color: #4e73df;
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }
    .badge-wajib {
        background-color: #1cc88a;
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }
    .badge-sukarela {
        background-color: #36b9cc;
        color: white;
        padding: 5px 10px;
        border-radius: 20px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-piggy-bank me-2"></i>Riwayat Simpanan Saya
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('anggota.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Simpanan</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        @foreach($totalPerJenis as $item)
        <div class="col-md-4 mb-3">
            <div class="card summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-2">
                                @if($item->jenis_simpanan == 'pokok')
                                    <i class="fas fa-hand-holding-heart me-2 text-primary"></i>Simpanan Pokok
                                @elseif($item->jenis_simpanan == 'wajib')
                                    <i class="fas fa-calendar-check me-2 text-success"></i>Simpanan Wajib
                                @else
                                    <i class="fas fa-hand-holding-usd me-2 text-info"></i>Simpanan Sukarela
                                @endif
                            </h6>
                            <h4 class="mb-0 
                                @if($item->jenis_simpanan == 'pokok') text-primary
                                @elseif($item->jenis_simpanan == 'wajib') text-success
                                @else text-info
                                @endif
                            ">
                                Rp {{ number_format($item->total, 0, ',', '.') }}
                            </h4>
                        </div>
                        <div class="summary-icon 
                            @if($item->jenis_simpanan == 'pokok') bg-primary
                            @elseif($item->jenis_simpanan == 'wajib') bg-success
                            @else bg-info
                            @endif text-white">
                            @if($item->jenis_simpanan == 'pokok')
                                <i class="fas fa-hand-holding-heart"></i>
                            @elseif($item->jenis_simpanan == 'wajib')
                                <i class="fas fa-calendar-check"></i>
                            @else
                                <i class="fas fa-hand-holding-usd"></i>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Tombol Tambah Simpanan -->
    <div class="mb-3">
        <a href="{{ route('anggota.simpanan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus-circle me-2"></i>Ajukan Simpanan Baru
        </a>
    </div>

    <!-- Tabel Riwayat Simpanan -->
    <div class="card shadow">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-history me-2"></i>Riwayat Transaksi Simpanan
            </h6>
            <span class="badge bg-light text-dark">Total: {{ $simpanans->total() }} Transaksi</span>
        </div>
        <div class="card-body">
            @if($simpanans->isEmpty())
                <div class="text-center py-5">
                    <i class="fas fa-piggy-bank fa-4x mb-3 text-muted"></i>
                    <h5 class="text-muted">Belum ada riwayat simpanan</h5>
                    <p class="text-muted mb-3">Anda belum pernah melakukan simpanan</p>
                    <a href="{{ route('anggota.simpanan.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus-circle me-2"></i>Ajukan Simpanan Sekarang
                    </a>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-bordered table-hover">
                        <thead class="bg-light">
                            <tr>
                                <th>No</th>
                                <th>Tanggal</th>
                                <th>Jenis Simpanan</th>
                                <th class="text-end">Jumlah</th>
                                <th>Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($simpanans as $index => $simpanan)
                            <tr>
                                <td>{{ $simpanans->firstItem() + $index }}</td>
                                <td>{{ $simpanan->tanggal->format('d/m/Y') }}</td>
                                <td>
                                    @if($simpanan->jenis_simpanan == 'pokok')
                                        <span class="badge-pokok">
                                            <i class="fas fa-hand-holding-heart me-1"></i>Pokok
                                        </span>
                                    @elseif($simpanan->jenis_simpanan == 'wajib')
                                        <span class="badge-wajib">
                                            <i class="fas fa-calendar-check me-1"></i>Wajib
                                        </span>
                                    @else
                                        <span class="badge-sukarela">
                                            <i class="fas fa-hand-holding-usd me-1"></i>Sukarela
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end fw-bold text-primary">
                                    Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}
                                </td>
                                <td>
                                    @if($simpanan->created_at)
                                        <small class="text-muted">
                                            Dicatat: {{ $simpanan->created_at->format('d/m/Y H:i') }}
                                        </small>
                                    @else
                                        -
                                    @endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div class="d-flex justify-content-between align-items-center mt-3">
                    <div class="text-muted">
                        Menampilkan {{ $simpanans->firstItem() }} - {{ $simpanans->lastItem() }} 
                        dari {{ $simpanans->total() }} data
                    </div>
                    <div>
                        {{ $simpanans->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection