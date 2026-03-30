@extends('layouts.master')

@section('title', 'Detail Transaksi')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-info-circle me-2"></i>Detail Transaksi
        </h2>
        <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left me-2"></i>Kembali
        </a>
    </div>

    <div class="row">
        <div class="col-md-8 mx-auto">
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="m-0 font-weight-bold">
                        Informasi Detail Transaksi #{{ $transaksi->id }}
                    </h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless table-striped">
                        <tr>
                            <td width="200" class="fw-bold">ID Transaksi</td>
                            <td width="20">:</td>
                            <td>TRX-{{ str_pad($transaksi->id, 5, '0', STR_PAD_LEFT) }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Tanggal Transaksi</td>
                            <td>:</td>
                            <td>{{ $transaksi->tanggal ? $transaksi->tanggal->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Nama Anggota</td>
                            <td>:</td>
                            <td>
                                <strong>{{ $transaksi->anggota->user->name ?? '-' }}</strong>
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">NIK Anggota</td>
                            <td>:</td>
                            <td>{{ $transaksi->anggota->nik ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Jenis Transaksi</td>
                            <td>:</td>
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
                            <td class="fw-bold">Jumlah Transaksi</td>
                            <td>:</td>
                            <td class="fs-5 fw-bold {{ $transaksi->jenis_transaksi == 'pinjaman' ? 'text-primary' : 'text-success' }}">
                                Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                            </td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Keterangan</td>
                            <td>:</td>
                            <td>{{ $transaksi->keterangan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td class="fw-bold">Dibuat Pada</td>
                            <td>:</td>
                            <td>{{ $transaksi->created_at->format('d/m/Y H:i:s') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
