@extends('layouts.master')

@section('title', 'Detail Profil Anggota')

@section('styles')
<style>
    .dashboard-header {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.05));
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(139, 92, 246, 0.2);
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.05);
    }

    .profile-header {
        background: linear-gradient(135deg, var(--violet-500) 0%, var(--fuchsia-500) 100%);
        color: white;
        padding: 3rem 0 4rem;
        border-radius: 20px 20px 0 0;
        position: relative;
        overflow: hidden;
    }
    
    .profile-header::after {
        content: '';
        position: absolute;
        top: 0; left: 0; right: 0; bottom: 0;
        background: url('data:image/svg+xml;utf8,<svg width="100" height="100" xmlns="http://www.w3.org/2000/svg"><circle cx="50" cy="50" r="40" fill="rgba(255,255,255,0.05)"/></svg>') center center/cover;
        opacity: 0.5;
        pointer-events: none;
    }

    .profile-image-container {
        position: relative;
        margin-top: -60px;
        margin-bottom: 1rem;
        z-index: 10;
        display: flex;
        justify-content: center;
    }

    .profile-image {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid white;
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.3);
        background: white;
        object-fit: cover;
    }

    .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(139, 92, 246, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        background: white;
        margin-bottom: 1.5rem;
    }

    .panel-header {
        background: rgba(139, 92, 246, 0.04);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: var(--purple-deep);
    }

    .stat-card {
        background: white;
        border-radius: 16px;
        padding: 1.5rem;
        border: 1px solid rgba(139, 92, 246, 0.1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        transition: all 0.3s ease;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: center;
        align-items: center;
        text-align: center;
    }
    
    .stat-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 25px rgba(139, 92, 246, 0.1);
        border-color: rgba(139, 92, 246, 0.3);
    }

    .stat-icon {
        width: 60px;
        height: 60px;
        border-radius: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin-bottom: 1rem;
        font-size: 1.5rem;
        color: white;
        box-shadow: 0 8px 20px rgba(0,0,0,0.1);
    }

    .table-detail td {
        padding: 0.8rem 0;
        border-bottom: 1px dashed rgba(139, 92, 246, 0.1);
    }
    .table-detail tr:last-child td {
        border-bottom: none;
    }
    .table-detail td:first-child {
        color: var(--text-muted);
        font-weight: 600;
        width: 40%;
    }
    .table-detail td:last-child {
        color: var(--text-primary);
        font-weight: 500;
    }

    .badge-soft {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        font-size: 0.75rem;
        letter-spacing: 0.5px;
    }
    
    .modern-table th {
        background: rgba(139, 92, 246, 0.05);
        color: var(--purple-deep);
        font-weight: 600;
        border-bottom: 2px solid rgba(139, 92, 246, 0.1);
        padding: 1rem;
    }
    .modern-table td {
        padding: 1rem;
        vertical-align: middle;
        border-bottom: 1px solid rgba(139, 92, 246, 0.05);
    }

    .action-btn {
        padding: 0.6rem 1.2rem;
        border-radius: 10px;
        font-weight: 600;
        transition: all 0.2s;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">
    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-address-card"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Detail Profil Anggota</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 mt-1" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--violet-500); text-decoration: none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.anggota.index') }}" style="color: var(--violet-500); text-decoration: none;">Anggota</a></li>
                        <li class="breadcrumb-item active" style="color: var(--text-muted);">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <!-- Main Profile Card -->
    <div class="card panel-card mb-4" style="overflow: visible;">
        <div class="profile-header text-center">
            <!-- Decorative Background inside header -->
        </div>
        
        <div class="profile-image-container">
            @if($anggota->foto)
                <img src="{{ asset('storage/' . $anggota->foto) }}" alt="Foto" class="profile-image">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode($anggota->user->name) }}&background=8B5CF6&color=fff&size=150" alt="Foto" class="profile-image">
            @endif
        </div>

        <div class="text-center px-4 pb-4">
            <h3 style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep); margin-bottom: 5px;">{{ $anggota->user->name }}</h3>
            <p style="color: var(--violet-500); font-family: 'DM Sans', sans-serif; font-weight: 600; letter-spacing: 1px; font-size: 0.9rem; margin-bottom: 15px;">
                <i class="fas fa-id-card me-2"></i>AG-{{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}
            </p>
            
            <div class="d-flex justify-content-center gap-2 flex-wrap mb-4">
                @if($anggota->user->is_active ?? true)
                    <span class="badge-soft" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2);">
                        <i class="fas fa-check-circle me-1"></i> Keanggotaan Aktif
                    </span>
                @else
                    <span class="badge-soft" style="background: rgba(239, 68, 68, 0.1); color: #DC2626; border: 1px solid rgba(239, 68, 68, 0.2);">
                        <i class="fas fa-times-circle me-1"></i> Dibekukan
                    </span>
                @endif
                <span class="badge-soft" style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); border: 1px solid rgba(139, 92, 246, 0.2);">
                    <i class="fas fa-calendar-alt me-1"></i> Sejak {{ $anggota->tanggal_daftar->format('d M Y') }}
                </span>
            </div>

            <!-- Action Buttons -->
            <div class="d-flex justify-content-center gap-3 flex-wrap pt-3 border-top" style="border-color: rgba(139, 92, 246, 0.1) !important;">
                <a href="{{ route('admin.anggota.edit', $anggota->id) }}" class="action-btn" style="background: rgba(245, 158, 11, 0.1); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.2); text-decoration: none;">
                    <i class="fas fa-edit"></i> Edit Data
                </a>
                <button type="button" class="action-btn btn" style="background: rgba(14, 165, 233, 0.1); color: #0284C7; border: 1px solid rgba(14, 165, 233, 0.2);" onclick="resetPassword()">
                    <i class="fas fa-key"></i> Reset Sandi
                </button>
                <a href="{{ route('admin.simpanan.create', ['anggota_id' => $anggota->id]) }}" class="action-btn" style="background: rgba(16, 185, 129, 0.1); color: #059669; border: 1px solid rgba(16, 185, 129, 0.2); text-decoration: none;">
                    <i class="fas fa-plus-circle"></i> Tambah Simpanan
                </a>
                <button type="button" class="action-btn btn" style="background: rgba(239, 68, 68, 0.1); color: #DC2626; border: 1px solid rgba(239, 68, 68, 0.2);" onclick="confirmDelete()">
                    <i class="fas fa-trash-alt"></i> Hapus
                </button>
            </div>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row g-4 mb-4">
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, var(--violet-400), var(--violet-600));">
                    <i class="fas fa-piggy-bank"></i>
                </div>
                <h6 class="text-muted mb-2">Total Simpanan</h6>
                <h4 style="color: var(--purple-deep); font-weight: 700; margin: 0;">Rp {{ number_format($anggota->simpanans->sum('jumlah'), 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #34D399, #059669);">
                    <i class="fas fa-hand-holding-usd"></i>
                </div>
                <h6 class="text-muted mb-2">Total Pinjaman</h6>
                <h4 style="color: #059669; font-weight: 700; margin: 0;">Rp {{ number_format($anggota->pinjamans->sum('jumlah'), 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #FBBF24, #D97706);">
                    <i class="fas fa-money-bill-wave"></i>
                </div>
                <h6 class="text-muted mb-2">Sisa Tagihan Kredit</h6>
                <h4 style="color: #D97706; font-weight: 700; margin: 0;">Rp {{ number_format($anggota->pinjamans->where('status', 'disetujui')->sum(function($p) { return $p->sisa_pinjaman; }), 0, ',', '.') }}</h4>
            </div>
        </div>
        <div class="col-xl-3 col-sm-6">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #38BDF8, #0284C7);">
                    <i class="fas fa-exchange-alt"></i>
                </div>
                <h6 class="text-muted mb-2">Total Transaksi</h6>
                <h4 style="color: #0284C7; font-weight: 700; margin: 0;">{{ $anggota->transaksis->count() }} Kali</h4>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Panel Kiri -->
        <div class="col-lg-6">
            <!-- Data Pribadi -->
            <div class="card panel-card mb-4">
                <div class="card-header panel-header d-flex align-items-center gap-2">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">
                        <i class="fas fa-id-card"></i>
                    </div>
                    Informasi Identitas Personal
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless table-detail w-100 mb-0">
                        <tr>
                            <td><i class="far fa-id-card me-2 text-muted"></i> NIK KTP</td>
                            <td class="text-end" style="font-family: 'DM Sans', monospace;">{{ $anggota->nik }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-map-marker-alt me-2 text-muted"></i> Tempat Lahir</td>
                            <td class="text-end">{{ $anggota->tempat_lahir ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td><i class="far fa-calendar-alt me-2 text-muted"></i> Tanggal Lahir</td>
                            <td class="text-end">{{ $anggota->tanggal_lahir ? $anggota->tanggal_lahir->format('d F Y') : '-' }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-venus-mars me-2 text-muted"></i> Jenis Kelamin</td>
                            <td class="text-end">
                                @if($anggota->jenis_kelamin == 'L')
                                    <span class="badge-soft" style="background: rgba(14, 165, 233, 0.1); color: #0284C7;">Laki-Laki</span>
                                @elseif($anggota->jenis_kelamin == 'P')
                                    <span class="badge-soft" style="background: rgba(236, 72, 153, 0.1); color: #DB2777;">Perempuan</span>
                                @else
                                    -
                                @endif
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-phone-alt me-2 text-muted"></i> Kontak HP / WA</td>
                            <td class="text-end">{{ $anggota->no_hp }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-briefcase me-2 text-muted"></i> Pekerjaan</td>
                            <td class="text-end">{{ $anggota->pekerjaan ?? '-' }}</td>
                        </tr>
                        <tr>
                            <td colspan="2" class="pb-0" style="border-bottom:none;">
                                <div class="mt-2 p-3" style="background: rgba(139, 92, 246, 0.03); border-radius: 12px; border: 1px solid rgba(139, 92, 246, 0.1);">
                                    <small class="text-muted d-block mb-1"><i class="fas fa-home me-1"></i> Alamat Domisili:</small>
                                    <span style="font-weight: 500;">{{ $anggota->alamat }}</span>
                                </div>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>

            <!-- Data Akun -->
            <div class="card panel-card mb-4">
                <div class="card-header panel-header d-flex align-items-center gap-2">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(14, 165, 233, 0.1); color: #0284C7; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    Informasi Kredensial Akun
                </div>
                <div class="card-body p-4">
                    <table class="table table-borderless table-detail w-100 mb-0">
                        <tr>
                            <td><i class="fas fa-at me-2 text-muted"></i> Username</td>
                            <td class="text-end fw-bold">{{ $anggota->user->username }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-envelope me-2 text-muted"></i> Email Valid</td>
                            <td class="text-end">{{ $anggota->user->email }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-user-tag me-2 text-muted"></i> Otoritas Role</td>
                            <td class="text-end">
                                <span class="badge-soft" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white;">
                                    {{ ucfirst($anggota->user->role) }}
                                </span>
                            </td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-clock me-2 text-muted"></i> Terdaftar di Sistem</td>
                            <td class="text-end">{{ $anggota->created_at->format('d M Y, H:i') }}</td>
                        </tr>
                        <tr>
                            <td><i class="fas fa-history me-2 text-muted"></i> Terakhir Diperbarui</td>
                            <td class="text-end">{{ $anggota->updated_at->format('d M Y, H:i') }}</td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>

        <!-- Panel Kanan -->
        <div class="col-lg-6">
            <!-- Riwayat Simpanan -->
            <div class="card panel-card mb-4" style="height: calc(50% - 12px);">
                <div class="card-header panel-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(16, 185, 129, 0.1); color: #059669; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">
                            <i class="fas fa-piggy-bank"></i>
                        </div>
                        Mutasi Simpanan
                    </div>
                    <a href="{{ route('admin.simpanan.index', ['anggota_id' => $anggota->id]) }}" class="btn btn-sm" style="background: rgba(16, 185, 129, 0.1); color: #059669; border-radius: 8px; font-weight: 600;">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Kategori</th>
                                    <th class="text-end">Nominal</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggota->simpanans->sortByDesc('tanggal')->take(4) as $simpanan)
                                <tr>
                                    <td class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ $simpanan->tanggal->format('d/m/Y') }}</td>
                                    <td>
                                        @if($simpanan->jenis_simpanan == 'pokok')
                                            <span class="badge-soft" style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600);">S. Pokok</span>
                                        @elseif($simpanan->jenis_simpanan == 'wajib')
                                            <span class="badge-soft" style="background: rgba(16, 185, 129, 0.1); color: #059669;">S. Wajib</span>
                                        @else
                                            <span class="badge-soft" style="background: rgba(14, 165, 233, 0.1); color: #0284C7;">S. Sukarela</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold" style="color: #059669;">+ Rp {{ number_format($simpanan->jumlah, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle mb-2 fs-4"></i><br>
                                        Belum ada rekam jejak simpanan
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Riwayat Pinjaman -->
            <div class="card panel-card mb-4" style="height: calc(50% - 12px);">
                <div class="card-header panel-header d-flex align-items-center justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <div style="width: 28px; height: 28px; border-radius: 8px; background: rgba(245, 158, 11, 0.1); color: #D97706; display: flex; align-items: center; justify-content: center; font-size: 0.8rem;">
                            <i class="fas fa-hand-holding-usd"></i>
                        </div>
                        Mutasi Pinjaman
                    </div>
                    <a href="{{ route('admin.pinjaman.index', ['anggota_id' => $anggota->id]) }}" class="btn btn-sm" style="background: rgba(245, 158, 11, 0.1); color: #D97706; border-radius: 8px; font-weight: 600;">
                        Lihat Semua <i class="fas fa-arrow-right ms-1"></i>
                    </a>
                </div>
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table modern-table mb-0">
                            <thead>
                                <tr>
                                    <th>Tanggal</th>
                                    <th>Status</th>
                                    <th class="text-end">Sisa Hutang</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($anggota->pinjamans->sortByDesc('tanggal_pengajuan')->take(4) as $pinjaman)
                                <tr>
                                    <td class="text-muted"><i class="far fa-calendar-alt me-1"></i> {{ $pinjaman->tanggal_pengajuan->format('d/m/Y') }}</td>
                                    <td>
                                        @if($pinjaman->status == 'menunggu')
                                            <span class="badge-soft" style="background: rgba(245, 158, 11, 0.1); color: #D97706;">Validasi</span>
                                        @elseif($pinjaman->status == 'disetujui')
                                            <span class="badge-soft" style="background: rgba(16, 185, 129, 0.1); color: #059669;">Disetujui</span>
                                        @elseif($pinjaman->status == 'ditolak')
                                            <span class="badge-soft" style="background: rgba(239, 68, 68, 0.1); color: #DC2626;">Ditolak</span>
                                        @else
                                            <span class="badge-soft" style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600);">Selesai</span>
                                        @endif
                                    </td>
                                    <td class="text-end fw-bold" style="color: #D97706;">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted">
                                        <i class="fas fa-info-circle mb-2 fs-4"></i><br>
                                        Belum ada rekam jejak pinjaman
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
            title: 'Reset Semboyan Sandi?',
            html: "Anda akan mengubah kata sandi akses akun ini secara paksa menjadi:<br><br><div style='padding: 10px; background: rgba(139, 92, 246, 0.1); color: var(--violet-600); font-family: monospace; font-size: 1.2rem; font-weight: bold; border-radius: 8px;'>password123</div>",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#0284C7',
            cancelButtonColor: '#94A3B8',
            confirmButtonText: 'Setujui & Reset',
            cancelButtonText: 'Batal Tindakan',
            customClass: {
                confirmButton: 'btn btn-info text-white px-4 py-2 mx-2',
                cancelButton: 'btn btn-secondary px-4 py-2 mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('resetPasswordForm').submit();
            }
        })
    }

    // Confirm delete
    function confirmDelete() {
        Swal.fire({
            title: 'Hapus Keanggotaan?',
            text: "Data pribadi, riwayat simpanan, serta status kredit atas nama anggota ini akan dilenyapkan dari basis data secara permanen!",
            icon: 'error',
            showCancelButton: true,
            confirmButtonColor: '#EF4444',
            cancelButtonColor: '#94A3B8',
            confirmButtonText: 'Saya Perintah, Hapus',
            cancelButtonText: 'Urungkan niat',
            customClass: {
                confirmButton: 'btn btn-danger px-4 py-2 mx-2',
                cancelButton: 'btn btn-secondary px-4 py-2 mx-2'
            },
            buttonsStyling: false
        }).then((result) => {
            if (result.isConfirmed) {
                document.getElementById('deleteForm').submit();
            }
        })
    }
</script>
@endsection