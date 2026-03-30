@extends('layouts.master')

@section('title', 'Manajemen Pinjaman')

@section('content')
<div class="container-fluid px-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 pt-2">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div>
                <h2 class="mb-0">Manajemen Pinjaman</h2>
                <p class="mb-0" style="font-size:0.77rem; color:var(--text-muted); letter-spacing:0.07em; text-transform:uppercase; margin-top:2px;">
                    Verifikasi & kelola pengajuan pinjaman anggota
                </p>
            </div>
        </div>
    </div>

    {{-- Divider --}}
    <div style="height:2px; background:linear-gradient(90deg,var(--red-primary),rgba(192,57,43,0.15),transparent); margin-bottom:2rem; border-radius:2px;"></div>

    {{-- ── Stat Cards ── --}}
    <div class="row g-3 mb-4">
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100" style="border-top-color:var(--neutral-400);">
                <div class="card-body p-3">
                    <div class="stat-label mb-1">Semua</div>
                    <div class="stat-value">{{ $totalSemua }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100" style="border-top-color:#E67E22;">
                <div class="card-body p-3">
                    <div class="stat-label mb-1">Menunggu</div>
                    <div class="stat-value" style="color:#E67E22;">{{ $totalMenunggu }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100" style="border-top-color:#27AE60;">
                <div class="card-body p-3">
                    <div class="stat-label mb-1">Disetujui</div>
                    <div class="stat-value" style="color:#27AE60;">{{ $totalDisetujui }}</div>
                </div>
            </div>
        </div>
        <div class="col-6 col-md-3">
            <div class="card stat-card h-100" style="border-top-color:#2E86C1;">
                <div class="card-body p-3">
                    <div class="stat-label mb-1">Lunas</div>
                    <div class="stat-value" style="color:#2E86C1;">{{ $totalLunas }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Filter & Search ── --}}
    <div class="card mb-4">
        <div class="card-body p-3">
            <form method="GET" action="{{ route('admin.pinjaman.index') }}" class="d-flex flex-wrap gap-2 align-items-end">
                <div style="flex:1; min-width:200px;">
                    <label class="form-label">Cari Anggota</label>
                    <div style="position:relative;">
                        <i class="fas fa-search" style="position:absolute; left:12px; top:50%; transform:translateY(-50%); color:var(--text-muted); font-size:0.8rem;"></i>
                        <input type="text" name="search" class="form-control" style="padding-left:34px;"
                               value="{{ request('search') }}" placeholder="Nama anggota...">
                    </div>
                </div>
                <div style="min-width:160px;">
                    <label class="form-label">Status</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu"  {{ request('status') == 'menunggu'  ? 'selected' : '' }}>Menunggu</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>Disetujui</option>
                        <option value="ditolak"   {{ request('status') == 'ditolak'   ? 'selected' : '' }}>Ditolak</option>
                        <option value="lunas"     {{ request('status') == 'lunas'     ? 'selected' : '' }}>Lunas</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary btn-sm">
                        <i class="fas fa-filter me-1"></i> Filter
                    </button>
                    <a href="{{ route('admin.pinjaman.index') }}" class="btn btn-secondary btn-sm">
                        <i class="fas fa-times me-1"></i> Reset
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Tabel ── --}}
    <div class="card" style="border-top:3px solid var(--red-primary);">
        <div class="card-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                    <i class="fas fa-list" style="color:var(--red-primary);font-size:0.78rem;"></i>
                </div>
                Daftar Pengajuan Pinjaman
            </div>
            <span class="badge bg-secondary">{{ $pinjamans->total() }} Data</span>
        </div>

        <div class="card-body p-0">
            @if($pinjamans->isEmpty())
                <div class="text-center py-5 px-4">
                    <div style="width:64px;height:64px;border-radius:50%;background:var(--red-pale);display:flex;align-items:center;justify-content:center;margin:0 auto 1.25rem;">
                        <i class="fas fa-hand-holding-usd" style="font-size:1.6rem; color:var(--red-primary); opacity:0.5;"></i>
                    </div>
                    <h5 style="font-family:'Playfair Display',serif; color:var(--text-primary); margin-bottom:0.5rem;">Tidak Ada Data</h5>
                    <p style="color:var(--text-muted); font-size:0.875rem;">Belum ada pengajuan pinjaman.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">No</th>
                                <th>Anggota</th>
                                <th>Tanggal</th>
                                <th>Jumlah</th>
                                <th class="text-center">Jenis</th>
                                <th class="text-center">Angsuran</th>
                                <th>Bunga</th>
                                <th>Total Bayar</th>
                                <th>Sisa</th>
                                <th class="text-center">Status</th>
                                <th class="px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjamans as $index => $pinjaman)
                            <tr>
                                <td class="px-4" style="color:var(--text-muted); font-size:0.8rem;">
                                    {{ $pinjamans->firstItem() + $index }}
                                </td>
                                <td>
                                    <div style="font-weight:600; font-size:0.85rem; color:var(--text-primary);">
                                        {{ $pinjaman->anggota->user->name ?? '-' }}
                                    </div>
                                    <div style="font-size:0.72rem; color:var(--text-muted);">
                                        PNJ-{{ str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT) }}
                                    </div>
                                </td>
                                <td style="font-size:0.82rem;">
                                    {{ $pinjaman->tanggal_pengajuan->format('d/m/Y') }}
                                </td>
                                <td style="font-weight:600; color:var(--text-primary);">
                                    Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}
                                </td>
                                <td class="text-center">
                                    <span class="badge bg-primary">{{ ucfirst($pinjaman->jenis_pinjaman) }}</span>
                                </td>
                                <td class="text-center" style="font-size:0.82rem;">
                                    @if($pinjaman->lama_angsuran)
                                        {{ $pinjaman->lama_angsuran }} bln
                                    @else
                                        <span style="color:var(--text-muted);">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pinjaman->bunga_persen)
                                        <span class="badge bg-warning">{{ $pinjaman->bunga_persen }}%</span>
                                    @else
                                        <span style="font-size:0.75rem; color:var(--text-muted); font-style:italic;">Belum diset</span>
                                    @endif
                                </td>
                                <td style="font-weight:600; color:var(--red-primary);">
                                    @if($pinjaman->total_bayar)
                                        Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}
                                    @else
                                        <span style="color:var(--text-muted);">—</span>
                                    @endif
                                </td>
                                <td>
                                    @if($pinjaman->sisa_pinjaman !== null && $pinjaman->status === 'disetujui')
                                        @php $pct = $pinjaman->total_bayar > 0 ? ($pinjaman->total_terbayar / $pinjaman->total_bayar) * 100 : 0; @endphp
                                        <div style="font-size:0.8rem; font-weight:600; color:var(--red-primary);">
                                            Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}
                                        </div>
                                        <div style="height:4px; background:var(--neutral-200); border-radius:2px; margin-top:3px; width:80px;">
                                            <div style="height:100%; width:{{ $pct }}%; background:var(--red-primary); border-radius:2px;"></div>
                                        </div>
                                    @else
                                        <span style="color:var(--text-muted); font-size:0.8rem;">—</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($pinjaman->status == 'menunggu')
                                        <span class="badge bg-warning"><i class="fas fa-clock me-1" style="font-size:0.5rem;"></i>Menunggu</span>
                                    @elseif($pinjaman->status == 'disetujui')
                                        <span class="badge bg-success"><i class="fas fa-check me-1" style="font-size:0.5rem;"></i>Disetujui</span>
                                    @elseif($pinjaman->status == 'ditolak')
                                        <span class="badge bg-danger"><i class="fas fa-times me-1" style="font-size:0.5rem;"></i>Ditolak</span>
                                    @else
                                        <span class="badge bg-info"><i class="fas fa-check-double me-1" style="font-size:0.5rem;"></i>Lunas</span>
                                    @endif
                                </td>
                                <td class="px-4 text-center">
                                    <a href="{{ route('admin.pinjaman.show', $pinjaman->id) }}"
                                       class="btn btn-outline-primary btn-sm d-inline-flex align-items-center gap-1">
                                        <i class="fas fa-eye" style="font-size:0.7rem;"></i> Detail
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top:1px solid var(--neutral-200);">
                    <div style="font-size:0.8rem; color:var(--text-muted);">
                        Menampilkan <strong style="color:var(--text-primary);">{{ $pinjamans->firstItem() }}</strong>
                        – <strong style="color:var(--text-primary);">{{ $pinjamans->lastItem() }}</strong>
                        dari <strong style="color:var(--text-primary);">{{ $pinjamans->total() }}</strong> data
                    </div>
                    {{ $pinjamans->links() }}
                </div>
            @endif
        </div>
    </div>

</div>
@endsection