@extends('layouts.master')

@section('title', 'Manajemen Anggota')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }
    .btn-action {
        margin: 0 2px;
        transition: all 0.2s;
    }
    .btn-action:hover {
        transform: translateY(-2px);
        box-shadow: 0 2px 5px rgba(0,0,0,0.2);
    }
    .member-card {
        transition: transform 0.2s;
        border-left: 4px solid transparent;
    }
    .member-card:hover {
        transform: translateX(5px);
        border-left-color: #667eea;
    }
    .stats-card {
        border-radius: 10px;
        border: none;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }
    .stats-icon {
        width: 50px;
        height: 50px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 24px;
    }
    .table > tbody > tr {
        cursor: pointer;
    }
    .table > tbody > tr:hover {
        background-color: #f8f9fa;
    }
    .avatar-circle {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: bold;
        font-size: 18px;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-users me-2"></i>Manajemen Anggota
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item active">Anggota</li>
                </ol>
            </nav>
        </div>
    </div>

    <!-- Statistics Cards -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card border-left-primary h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                                Total Anggota</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $totalAnggota ?? $anggotas->total() }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="stats-icon bg-primary text-white">
                                <i class="fas fa-users"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card border-left-success h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                Anggota Aktif</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $anggotaAktif ?? $anggotas->count() }}</div>
                        </div>
                        <div class="col-auto">
                            <div class="stats-icon bg-success text-white">
                                <i class="fas fa-user-check"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card border-left-info h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-1">
                                Total Simpanan</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($totalSimpanan ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="stats-icon bg-info text-white">
                                <i class="fas fa-piggy-bank"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card stats-card border-left-warning h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                                Total Pinjaman</div>
                            <div class="h5 mb-0 font-weight-bold text-gray-800">
                                Rp {{ number_format($totalPinjaman ?? 0, 0, ',', '.') }}
                            </div>
                        </div>
                        <div class="col-auto">
                            <div class="stats-icon bg-warning text-white">
                                <i class="fas fa-hand-holding-usd"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Filter dan Pencarian -->
    <div class="card shadow mb-4">
        <div class="card-header">
            <div class="d-flex justify-content-between align-items-center">
                <h6 class="m-0 font-weight-bold">
                    <i class="fas fa-search me-2"></i>Filter & Pencarian
                </h6>
                <span class="badge bg-light text-dark">Total: {{ $anggotas->total() }} Anggota</span>
            </div>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('admin.anggota.index') }}" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label">Pencarian</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" 
                               name="search" 
                               class="form-control" 
                               placeholder="Cari nama, NIK, email, no. HP..." 
                               value="{{ request('search') }}">
                    </div>
                    <small class="text-muted">Cari berdasarkan nama, NIK, email, atau no. HP</small>
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Daftar Dari</label>
                    <input type="date" name="tanggal_awal" class="form-control" value="{{ request('tanggal_awal') }}">
                </div>
                <div class="col-md-3">
                    <label class="form-label">Tanggal Daftar Sampai</label>
                    <input type="date" name="tanggal_akhir" class="form-control" value="{{ request('tanggal_akhir') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button class="btn btn-primary w-100" type="submit">
                        <i class="fas fa-filter me-2"></i>Filter
                    </button>
                </div>
            </form>
            
            @if(request()->has('search') || request()->has('tanggal_awal') || request()->has('tanggal_akhir'))
            <div class="mt-3">
                <a href="{{ route('admin.anggota.index') }}" class="btn btn-sm btn-secondary">
                    <i class="fas fa-times me-1"></i>Reset Filter
                </a>
            </div>
            @endif
        </div>
    </div>

    <!-- Tombol Tambah Anggota -->
    <div class="mb-4">
        <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary">
            <i class="fas fa-user-plus me-2"></i>Tambah Anggota Baru
        </a>
        <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
            <i class="fas fa-file-import me-2"></i>Import Excel
        </button>
        <button type="button" class="btn btn-info" onclick="exportExcel()">
            <i class="fas fa-file-excel me-2"></i>Export Excel
        </button>
    </div>

    <!-- Tabel Anggota -->
    <div class="card shadow mb-4">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-list me-2"></i>Daftar Anggota
            </h6>
            <div class="dropdown">
                <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                    <i class="fas fa-download me-1"></i>Export
                </button>
                <ul class="dropdown-menu">
                    <li><a class="dropdown-item" href="#" onclick="exportPDF()"><i class="fas fa-file-pdf me-2 text-danger"></i>PDF</a></li>
                    <li><a class="dropdown-item" href="#" onclick="exportExcel()"><i class="fas fa-file-excel me-2 text-success"></i>Excel</a></li>
                    <li><a class="dropdown-item" href="#" onclick="printTable()"><i class="fas fa-print me-2 text-info"></i>Print</a></li>
                </ul>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover" id="dataTable" width="100%" cellspacing="0">
                    <thead class="bg-light">
                        <tr>
                            <th width="5%">No</th>
                            <th width="10%">Foto</th>
                            <th width="15%">Nama</th>
                            <th width="10%">Username</th>
                            <th width="15%">Email</th>
                            <th width="10%">NIK</th>
                            <th width="10%">No. HP</th>
                            <th width="10%">Tgl Daftar</th>
                            <th width="5%">Status</th>
                            <th width="15%">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($anggotas as $index => $anggota)
                        <tr class="member-card" onclick="viewDetail({{ $anggota->id }})">
                            <td>{{ $anggotas->firstItem() + $index }}</td>
                            <td class="text-center">
                                @if($anggota->foto)
                                    <img src="{{ asset('storage/' . $anggota->foto) }}" 
                                         alt="Foto" 
                                         class="rounded-circle" 
                                         width="40" height="40"
                                         style="object-fit: cover;">
                                @else
                                    <div class="avatar-circle mx-auto">
                                        {{ strtoupper(substr($anggota->user->name, 0, 2)) }}
                                    </div>
                                @endif
                            </td>
                            <td>
                                <strong>{{ $anggota->user->name }}</strong>
                                <br>
                                <small class="text-muted">ID: AG-{{ str_pad($anggota->id, 5, '0', STR_PAD_LEFT) }}</small>
                            </td>
                            <td>{{ $anggota->user->username }}</td>
                            <td>{{ $anggota->user->email }}</td>
                            <td>{{ $anggota->nik }}</td>
                            <td>{{ $anggota->no_hp }}</td>
                            <td>{{ $anggota->tanggal_daftar->format('d/m/Y') }}</td>
                            <td class="text-center">
                                @if($anggota->user->is_active ?? true)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{ route('admin.anggota.show', $anggota->id) }}" 
                                       class="btn btn-info btn-sm btn-action" 
                                       title="Detail"
                                       onclick="event.stopPropagation()">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('admin.anggota.edit', $anggota->id) }}" 
                                       class="btn btn-warning btn-sm btn-action" 
                                       title="Edit"
                                       onclick="event.stopPropagation()">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <button type="button" 
                                            class="btn btn-primary btn-sm btn-action" 
                                            title="Reset Password"
                                            onclick="event.stopPropagation(); resetPassword({{ $anggota->id }})">
                                        <i class="fas fa-key"></i>
                                    </button>
                                    <button type="button" 
                                            class="btn btn-danger btn-sm btn-action" 
                                            title="Hapus"
                                            onclick="event.stopPropagation(); confirmDelete({{ $anggota->id }})">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5">
                                <i class="fas fa-users fa-4x mb-3 text-muted"></i>
                                <h5 class="text-muted">Tidak ada data anggota</h5>
                                <a href="{{ route('admin.anggota.create') }}" class="btn btn-primary mt-3">
                                    <i class="fas fa-plus me-2"></i>Tambah Anggota Pertama
                                </a>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="d-flex justify-content-between align-items-center mt-4">
                <div class="text-muted">
                    Menampilkan {{ $anggotas->firstItem() ?? 0 }} - {{ $anggotas->lastItem() ?? 0 }} 
                    dari {{ $anggotas->total() }} data
                </div>
                <div>
                    {{ $anggotas->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Import Excel -->
<div class="modal fade" id="importModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header bg-success text-white">
                <h5 class="modal-title">
                    <i class="fas fa-file-import me-2"></i>Import Data Anggota
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('admin.anggota.import') }}" enctype="multipart/form-data">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Pilih File Excel</label>
                        <input type="file" name="file" class="form-control" accept=".xlsx,.xls,.csv" required>
                        <small class="text-muted">
                            Format file: .xlsx, .xls, atau .csv. 
                            <a href="#" class="text-primary">Download template</a>
                        </small>
                    </div>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        Pastikan data sesuai dengan template yang disediakan.
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Import</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Form Delete (hidden) -->
<form id="deleteForm" method="POST" style="display: none;">
    @csrf
    @method('DELETE')
</form>

<!-- Form Reset Password (hidden) -->
<form id="resetPasswordForm" method="POST" style="display: none;">
    @csrf
    @method('PUT')
</form>
@endsection

@section('scripts')
<script>
    // Konfirmasi hapus
    function confirmDelete(id) {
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
                var form = document.getElementById('deleteForm');
                form.action = '/admin/anggota/' + id;
                form.submit();
            }
        })
    }

    // Reset password
    function resetPassword(id) {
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
                var form = document.getElementById('resetPasswordForm');
                form.action = '/admin/anggota/' + id + '/reset-password';
                form.submit();
            }
        })
    }

    // View detail
    function viewDetail(id) {
        window.location.href = '/admin/anggota/' + id;
    }

    // Export functions
    function exportPDF() {
        window.location.href = '{{ route("admin.anggota.export") }}?format=pdf&' + window.location.search.substring(1);
    }

    function exportExcel() {
        window.location.href = '{{ route("admin.anggota.export") }}?format=excel&' + window.location.search.substring(1);
    }

    function printTable() {
        window.print();
    }

    // Initialize tooltips
    var tooltipTriggerList = [].slice.call(document.querySelectorAll('[title]'))
    var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
        return new bootstrap.Tooltip(tooltipTriggerEl)
    });

    // Auto hide alert
    setTimeout(function() {
        document.querySelectorAll('.alert').forEach(function(alert) {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>
@endsection