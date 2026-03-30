@extends('layouts.master')

@section('title', 'Detail Pinjaman - Admin')

@section('content')
<div class="container-fluid px-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4 pt-2">
        <div class="d-flex align-items-center gap-3">
            <div class="page-header-icon">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div>
                <h2 class="mb-0">Detail Pinjaman</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0" style="font-size:0.75rem;">
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.dashboard') }}" style="color:var(--red-primary); text-decoration:none;">Dashboard</a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('admin.pinjaman.index') }}" style="color:var(--red-primary); text-decoration:none;">Pinjaman</a>
                        </li>
                        <li class="breadcrumb-item active" style="color:var(--text-muted);">Detail</li>
                    </ol>
                </nav>
            </div>
        </div>
        <a href="{{ route('admin.pinjaman.index') }}" class="btn btn-secondary btn-sm d-flex align-items-center gap-2">
            <i class="fas fa-arrow-left" style="font-size:0.75rem;"></i> Kembali
        </a>
    </div>

    {{-- Divider --}}
    <div style="height:2px; background:linear-gradient(90deg,var(--red-primary),rgba(192,57,43,0.15),transparent); margin-bottom:2rem; border-radius:2px;"></div>

    {{-- ── Status Banner ── --}}
    @if($pinjaman->status == 'menunggu')
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:#FFF8E6; border:1px solid #F6D860; border-left:4px solid #E67E22;">
            <i class="fas fa-clock" style="color:#E67E22; font-size:1.1rem;"></i>
            <span style="font-weight:600; color:#7A5500;">Menunggu Verifikasi Admin</span>
        </div>
    @elseif($pinjaman->status == 'disetujui')
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:#EEF9F2; border:1px solid #A3D9B1; border-left:4px solid #27AE60;">
            <i class="fas fa-check-circle" style="color:#27AE60; font-size:1.1rem;"></i>
            <span style="font-weight:600; color:#1E7C3A;">Pinjaman Disetujui — Bunga {{ $pinjaman->bunga_persen }}%</span>
        </div>
    @elseif($pinjaman->status == 'ditolak')
        <div class="d-flex align-items-start gap-3 mb-4 p-3 rounded-3" style="background:var(--red-pale); border:1px solid #F1948A; border-left:4px solid var(--red-primary);">
            <i class="fas fa-times-circle" style="color:var(--red-primary); font-size:1.1rem; margin-top:2px;"></i>
            <div>
                <div style="font-weight:600; color:var(--red-deep);">Pinjaman Ditolak</div>
                @if($pinjaman->catatan_admin)
                    <div style="font-size:0.82rem; color:var(--red-deep); opacity:0.8; margin-top:3px;">{{ $pinjaman->catatan_admin }}</div>
                @endif
            </div>
        </div>
    @else
        <div class="d-flex align-items-center gap-3 mb-4 p-3 rounded-3" style="background:#EBF5FB; border:1px solid #AED6F1; border-left:4px solid #2E86C1;">
            <i class="fas fa-check-double" style="color:#2E86C1; font-size:1.1rem;"></i>
            <span style="font-weight:600; color:#1A5276;">Pinjaman Lunas</span>
        </div>
    @endif

    <div class="row g-3 mb-4">

        {{-- ── Info Pinjaman ── --}}
        <div class="col-md-6">
            <div class="card h-100" style="border-top:3px solid var(--red-primary);">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-info-circle" style="color:var(--red-primary);font-size:0.78rem;"></i>
                    </div>
                    Informasi Pinjaman
                </div>
                <div class="card-body p-0">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;width:45%;">No. Pengajuan</td>
                                <td style="font-weight:700;padding:0.8rem 1.25rem;">PNJ-{{ str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT) }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Anggota</td>
                                <td style="font-weight:600;padding:0.8rem 1.25rem;">{{ $pinjaman->anggota->user->name ?? '-' }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Tanggal Pengajuan</td>
                                <td style="padding:0.8rem 1.25rem;">{{ $pinjaman->tanggal_pengajuan->format('d F Y') }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Jumlah Pinjaman</td>
                                <td style="font-weight:700;color:var(--red-primary);font-size:1.05rem;padding:0.8rem 1.25rem;">
                                    Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}
                                </td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Jenis Pinjaman</td>
                                <td style="padding:0.8rem 1.25rem;">
                                    <span class="badge bg-primary">{{ ucfirst($pinjaman->jenis_pinjaman) }}</span>
                                </td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Lama Angsuran</td>
                                <td style="padding:0.8rem 1.25rem;">
                                    {{ $pinjaman->lama_angsuran ? $pinjaman->lama_angsuran . ' Bulan' : '—' }}
                                </td>
                            </tr>
                            <tr>
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Bunga</td>
                                <td style="padding:0.8rem 1.25rem;">
                                    @if($pinjaman->bunga_persen)
                                        <span class="badge bg-warning">{{ $pinjaman->bunga_persen }}%</span>
                                    @else
                                        <span style="font-size:0.8rem;color:var(--text-muted);font-style:italic;">Belum diset</span>
                                    @endif
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        {{-- ── Perhitungan / Form Verifikasi ── --}}
        <div class="col-md-6">

            {{-- Jika masih menunggu: tampilkan form verifikasi --}}
            @if($pinjaman->status == 'menunggu')
            <div class="card h-100" style="border-top:3px solid #E67E22;">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:#FEF5E7;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-gavel" style="color:#E67E22;font-size:0.78rem;"></i>
                    </div>
                    Verifikasi Pinjaman
                </div>
                <div class="card-body p-4">
                    <form method="POST" action="{{ route('admin.pinjaman.verifikasi', $pinjaman->id) }}">
                        @csrf
                        
                        {{-- Bunga --}}
                        <div class="mb-3">
                            <label class="form-label">Bunga Pinjaman (%)</label>
                            <div style="position:relative;">
                                <input type="number" name="bunga_persen" id="bunga_persen"
                                       class="form-control @error('bunga_persen') is-invalid @enderror"
                                       value="{{ old('bunga_persen') }}"
                                       min="0" step="0.01"
                                       placeholder="Contoh: 3"
                                       oninput="hitungPreview()">
                                <span style="position:absolute;right:12px;top:50%;transform:translateY(-50%);color:var(--text-muted);font-size:0.8rem;">%</span>
                            </div>
                            @error('bunga_persen')
                                <div style="font-size:0.78rem;color:var(--red-primary);margin-top:4px;">{{ $message }}</div>
                            @enderror
                            <div style="font-size:0.72rem;color:var(--text-muted);margin-top:4px;">
                                Wajib diisi saat menyetujui. Kosongkan jika menolak.
                            </div>
                        </div>

                        {{-- Preview Kalkulasi --}}
                        <div id="previewBox" style="display:none; background:var(--red-pale); border:1px solid rgba(192,57,43,0.15); border-radius:10px; padding:14px; margin-bottom:16px;">
                            <div style="font-size:0.68rem;font-weight:700;letter-spacing:0.1em;text-transform:uppercase;color:var(--red-primary);margin-bottom:10px;">
                                <i class="fas fa-calculator me-1"></i> Preview Kalkulasi
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:0.82rem;padding:4px 0;border-bottom:1px solid rgba(192,57,43,0.1);">
                                <span style="color:var(--text-secondary);">Pokok</span>
                                <span style="font-weight:600;">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:0.82rem;padding:4px 0;border-bottom:1px solid rgba(192,57,43,0.1);">
                                <span style="color:var(--text-secondary);">Total Bunga</span>
                                <span style="font-weight:600;" id="prev_bunga">—</span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:0.82rem;padding:4px 0;border-bottom:1px solid rgba(192,57,43,0.1);">
                                <span style="color:var(--text-secondary);">Total Bayar</span>
                                <span style="font-weight:700;color:var(--red-primary);" id="prev_total">—</span>
                            </div>
                            <div class="d-flex justify-content-between" style="font-size:0.82rem;padding:4px 0;" id="rowAngsuran">
                                <span style="color:var(--text-secondary);">Angsuran/Bulan</span>
                                <span style="font-weight:700;color:var(--red-primary);" id="prev_angsuran">—</span>
                            </div>
                        </div>

                        {{-- Catatan --}}
                        <div class="mb-4">
                            <label class="form-label">Catatan Admin <span style="color:var(--text-muted);font-weight:400;">(opsional)</span></label>
                            <textarea name="catatan_admin" class="form-control" rows="2"
                                      placeholder="Alasan penolakan atau catatan lainnya...">{{ old('catatan_admin') }}</textarea>
                        </div>

                        {{-- Buttons --}}
                        <div class="d-grid gap-2">
                            <button type="submit" name="status" value="disetujui"
                                    class="btn btn-primary d-flex align-items-center justify-content-center gap-2">
                                <i class="fas fa-check-circle"></i> Setujui Pinjaman
                            </button>
                            <button type="submit" name="status" value="ditolak"
                                    class="btn btn-danger d-flex align-items-center justify-content-center gap-2"
                                    onclick="document.getElementById('bunga_persen').removeAttribute('required')">
                                <i class="fas fa-times-circle"></i> Tolak Pinjaman
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            {{-- Jika sudah disetujui: tampilkan perhitungan --}}
            @elseif($pinjaman->status == 'disetujui')
            <div class="card h-100" style="border-top:3px solid #27AE60;">
                <div class="card-header d-flex align-items-center gap-2">
                    <div style="width:28px;height:28px;border-radius:6px;background:#E8F8ED;display:flex;align-items:center;justify-content:center;">
                        <i class="fas fa-calculator" style="color:#27AE60;font-size:0.78rem;"></i>
                    </div>
                    Perhitungan Pinjaman
                </div>
                <div class="card-body p-0">
                    <table class="table table-borderless mb-0">
                        <tbody>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;width:50%;">Potongan Admin (8%)</td>
                                <td style="font-weight:600;color:#E67E22;padding:0.8rem 1.25rem;">- Rp {{ number_format($pinjaman->jumlah * 0.08, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Dana Diterima</td>
                                <td style="font-weight:700;color:#27AE60;padding:0.8rem 1.25rem;">Rp {{ number_format($pinjaman->jumlah * 0.92, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Total Bunga</td>
                                <td style="font-weight:600;padding:0.8rem 1.25rem;">Rp {{ number_format($pinjaman->total_bayar - $pinjaman->jumlah, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Total Wajib Bayar</td>
                                <td style="font-weight:700;color:var(--red-primary);font-size:1.05rem;padding:0.8rem 1.25rem;">Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Angsuran / Bulan</td>
                                <td style="font-weight:700;color:var(--red-primary);padding:0.8rem 1.25rem;">Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}</td>
                            </tr>
                            <tr style="border-bottom:1px solid var(--neutral-200);">
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Total Terbayar</td>
                                <td style="font-weight:600;color:#27AE60;padding:0.8rem 1.25rem;">Rp {{ number_format($pinjaman->total_terbayar, 0, ',', '.') }}</td>
                            </tr>
                            <tr>
                                <td style="font-size:0.8rem;color:var(--text-muted);padding:0.8rem 1.25rem;">Sisa Pinjaman</td>
                                <td style="font-weight:700;color:var(--red-primary);padding:0.8rem 1.25rem;">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            @endif
        </div>
    </div>

    {{-- ── Progress (jika disetujui) ── --}}
    @if($pinjaman->status == 'disetujui' && $pinjaman->total_bayar)
    @php
        $pct = $pinjaman->total_bayar > 0 ? ($pinjaman->total_terbayar / $pinjaman->total_bayar) * 100 : 0;
    @endphp
    <div class="card mb-4" style="border-top:3px solid #2E86C1;">
        <div class="card-header d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;border-radius:6px;background:#EBF5FB;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-chart-line" style="color:#2E86C1;font-size:0.78rem;"></i>
            </div>
            Progress Pembayaran
        </div>
        <div class="card-body p-4">
            <div class="d-flex justify-content-between mb-2">
                <span style="font-size:0.8rem;color:var(--text-muted);">{{ $pinjaman->angsurans->count() }} / {{ $pinjaman->lama_angsuran ?? '?' }} angsuran</span>
                <span style="font-weight:700;font-size:0.9rem;">{{ number_format($pct, 1) }}%</span>
            </div>
            <div style="height:10px;background:var(--neutral-200);border-radius:5px;overflow:hidden;margin-bottom:1.25rem;">
                <div style="height:100%;width:{{ $pct }}%;background:linear-gradient(90deg,var(--red-primary),var(--red-light));border-radius:5px;"></div>
            </div>
            <div class="row g-3">
                <div class="col-4">
                    <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.07em;">Terbayar</div>
                    <div style="font-weight:700;color:#27AE60;font-size:0.95rem;">Rp {{ number_format($pinjaman->total_terbayar, 0, ',', '.') }}</div>
                </div>
                <div class="col-4">
                    <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.07em;">Sisa</div>
                    <div style="font-weight:700;color:var(--red-primary);font-size:0.95rem;">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</div>
                </div>
                <div class="col-4">
                    <div style="font-size:0.7rem;color:var(--text-muted);text-transform:uppercase;letter-spacing:0.07em;">Total</div>
                    <div style="font-weight:700;font-size:0.95rem;">Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}</div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Form Input Angsuran (hanya jika disetujui) ── --}}
    @if($pinjaman->status == 'disetujui')
    <div class="card mb-4" style="border-top:3px solid var(--red-primary);">
        <div class="card-header d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;border-radius:6px;background:var(--red-pale);display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-plus-circle" style="color:var(--red-primary);font-size:0.78rem;"></i>
            </div>
            Input Pembayaran Angsuran
        </div>
        <div class="card-body p-4">
            <form method="POST" action="{{ route('admin.pinjaman.angsuran', $pinjaman->id) }}">
                @csrf
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label">Jumlah Bayar</label>
                        <div style="position:relative;">
                            <span style="position:absolute;left:0;top:0;bottom:0;width:48px;display:flex;align-items:center;justify-content:center;background:var(--neutral-100);border-right:1.5px solid var(--neutral-200);border-radius:7px 0 0 7px;font-size:0.8rem;font-weight:600;color:var(--text-secondary);">Rp</span>
                            <input type="number" name="jumlah_bayar"
                                   class="form-control @error('jumlah_bayar') is-invalid @enderror"
                                   style="padding-left:60px;"
                                   value="{{ old('jumlah_bayar', $pinjaman->angsuran_per_bulan) }}"
                                   min="1" placeholder="Jumlah bayar">
                        </div>
                        @error('jumlah_bayar')
                            <div style="font-size:0.78rem;color:var(--red-primary);margin-top:4px;">{{ $message }}</div>
                        @enderror
                        <div style="font-size:0.72rem;color:var(--text-muted);margin-top:4px;">
                            Sisa: <strong style="color:var(--red-primary);">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</strong>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label">Tanggal Bayar</label>
                        <input type="date" name="tanggal_bayar"
                               class="form-control @error('tanggal_bayar') is-invalid @enderror"
                               value="{{ old('tanggal_bayar', date('Y-m-d')) }}">
                        @error('tanggal_bayar')
                            <div style="font-size:0.78rem;color:var(--red-primary);margin-top:4px;">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-4 d-flex align-items-end">
                        <button type="submit" class="btn btn-primary w-100 d-flex align-items-center justify-content-center gap-2">
                            <i class="fas fa-save"></i> Simpan Angsuran
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    @endif

    {{-- ── Riwayat Angsuran ── --}}
    <div class="card" style="border-top:3px solid #27AE60;">
        <div class="card-header d-flex align-items-center gap-2">
            <div style="width:28px;height:28px;border-radius:6px;background:#E8F8ED;display:flex;align-items:center;justify-content:center;">
                <i class="fas fa-history" style="color:#27AE60;font-size:0.78rem;"></i>
            </div>
            Riwayat Pembayaran Angsuran
        </div>
        <div class="card-body p-0">
            @if($pinjaman->angsurans->isEmpty())
                <div class="text-center py-5">
                    <div style="width:52px;height:52px;border-radius:50%;background:var(--neutral-100);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="fas fa-money-bill-wave" style="font-size:1.2rem;color:var(--neutral-400);"></i>
                    </div>
                    <p style="color:var(--text-muted);font-size:0.85rem;margin:0;">Belum ada pembayaran angsuran.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead>
                            <tr>
                                <th class="px-4">No</th>
                                <th>Tanggal Bayar</th>
                                <th class="text-end">Jumlah Bayar</th>
                                <th class="text-end px-4">Sisa Pinjaman</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjaman->angsurans as $i => $angsuran)
                            <tr>
                                <td class="px-4" style="color:var(--text-muted);font-size:0.8rem;">{{ $i + 1 }}</td>
                                <td style="font-size:0.85rem;">{{ $angsuran->tanggal_bayar->format('d/m/Y') }}</td>
                                <td class="text-end" style="font-weight:700;color:#27AE60;">
                                    Rp {{ number_format($angsuran->jumlah_bayar, 0, ',', '.') }}
                                </td>
                                <td class="text-end px-4" style="font-weight:600;color:var(--red-primary);">
                                    Rp {{ number_format($angsuran->sisa_pinjaman, 0, ',', '.') }}
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot>
                            <tr style="background:var(--neutral-100);font-weight:700;">
                                <td colspan="2" class="text-end px-4" style="font-size:0.82rem;color:var(--text-secondary);">Total:</td>
                                <td class="text-end" style="color:#27AE60;">
                                    Rp {{ number_format($pinjaman->angsurans->sum('jumlah_bayar'), 0, ',', '.') }}
                                </td>
                                <td class="text-end px-4" style="color:var(--red-primary);">
                                    Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>

</div>
@endsection

@section('scripts')
<script>
    const JUMLAH    = {{ $pinjaman->jumlah }};
    const JENIS     = '{{ $pinjaman->jenis_pinjaman }}';
    const LAMA      = {{ $pinjaman->lama_angsuran ?? 1 }};

    function rp(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function hitungPreview() {
        const bunga = parseFloat(document.getElementById('bunga_persen')?.value) || 0;
        const box   = document.getElementById('previewBox');

        if (bunga <= 0) { box.style.display = 'none'; return; }

        box.style.display = 'block';

        const totalBunga = JENIS === 'harian'
            ? JUMLAH * (bunga / 100)
            : JUMLAH * (bunga / 100) * LAMA;

        const totalBayar  = JUMLAH + totalBunga;
        const angsuran    = LAMA > 0 ? totalBayar / LAMA : null;

        document.getElementById('prev_bunga').textContent = rp(totalBunga);
        document.getElementById('prev_total').textContent = rp(totalBayar);

        if (angsuran && JENIS === 'bulanan') {
            document.getElementById('prev_angsuran').textContent = rp(angsuran);
            document.getElementById('rowAngsuran').style.display = 'flex';
        } else {
            document.getElementById('rowAngsuran').style.display = 'none';
        }
    }
</script>
@endsection