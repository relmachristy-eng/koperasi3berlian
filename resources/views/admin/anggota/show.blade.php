@extends('layouts.master')

@section('title', 'Detail Anggota')

@section('styles')
<style>
    .profile-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        padding: 30px 0;
        border-radius: 10px 10px 0 0;
    }
    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid white;
        box-shadow: 0 5px 15px rgba(0,0,0,0.2);
    }
    .info-card {
        border-left: 4px solid;
        border-radius: 8px;
        margin-bottom: 20px;
        padding: 15px;
        background: white;
        box-shadow: 0 2px 5px rgba(0,0,0,0.1);
    }
    .info-card.primary { border-left-color: #4e73df; }
    .info-card.success { border-left-color: #1cc88a; }
    .info-card.warning { border-left-color: #f6c23e; }
    .info-card.danger { border-left-color: #e74a3b; }
    .info-card.info { border-left-color: #36b9cc; }
    
    .stat-card {
        background: white;
        border-radius: 10px;
        padding: 20px;
        text-align: center;
        box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        transition: transform 0.3s;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 auto 15px;
        font-size: 24px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-user-circle me-2"></i>Detail Anggota
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}">Anggota</a></li>
                    <li class="breadcrumb-item active">Detail</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Profile Header -->
    <div class="card shadow mb-4">
        <div class="profile-header text-center">
            <div class="container">
                @if($anggota->foto)
                    <img src="{{ asset('storage/' . $anggota->foto) }}" 
                         alt="Foto" 
                         class="profile-image mb-3">
                @else
                    <div class="profile-image bg-white d-flex align-items-center justify-content-center mx-auto mb-3">
                        <i class="fas fa-user-circle fa-5x text-primary"></i>
                    </div>
                @endif
                <h3 class="mb-1">{{ $anggota->user->name }}</h3>
                <p class="mb-2">
                    <i class="fas fa-id-card me-2"></i>AG-{{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}
                </p>
                <div>
                    <span class="badge bg-success me-2">
                        <i class="fas fa-check-circle me-1"></i>Aktif
                    </span>
                    <span class="badge bg-info">
                        <i class="fas fa-calendar me-1"></i>Anggota Sejak {{ $anggota->tanggal_daftar->format('d F Y') }}
                    </span>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="card-body text-center border-bottom">
            <a href="{{ route('admin.anggota.edit', $anggota->id) }}" class="btn btn-warning me-2">
                <i class="fas fa-edit me-2"></i>Edit Data
            </a>
            <button type="button" class="btn btn-primary me-2" onclick="resetPassword()">
                <i class="fas fa-key me-2"></i>Reset Password
            </button>
            <a href="{{ route('admin.simpanan.create', ['anggota_id' => $anggota->id]) }}" class="btn btn-success me-2">
                <i class="fas fa-plus-circle me-2"></i>Tambah Simpanan
            </a>
            <button type="button" class="btn btn-danger" onclick="confirmDelete()">
                <i class="fas fa-trash me-2"></i>Hapus
            </button>
        </div>

        <!-- Statistics Cards -->
        <div class="card-body">
            <div class="row">
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-primary text-white">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        <h5 class="mb-2">Total Simpanan</h5>
                        <h4 class="text-primary mb-0">Rp {{ number_format($anggota->simpanans->sum('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-success text-white">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        <h5 class="mb-2">Total Pinjaman</h5>
                        <h4 class="text-success mb-0">Rp {{ number_format($anggota->pinjamans->sum('jumlah'), 0, ',', '.') }}</h4>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-warning text-white">
                            <i class="fas fa-money-bill-wave"></i>
                        </div>
                        <h5 class="mb-2">Sisa Pinjaman</h5>
                        <h4 class="text-warning mb-0">Rp {{ number_format($anggota->pinjamans->where('status', 'disetujui')->sum(function($p) { return $p->sisa_pinjaman; }), 0, ',', '.') }}</h4>
                    </div>
                </div>
                <div class="col-md-3 mb-3">
                    <div class="stat-card">
                        <div class="stat-icon bg-info text-white">
                            <i class="fas fa-exchange-alt"></i>
                        </div>
                        <h5 class="mb-2">Total Transaksi</h5>
                        <h4 class="text-info mb-0">{{ $anggota->transaksis->count() }}x</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Detail Information -->
    <div class="row">
        <div class="col-md-6">
            <!-- Data Pribadi -->
            <div class="card shadow mb-4">
                <div class="card-header bg-primary text-white">
                    <h6 class="mb-0"><i class="fas fa-id-card me-2"></i>Data Pribadi</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><strong>NIK</strong></td>
                            <td width="20">:</td>
                            <td>{{ $anggota->nik }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tempat Lahir</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->tempat_lahir ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Tanggal Lahir</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><strong>Jenis Kelamin</strong></td>
                            <td>:</td>
                            <td>
                                @if($anggota->jenis_kelamin == 'L')
                                    Laki-laki
                                @elseif($anggota->jenis_kelamin == 'P')
                                    Perempuan
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Alamat</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->alamat }}</td>
                        </tr>
                        <tr>
                            <td><strong>No. HP</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->no_hp }}</td>
                        </tr>
                        <tr>
                            <td><strong>Pekerjaan</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->pekerjaan ?? '-' }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Riwayat Simpanan -->
            <div class="card shadow mb-4">
                <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-piggy-bank me-2"></i>Riwayat Simpanan</h6>
                    <a href="{{ route('admin.simpanan.index', ['anggota_id' => $anggota->id]) }}" class="btn btn-sm btn-light">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jenis</th>
                                    <th class="text-end">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggota->simpanans->sortByDesc('tanggal')->take(5) as $simpanan)
                                <tr>
                                    <td>{{ $simpanan->tanggal->format('d/m/Y') }}</td>
                                    <td>
                                        @if($simpanan->jenis_simpanan == 'pokok')
                                            <span class="badge bg-primary">Pokok</span>
                                        @elseif($simpanan->jenis_simpanan == 'wajib')
                                            <span class="badge bg-success">Wajib</span>
                                        @else
                                            <span class="badge bg-info">Sukarela</span>
                                        @endif
                                    </td>
                                    <td class="text-end">Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center">Belum ada simpanan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <!-- Data Akun -->
            <div class="card shadow mb-4">
                <div class="card-header bg-info text-white">
                    <h6 class="mb-0"><i class="fas fa-user-circle me-2"></i>Data Akun</h6>
                </div>
                <div class="card-body">
                    <table class="table table-borderless">
                        <tr>
                            <td width="150"><strong>Username</strong></td>
                            <td width="20">:</td>
                            <td>{{ $anggota->user->username }}</td>
                        </tr>
                        <tr>
                            <td><strong>Email</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->user->email }}</td>
                        </tr>
                        <tr>
                            <td><strong>Role</strong></td>
                            <td>:</td>
                            <td>
                                <span class="badge bg-primary">{{ ucfirst($anggota->user->role) }}</span>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Terdaftar</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->created_at->format('d F Y H:i') }}</td>
                        </tr>
                        <tr>
                            <td><strong>Terakhir Update</strong></td>
                            <td>:</td>
                            <td>{{ $anggota->updated_at->format('d F Y H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Riwayat Pinjaman -->
            <div class="card shadow mb-4">
                <div class="card-header bg-warning text-dark d-flex justify-content-between align-items-center">
                    <h6 class="mb-0"><i class="fas fa-hand-holding-usd me-2"></i>Riwayat Pinjaman</h6>
                    <a href="{{ route('admin.pinjaman.index', ['anggota_id' => $anggota->id]) }}" class="btn btn-sm btn-light">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-sm table-hover">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th class="text-end">Sisa</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggota->pinjamans->sortByDesc('tanggal_pengajuan')->take(5) as $pinjaman)
                                <tr>
                                    <td>{{ $pinjaman->tanggal_pengajuan->format('d/m/Y') }}</td>
                                    <td>Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</td>
                                    <td>
                                        @if($pinjaman->status == 'menunggu')
                                            <span class="badge bg-warning">Menunggu</span>
                                        @elseif($pinjaman->status == 'disetujui')
                                            <span class="badge bg-success">Disetujui</span>
                                        @elseif($pinjaman->status == 'ditolak')
                                            <span class="badge bg-danger">Ditolak</span>
                                        @else
                                            <span class="badge bg-info">Lunas</span>
                                        @endif
                                    </td>
                                    <td class="text-end">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="4" class="text-center">Belum ada pinjaman</td>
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

<!-- Form Delete (hidden) -->
<form id="deleteForm" method="POST" action="{{ route('admin.anggota.destroy', $anggota->id) }}" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Form Reset Password (hidden) -->
<form id="resetPasswordForm" method="POST" action="{{ route('admin.anggota.reset-password', $anggota->id) }}" style="display: none;">
    @csrf
    @method('PUT')
</form>
@endsection

@section('scripts')
<script>
    // Reset password
    function resetPassword() {
        Swal.fire({
            title: 'Reset Password',
            text: "Password akan direset menjadi 'password123'. Lanjutkan?",
            icon: 'question',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Reset!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetPasswordForm').submit();
            }
        })
    }

    // Confirm delete
    function confirmDelete() {
        Swal.fire({
            title: 'Konfirmasi Hapus',
            text: "Apakah Anda yakin ingin menghapus anggota ini?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#d33',
            cancelButtonColor: '#6c757d',
            confirmButtonText: 'Ya, Hapus!',
            cancelButtonText: 'Batal'
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        })
    }
</script>
@endsection