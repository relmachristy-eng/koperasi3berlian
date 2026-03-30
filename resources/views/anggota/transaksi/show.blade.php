@extends('layouts.master')

@section('title', 'Detail Transaksi Saya')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0 text-gray-800">
            <i class="fas fa-receipt me-2"></i>Detail Transaksi Saya
        </h2>
        <a href="{{ route('anggota.transaksi.index') }}" class="btn btn-secondary shadow-sm">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-success text-white d-flex align-items-center">
                    <i class="fas fa-file-invoice-dollar fa-lg me-3"></i>
                    <h6 class="m-0 font-weight-bold">
                        Informasi Detail Transaksi #TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}
                    </h6>
                </div>
                <div class="card-body p-4">
                    <div class="row mb-4">
                        <div class="col-md-6 mb-3 mb-md-0">
                            <h6 class="font-weight-bold text-gray-800 mb-1">Diterbitkan Untuk:</h6>
                            <div class="text-gray-600">{{ $transaksi->anggota->user->name }}</div>
                            <div class="text-gray-600">NIK: {{ $transaksi->anggota->nik }}</div>
                        </div>
                        <div class="col-md-6 text-md-end">
                            <h6 class="font-weight-bold text-gray-800 mb-1">Informasi Transaksi:</h6>
                            <div class="text-gray-600">Terbit: {{ $transaksi->tanggal ? $transaksi->tanggal->format('d F Y') : '-' }}</div>
                            <div class="text-gray-600">Koperasi ITYNNRELL</div>
                        </div>
                    </div>
                    
                    <hr class="my-4">

                    <table class="table table-borderless table-striped">
                        <tr>
                            <td width="200" class="fw-bold text-gray-800">Jenis Transaksi</td>
                            <td width="20">:</td>
                            <td>
                                @if($transaksi->jenis_transaksi == 'simpanan')
                                    <span class="badge bg-success">Simpanan</span>
                                @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                    <span class="badge bg-primary">Pinjaman</span>
                                @else
                                    <span class="badge bg-warning text-dark">Angsuran</span>
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-gray-800">Nominal Transaksi</td>
                            <td>:</td>
                            <td class="fs-4 fw-bold text-success">
                                Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-gray-800">Keterangan</td>
                            <td>:</td>
                            <td class="text-gray-700">{{ $transaksi->keterangan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold text-gray-800">Waktu Pencatatan</td>
                            <td>:</td>
                            <td class="text-gray-600">{{ $transaksi->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    </table>

                    <div class="text-center mt-5 mb-2">
                        <p class="text-muted small">
                            <i class="fas fa-lock me-1"></i> Data riwayat transaksi ini dienkripsi dan diamankan oleh Koperasi Itynnrell.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
