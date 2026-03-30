@extends('layouts.master')

@section('title', 'Riwayat Transaksi Saya')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #1cc88a, #13855c);
        color: white;
    }
    .btn-action {
        margin: 0 2px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4 text-gray-800">
                <i class="fas fa-history me-2"></i>Riwayat Transaksi Saya
            </h2>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-filter me-2"></i>Filter Riwayat
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('anggota.transaksi.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis_transaksi" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="simpanan" {{ request('jenis_transaksi') == 'simpanan' ? 'selected' : '' }}>Simpanan</option>
                        <option value="pinjaman" {{ request('jenis_transaksi') == 'pinjaman' ? 'selected' : '' }}>Pinjaman</option>
                        <option value="angsuran" {{ request('jenis_transaksi') == 'angsuran' ? 'selected' : '' }}>Angsuran</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                    <a href="{{ route('anggota.transaksi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Export Button -->
    <div class="mb-3">
        <a href="{{ route('anggota.transaksi.export-pdf', request()->all()) }}" class="btn btn-danger shadow-sm" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>Download PDF
        </a>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list me-2"></i>Daftar Transaksi Saya
            </h6>
            <span class="badge bg-light text-dark">Total: {{ $transaksis->total() }} Data</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="15%">Tanggal</th>
                            <th width="15%">Jenis Transaksi</th>
                            <th width="35%">Keterangan</th>
                            <th width="20%" class="text-end">Jumlah</th>
                            <th width="10%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $index => $transaksi)
                        <tr>
                            <td>{{ $transaksis->firstItem() + $index }}</td>
                            <td>{{ $transaksi->tanggal ? $transaksi->tanggal->format('d/m/Y') : '-' }}</td>
                            <td>
                                @if($transaksi->jenis_transaksi == 'simpanan')
                                    <span class="badge bg-success"><i class="fas fa-piggy-bank me-1"></i> Simpanan</span>
                                @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                    <span class="badge bg-primary"><i class="fas fa-hand-holding-usd me-1"></i> Pinjaman</span>
                                @else
                                    <span class="badge bg-warning text-dark"><i class="fas fa-money-bill-wave me-1"></i> Angsuran</span>
                                @endif
                            </td>
                            <td>{{ $transaksi->keterangan }}</td>
                            <td class="text-end fw-bold {{ $transaksi->jenis_transaksi == 'pinjaman' ? 'text-primary' : 'text-success' }}">
                                Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('anggota.transaksi.show', $transaksi->id) }}" class="btn btn-info btn-sm text-white shadow-sm" title="Lihat Detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="6" class="text-center py-5">
                                <i class="fas fa-folder-open fa-3x mb-3 text-gray-300"></i>
                                <p class="text-gray-500 mb-0">Belum ada riwayat transaksi yang ditemukan.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div class="text-muted small">
                    Menampilkan data ke-{{ $transaksis->firstItem() ?? 0 }} sampai {{ $transaksis->lastItem() ?? 0 }} 
                    dari total {{ $transaksis->total() }} data
                </div>
                <div>
                    {{ $transaksis->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
