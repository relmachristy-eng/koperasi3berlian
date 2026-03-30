@extends('layouts.master')

@section('title', 'Manajemen Simpanan')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }
    .btn-action {
        margin: 0 2px;
    }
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
    <!-- Header -->
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-piggy-bank me-2"></i>Manajemen Simpanan
            </h2>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white shadow summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Total Semua Simpanan</h6>
                            <h3 class="mb-0">Rp {{ number_format($simpanans->sum('jumlah'), 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-coins fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-success text-white shadow summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Simpanan Pokok</h6>
                            <h3 class="mb-0">Rp {{ number_format($simpanans->where('jenis_simpanan', 'pokok')->sum('jumlah'), 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-hand-holding-heart fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-warning text-white shadow summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Simpanan Wajib</h6>
                            <h3 class="mb-0">Rp {{ number_format($simpanans->where('jenis_simpanan', 'wajib')->sum('jumlah'), 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-calendar-check fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card bg-info text-white shadow summary-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white-50">Simpanan Sukarela</h6>
                            <h3 class="mb-0">Rp {{ number_format($simpanans->where('jenis_simpanan', 'sukarela')->sum('jumlah'), 0, ',', '.') }}</h3>
                        </div>
                        <i class="fas fa-hand-holding-usd fa-3x opacity-50"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-search me-2"></i>Filter & Pencarian
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.simpanan.index') }}" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label">Jenis Simpanan</label>
                    <select name="jenis" class="form-select">
                        <option value="">Semua Jenis</option>
                        <option value="pokok" {{ request('jenis') == 'pokok' ? 'selected' : '' }}>Pokok</option>
                        <option value="wajib" {{ request('jenis') == 'wajib' ? 'selected' : '' }}>Wajib</option>
                        <option value="sukarela" {{ request('jenis') == 'sukarela' ? 'selected' : '' }}>Sukarela</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Dari Tanggal</label>
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Sampai Tanggal</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Pencarian</label>
                    <div class="input-group">
                        <input type="text" name="search" class="form-control" placeholder="Nama/NIK" value="{{ request('search') }}">
                        <button class="btn btn-primary" type="submit">
                            <i class="fas fa-search"></i>
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Tombol Tambah -->
    <div class="mb-3">
        <a href="{{ route('admin.simpanan.create') }}" class="btn btn-primary">
            <i class="fas fa-plus me-2"></i>Tambah Simpanan
        </a>
    </div>

    <!-- Tabel Simpanan -->
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list me-2"></i>Daftar Simpanan
            </h6>
            <span class="badge bg-light text-dark">Total: {{ $simpanans->total() }} Data</span>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover">
                    <thead class="bg-light">
                        <tr>
                            <th>No</th>
                            <th>Tanggal</th>
                            <th>Nama Anggota</th>
                            <th>NIK</th>
                            <th>Jenis Simpanan</th>
                            <th class="text-end">Jumlah</th>
                            <th width="100">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($simpanans as $index => $simpanan)
                        <tr>
                            <td>{{ $simpanans->firstItem() + $index }}</td>
                            <td>{{ $simpanan->tanggal->format('d/m/Y') }}</td>
                            <td>
                                <strong>{{ $simpanan->anggota->user->name }}</strong>
                            </td>
                            <td>{{ $simpanan->anggota->nik }}</td>
                            <td>
                                @if($simpanan->jenis_simpanan == 'pokok')
                                    <span class="badge bg-primary">Pokok</span>
                                @elseif($simpanan->jenis_simpanan == 'wajib')
                                    <span class="badge bg-success">Wajib</span>
                                @else
                                    <span class="badge bg-info">Sukarela</span>
                                @endif
                            </td>
                            <td class="text-end fw-bold text-primary">
                                Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}
                            </td>
                            <td>
                                <button type="button" 
                                        class="btn btn-info btn-sm btn-action" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#detailModal{{ $simpanan->id }}"
                                        title="Detail">
                                    <i class="fas fa-eye"></i>
                                </button>
                                <button type="button" 
                                        class="btn btn-danger btn-sm btn-action" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#hapusModal{{ $simpanan->id }}"
                                        title="Hapus">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </td>
                        </tr>

                        <!-- Modal Detail -->
                        <div class="modal fade" id="detailModal{{ $simpanan->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-info text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-info-circle me-2"></i>Detail Simpanan
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <div class="modal-body">
                                        <table class="table table-borderless">
                                            <tr>
                                                <td width="150">Tanggal</td>
                                                <td width="20">:</td>
                                                <td class="fw-bold">{{ $simpanan->tanggal->format('d F Y') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Nama Anggota</td>
                                                <td>:</td>
                                                <td class="fw-bold">{{ $simpanan->anggota->user->name }}</td>
                                            </tr>
                                            <tr>
                                                <td>NIK</td>
                                                <td>:</td>
                                                <td class="fw-bold">{{ $simpanan->anggota->nik }}</td>
                                            </tr>
                                            <tr>
                                                <td>Jenis Simpanan</td>
                                                <td>:</td>
                                                <td class="fw-bold">{{ ucfirst($simpanan->jenis_simpanan) }}</td>
                                            </tr>
                                            <tr>
                                                <td>Jumlah</td>
                                                <td>:</td>
                                                <td class="fw-bold text-primary">Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</td>
                                            </tr>
                                            <tr>
                                                <td>Dibuat Pada</td>
                                                <td>:</td>
                                                <td>{{ $simpanan->created_at->format('d/m/Y H:i') }}</td>
                                            </tr>
                                        </table>
                                    </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Modal Hapus -->
                        <div class="modal fade" id="hapusModal{{ $simpanan->id }}" tabindex="-1">
                            <div class="modal-dialog">
                                <div class="modal-content">
                                    <div class="modal-header bg-danger text-white">
                                        <h5 class="modal-title">
                                            <i class="fas fa-exclamation-triangle me-2"></i>Konfirmasi Hapus
                                        </h5>
                                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                                    </div>
                                    <form method="POST" action="{{ route('admin.simpanan.destroy', $simpanan->id) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="modal-body">
                                            <p>Apakah Anda yakin ingin menghapus data simpanan ini?</p>
                                            <p class="text-danger small">
                                                <i class="fas fa-exclamation-circle me-1"></i>
                                                Data yang dihapus tidak dapat dikembalikan!
                                            </p>
                                            <hr>
                                            <div class="bg-light p-2 rounded">
                                                <div><strong>Tanggal:</strong> {{ $simpanan->tanggal->format('d/m/Y') }}</div>
                                                <div><strong>Anggota:</strong> {{ $simpanan->anggota->user->name }}</div>
                                                <div><strong>Jumlah:</strong> Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</div>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-danger">Hapus</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center py-4">
                                <i class="fas fa-inbox fa-3x mb-3 text-muted"></i>
                                <p class="text-muted mb-0">Tidak ada data simpanan</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-3">
                <div>
                    Menampilkan {{ $simpanans->firstItem() }} - {{ $simpanans->lastItem() }} 
                    dari {{ $simpanans->total() }} data
                </div>
                <div>
                    {{ $simpanans->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>
@endsection