@extends('layouts.master')

@section('title', 'Manajemen Pinjaman')

@section('content')
<style>
    /* Styling khusus dashboard admin pinjaman selaras dengan tema baru */
    .dashboard-header {
        background: linear-gradient(135deg, rgba(139, 92, 246, 0.1), rgba(217, 70, 239, 0.05));
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        border: 1px solid rgba(139, 92, 246, 0.2);
        box-shadow: 0 10px 30px rgba(139, 92, 246, 0.05);
    }
    
    .glass-stat-card {
        background: rgba(255, 255, 255, 0.85);
        backdrop-filter: blur(12px);
        -webkit-backdrop-filter: blur(12px);
        border: 1px solid rgba(139, 92, 246, 0.15);
        border-radius: 16px;
        transition: all 0.3s ease;
        box-shadow: 0 8px 25px rgba(0, 0, 0, 0.03);
    }
    .glass-stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 30px rgba(139, 92, 246, 0.12);
        border-color: rgba(139, 92, 246, 0.3);
    }

    .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(139, 92, 246, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        overflow: hidden;
    }
    .panel-header {
        background: rgba(139, 92, 246, 0.04);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: var(--purple-deep);
    }

    .table-modern {
        border-collapse: separate;
        border-spacing: 0;
        margin-bottom: 0;
    }
    .table-modern tbody tr {
        transition: all 0.2s;
    }
    .table-modern tbody tr:hover {
        background-color: #fcfbfe !important;
    }
    .table-modern th {
        border: none !important;
        text-transform: uppercase;
        font-size: 0.75rem;
        letter-spacing: 0.05em;
        color: var(--text-muted);
        font-weight: 700;
        padding: 15px;
        background: rgba(139, 92, 246, 0.02);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1) !important;
    }
    .table-modern td {
        vertical-align: middle;
        padding: 12px 15px;
        border-bottom: 1px solid rgba(0, 0, 0, 0.03);
    }

    /* Filter Card */
    .filter-card {
        border-radius: 16px;
        background: white;
        border: 1px solid rgba(139, 92, 246, 0.1);
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    
    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 0.6rem 1rem;
        font-size: 0.9rem;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--violet-500);
        box-shadow: 0 0 0 0.25rem rgba(139, 92, 246, 0.25);
    }

    .badge-modern {
        padding: 6px 12px;
        border-radius: 20px;
        font-weight: 600;
        letter-spacing: 0.02em;
        font-size: 0.72rem;
    }
</style>

<div class="container-fluid px-4 pt-3 pb-5">

    {{-- ── Page Header ── --}}
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-600), var(--cyan-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-hand-holding-usd"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Manajemen Pinjaman</h2>
                <p class="mb-0" style="font-size: 0.9rem; color: var(--text-muted); margin-top: 2px;">
                    Verifikasi, pantau, dan kelola pengajuan kredit anggota.
                </p>
            </div>
        </div>
    </div>

    {{-- ── Stat Cards ── --}}
    <div class="row g-4 mb-4">
        <!-- Semua -->
        <div class="col-6 col-md-3">
            <div class="card glass-stat-card h-100" style="border-top: 4px solid var(--violet-400);">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <div style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 8px;">Total Data</div>
                    <div style="font-size: 2rem; font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--text-main);">{{ $totalSemua }}</div>
                </div>
            </div>
        </div>
        <!-- Menunggu -->
        <div class="col-6 col-md-3">
            <div class="card glass-stat-card h-100" style="border-top: 4px solid #F59E0B;">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <div style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 8px;">Menunggu</div>
                    <div style="font-size: 2rem; font-family: 'Outfit', sans-serif; font-weight: 800; color: #F59E0B;">{{ $totalMenunggu }}</div>
                </div>
            </div>
        </div>
        <!-- Disetujui -->
        <div class="col-6 col-md-3">
            <div class="card glass-stat-card h-100" style="border-top: 4px solid #10B981;">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <div style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 8px;">Aktif / Disetujui</div>
                    <div style="font-size: 2rem; font-family: 'Outfit', sans-serif; font-weight: 800; color: #10B981;">{{ $totalDisetujui }}</div>
                </div>
            </div>
        </div>
        <!-- Lunas -->
        <div class="col-6 col-md-3">
            <div class="card glass-stat-card h-100" style="border-top: 4px solid #0EA5E9;">
                <div class="card-body p-4 d-flex flex-column align-items-center justify-content-center text-center">
                    <div style="font-size: 0.8rem; font-weight: 600; text-transform: uppercase; letter-spacing: 0.05em; color: var(--text-muted); margin-bottom: 8px;">Lunas</div>
                    <div style="font-size: 2rem; font-family: 'Outfit', sans-serif; font-weight: 800; color: #0EA5E9;">{{ $totalLunas }}</div>
                </div>
            </div>
        </div>
    </div>

    {{-- ── Filter & Search ── --}}
    <div class="card filter-card mb-4">
        <div class="card-body p-4">
            <form method="GET" action="{{ route('admin.pinjaman.index') }}" class="d-flex flex-wrap gap-3 align-items-end">
                <div style="flex: 1; min-width: 250px;">
                    <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Cari Anggota</label>
                    <div style="position: relative;">
                        <i class="fas fa-search" style="position: absolute; left: 14px; top: 50%; transform: translateY(-50%); color: var(--violet-400);"></i>
                        <input type="text" name="search" class="form-control" style="padding-left: 40px;" value="{{ request('search') }}" placeholder="Cari nama peminjam...">
                    </div>
                </div>
                <div style="min-width: 200px;">
                    <label class="form-label" style="font-size: 0.8rem; font-weight: 600; color: var(--text-muted);">Status Pengajuan</label>
                    <select name="status" class="form-select">
                        <option value="">Semua Status</option>
                        <option value="menunggu"  {{ request('status') == 'menunggu'  ? 'selected' : '' }}>🕒 Menunggu Verifikasi</option>
                        <option value="disetujui" {{ request('status') == 'disetujui' ? 'selected' : '' }}>✅ Sedang Berjalan</option>
                        <option value="ditolak"   {{ request('status') == 'ditolak'   ? 'selected' : '' }}>❌ Ditolak</option>
                        <option value="lunas"     {{ request('status') == 'lunas'     ? 'selected' : '' }}>🏆 Lunas</option>
                    </select>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; padding: 0.6rem 1.5rem; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.3);">
                        <i class="fas fa-filter me-1"></i> Saring
                    </button>
                    <a href="{{ route('admin.pinjaman.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.6rem 1.2rem; border-radius: 10px; font-weight: 600;">
                        <i class="fas fa-undo-alt"></i>
                    </a>
                </div>
            </form>
        </div>
    </div>

    {{-- ── Tabel ── --}}
    <div class="card panel-card">
        <div class="card-header panel-header d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center gap-2">
                <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4);">
                    <i class="fas fa-list"></i>
                </div>
                Daftar Registrasi Kredit
            </div>
            <span style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); padding: 4px 12px; border-radius: 20px; font-size: 0.8rem; font-weight: 600;">
                {{ $pinjamans->total() }} Data
            </span>
        </div>

        <div class="card-body p-0">
            @if($pinjamans->isEmpty())
                <div class="text-center py-5 px-4">
                    <div style="width: 70px; height: 70px; border-radius: 50%; background: rgba(139, 92, 246, 0.05); display: flex; align-items: center; justify-content: center; margin: 0 auto 1.5rem;">
                        <i class="fas fa-folder-open" style="font-size: 2rem; color: var(--violet-300);"></i>
                    </div>
                    <h5 style="font-family: 'Outfit', sans-serif; font-weight: 700; color: var(--text-primary); margin-bottom: 0.5rem;">Koleksi Data Kosong</h5>
                    <p style="color: var(--text-muted); font-size: 0.9rem;">Belum ada pengajuan pinjaman yang tercatat dengan filter tersebut.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-modern mb-0" style="min-width: 1000px;">
                        <thead>
                            <tr>
                                <th class="ps-4">No. Ref</th>
                                <th>Data Debitur</th>
                                <th>Jumlah Plafon</th>
                                <th class="text-center">Skema</th>
                                <th>Kewajiban</th>
                                <th class="text-center">Status</th>
                                <th class="pe-4 text-center">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjamans as $index => $pinjaman)
                            <tr>
                                <td class="ps-4">
                                    <div style="font-weight: 700; color: var(--violet-600); font-size: 0.8rem;">PNJ-{{ str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT) }}</div>
                                    <div style="font-size: 0.75rem; color: var(--text-muted);">{{ $pinjaman->tanggal_pengajuan->format('d M Y') }}</div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-2 d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; background: rgba(139, 92, 246, 0.1); color: var(--violet-500);">
                                            <i class="fas fa-user" style="font-size: 0.75rem;"></i>
                                        </div>
                                        <div>
                                            <div style="font-weight: 600; font-size: 0.85rem; color: var(--text-primary);">{{ $pinjaman->anggota->user->name ?? '-' }}</div>
                                            <div style="font-size: 0.75rem; color: var(--text-muted);">NIK: {{ $pinjaman->anggota->nik ?? '-' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div style="font-weight: 700; color: var(--text-primary);">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</div>
                                    @if($pinjaman->lama_angsuran)
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">Tenor: {{ $pinjaman->lama_angsuran }} bln @ {{ $pinjaman->bunga_persen ?? 0 }}%</div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    <span style="font-size: 0.7rem; padding: 4px 10px; border-radius: 6px; background: rgba(34, 211, 238, 0.1); color: #0284C7; font-weight: 700; text-transform: uppercase;">
                                        {{ $pinjaman->jenis_pinjaman }}
                                    </span>
                                </td>
                                <td>
                                    @if($pinjaman->status === 'disetujui' && $pinjaman->sisa_pinjaman !== null)
                                        @php $pct = $pinjaman->total_bayar > 0 ? ($pinjaman->total_terbayar / $pinjaman->total_bayar) * 100 : 0; @endphp
                                        <div style="font-size: 0.8rem; font-weight: 700; color: var(--fuchsia-500);">Sisa: Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</div>
                                        <div class="d-flex align-items-center gap-2 mt-1">
                                            <div style="flex: 1; height: 5px; background: rgba(217, 70, 239, 0.15); border-radius: 3px;">
                                                <div style="height: 100%; width: {{ $pct }}%; background: var(--fuchsia-500); border-radius: 3px;"></div>
                                            </div>
                                            <div style="font-size: 0.65rem; color: var(--text-muted); font-weight: 600;">{{ round($pct) }}%</div>
                                        </div>
                                    @else
                                        <div style="font-size: 0.8rem; font-weight: 700; color: var(--text-primary);">
                                            @if($pinjaman->total_bayar) Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }} @else — @endif
                                        </div>
                                        <div style="font-size: 0.75rem; color: var(--text-muted);">Total Bayar</div>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($pinjaman->status == 'menunggu')
                                        <span class="badge-modern" style="background: rgba(245, 158, 11, 0.1); color: #D97706; border: 1px solid rgba(245, 158, 11, 0.2);"><i class="fas fa-clock me-1"></i> Menunggu Review</span>
                                    @elseif($pinjaman->status == 'disetujui')
                                        <span class="badge-modern" style="background: linear-gradient(135deg, #10B981, #059669); color: white; box-shadow: 0 4px 10px rgba(16, 185, 129, 0.3);"><i class="fas fa-check me-1"></i> Berjalan</span>
                                    @elseif($pinjaman->status == 'ditolak')
                                        <span class="badge-modern" style="background: rgba(239, 68, 68, 0.1); color: #EF4444; border: 1px solid rgba(239, 68, 68, 0.2);"><i class="fas fa-times me-1"></i> Ditolak</span>
                                    @else
                                        <span class="badge-modern" style="background: rgba(14, 165, 233, 0.1); color: #0284C7; border: 1px solid rgba(14, 165, 233, 0.2);"><i class="fas fa-check-double me-1"></i> Lunas</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-center">
                                    <a href="{{ route('admin.pinjaman.show', $pinjaman->id) }}" 
                                       class="btn btn-sm" style="background: rgba(139, 92, 246, 0.1); color: var(--violet-600); font-weight: 600; border-radius: 8px; padding: 5px 12px;">
                                        <i class="fas fa-eye me-1"></i> Tinjau
                                    </a>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                <div class="d-flex justify-content-between align-items-center px-4 py-3" style="border-top: 1px solid rgba(139, 92, 246, 0.1); background: rgba(139, 92, 246, 0.02);">
                    <div style="font-size: 0.8rem; color: var(--text-muted); font-weight: 500;">
                        Menampilkan <span style="font-weight: 700; color: var(--violet-600);">{{ $pinjamans->firstItem() }}</span> 
                        - <span style="font-weight: 700; color: var(--violet-600);">{{ $pinjamans->lastItem() }}</span> 
                        dari <span style="font-weight: 700; color: var(--text-primary);">{{ $pinjamans->total() }}</span> Entri
                    </div>
                    <div>
                        {{ $pinjamans->links() }}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection