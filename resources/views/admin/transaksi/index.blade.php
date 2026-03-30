@extends('layouts.master')

@section('title', 'Riwayat Transaksi')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #667eea, #764ba2);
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
            <h2 class="mb-4">
                <i class="fas fa-exchange-alt me-2"></i>Daftar Riwayat Transaksi
            </h2>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-search me-2"></i>Filter Laporan & Transaksi
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.transaksi.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Anggota</label>
                    <select name="anggota_id" class="form-select">
                        <option value="">Semua Anggota</option>
                        @foreach($anggotas as $anggota)
                            <option value="{{ $anggota->id }}" {{ request('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                {{ $anggota->nik }} - {{ $anggota->user->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Jenis Transaksi</label>
                    <select name="jenis_transaksi" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="simpanan" {{ request('jenis_transaksi') == 'simpanan' ? 'selected' : '' }}>Simpanan</option>
                        <option value="pinjaman" {{ request('jenis_transaksi') == 'pinjaman' ? 'selected' : '' }}>Pinjaman</option>
                        <option value="angsuran" {{ request('jenis_transaksi') == 'angsuran' ? 'selected' : '' }}>Angsuran</option>
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="start_date" class="form-control" value="{{ request('start_date') }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="end_date" class="form-control" value="{{ request('end_date') }}">
                </div>
                <div class="col-md-3 d-flex align-items-end gap-2">
                    <button class="btn btn-primary" type="submit">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                    <a href="{{ route('admin.transaksi.index') }}" class="btn btn-secondary">
                        <i class="fas fa-sync me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    <!-- Export Buttons -->
    <div class="mb-3 d-flex gap-2">
        <a href="{{ route('admin.transaksi.export-pdf', request()->all()) }}" class="btn btn-danger" target="_blank">
            <i class="fas fa-file-pdf me-2"></i>Export PDF
        </a>
        <a href="{{ route('admin.transaksi.export-excel', request()->all()) }}" class="btn btn-success" target="_blank">
            <i class="fas fa-file-excel me-2"></i>Export Excel
        </a>
        <a href="{{ route('admin.transaksi.statistik') }}" class="btn btn-info text-white">
            <i class="fas fa-chart-pie me-2"></i>Lihat Statistik
        </a>
    </div>

    <!-- Tabel Transaksi -->
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list me-2"></i>Data Riwayat Transaksi
            </h6>
            <span class="badge bg-light text-dark">Total: {{ $transaksis->total() }} Data</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Anggota</th>
                            <th>Jenis</th>
                            <th>Keterangan</th>
                            <th class="text-end">Jumlah</th>
                            <th width="100" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksis as $index => $transaksi)
                        <tr>
                            <td>{{ $transaksis->firstItem() + $index }}</td>
                            <td>{{ $transaksi->tanggal ? $transaksi->tanggal->format('d/m/Y') : '-' }}</td>
                            <td>
                                <strong>{{ $transaksi->anggota->user->name ?? '-' }}</strong><br>
                                <small class="text-muted">{{ $transaksi->anggota->nik ?? '-' }}</small>
                            </td>
                            <td>
                                @if($transaksi->jenis_transaksi == 'simpanan')
                                    <span class="badge bg-success">Simpanan</span>
                                @elseif($transaksi->jenis_transaksi == 'pinjaman')
                                    <span class="badge bg-primary">Pinjaman</span>
                                @else
                                    <span class="badge bg-warning text-dark">Angsuran</span>
                                @endif
                            </td>
                            <td>{{ $transaksi->keterangan }}</td>
                            <td class="text-end fw-bold {{ $transaksi->jenis_transaksi == 'pinjaman' ? 'text-primary' : 'text-success' }}">
                                Rp {{ number_format($transaksi->jumlah, 0, ',', '.') }}
                            </td>
                            <td class="text-center">
                                <a href="{{ route('admin.transaksi.show', $transaksi->id) }}" class="btn btn-info btn-sm btn-action text-white" title="Detail">
                                    <i class="fas fa-eye"></i> Detail
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                <p class="text-muted mb-0">Tidak ada data transaksi</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $transaksis->firstItem() ?? 0 }} - {{ $transaksis->lastItem() ?? 0 }} 
                    dari {{ $transaksis->total() }} data
                </div>
                <div>
                    {{ $transaksis->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
