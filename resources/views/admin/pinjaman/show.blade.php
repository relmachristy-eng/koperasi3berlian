@extends('layouts.master')

@section('title', 'Detail Pinjaman - Admin')

@section('styles')
<style>
    /* Premium aesthetics */
    .glass-card {
        background: rgba(255, 255, 255, 0.95);
        border: 1px solid rgba(0, 0, 0, 0.05);
        border-radius: 16px;
        box-shadow: 0 10px 30px rgba(0,0,0,0.03);
        backdrop-filter: blur(10px);
        overflow: hidden;
    }
    .modern-header {
        background: linear-gradient(135deg, #f8fafc 0%, #ffffff 100%);
        border-bottom: 1px solid rgba(0,0,0,0.04);
    }
    .icon-box {
        width: 36px; height: 36px;
        border-radius: 10px;
        display: flex; align-items: center; justify-content: center;
        font-size: 0.9rem;
    }
    .icon-box.primary { background: var(--purple-pale); color: var(--purple-primary); }
    .icon-box.success { background: #E8F8ED; color: #27AE60; }
    .icon-box.warning { background: #FEF5E7; color: #E67E22; }
    .icon-box.danger  { background: var(--red-pale); color: var(--red-primary); }
    
    .badge-modern {
        padding: 5px 10px;
        border-radius: 8px;
        font-weight: 600;
        letter-spacing: 0.02em;
        font-size: 0.75rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid px-4 py-4">

    {{-- ── Page Header ── --}}
    <div class="d-flex align-items-center justify-content-between mb-4">
        <div class="d-flex align-items-center gap-3">
            <div class="icon-box primary" style="width:45px;height:45px;font-size:1.2rem;">
                <i class="fas fa-file-invoice-dollar"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight:700;">Detail Pinjaman</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0" style="font-size:0.8rem; font-weight:500;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color:var(--purple-primary); text-decoration:none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.pinjaman.index') }}" style="color:var(--purple-primary); text-decoration:none;">Pinjaman</a></li>
                        <li class="breadcrumb-item active text-muted">Detail PNJ-{{ str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT) }}</li>
                    </ol>
                </nav>
            </div>
        </div>
        <a href="{{ route('admin.pinjaman.index') }}" class="btn btn-light shadow-sm" style="border-radius:10px; font-weight:600;">
            <i class="fas fa-arrow-left me-2"></i> Kembali
        </a>
    </div>

    {{-- Flash messages & Status --}}
    @if(session('success'))
        <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3" style="background:#EEF9F2; color:#1E7C3A;">
            <i class="fas fa-check-circle" style="font-size:1.2rem;"></i>
            <div style="font-weight:500;">{{ session('success') }}</div>
        </div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 d-flex align-items-center gap-3" style="background:var(--red-pale); color:var(--red-primary);">
            <i class="fas fa-exclamation-triangle" style="font-size:1.2rem;"></i>
            <div style="font-weight:500;">{{ session('error') }}</div>
        </div>
    @endif

    {{-- ── Status Banner ── --}}
    @if($pinjaman->status == 'menunggu')
        <div class="glass-card mb-4 p-3 d-flex align-items-center gap-3" style="border-left:5px solid #E67E22; background: linear-gradient(90deg, #FFF8E6, #ffffff);">
            <div class="icon-box warning shadow-sm"><i class="fas fa-clock"></i></div>
            <div>
                <div style="font-weight:700; color:#7A5500;">Menunggu Verifikasi Admin</div>
                <div style="font-size:0.8rem; color:#A07100;">Silakan periksa dan tentukan bunga pinjaman untuk menyetujui.</div>
            </div>
        </div>
    @elseif($pinjaman->status == 'disetujui')
        <div class="glass-card mb-4 p-3 d-flex flex-wrap align-items-center justify-content-between gap-3" style="border-left:5px solid #27AE60; background: linear-gradient(90deg, #EEF9F2, #ffffff);">
            <div class="d-flex align-items-center gap-3">
                <div class="icon-box success shadow-sm"><i class="fas fa-check-circle"></i></div>
                <div>
                    <div style="font-weight:700; color:#1E7C3A;">Pinjaman Aktif (Disetujui)</div>
                    <div style="font-size:0.8rem; color:#27AE60;">Bunga dikunci pada {{ $pinjaman->bunga_persen }}%</div>
                </div>
            </div>
            
            @if($pinjaman->gagal_bayar_count > 0)
            <div class="bg-white px-3 py-1 rounded-3 shadow-sm border border-danger d-flex align-items-center gap-2">
                <i class="fas fa-exclamation-circle text-danger"></i>
                <div style="font-size:0.8rem; font-weight:600; color:var(--text-muted);">
                    Pelanggaran Gagal Bayar: <span class="text-danger fs-6">{{ $pinjaman->gagal_bayar_count }} Kali</span>
                </div>
            </div>
            @endif
        </div>
    @elseif($pinjaman->status == 'ditolak')
        <div class="glass-card mb-4 p-3 d-flex align-items-start gap-3" style="border-left:5px solid var(--red-primary); background: linear-gradient(90deg, var(--red-pale), #ffffff);">
            <div class="icon-box danger shadow-sm"><i class="fas fa-times"></i></div>
            <div>
                <div style="font-weight:700; color:var(--red-deep);">Pinjaman Ditolak</div>
                @if($pinjaman->catatan_admin)
                    <div style="font-size:0.85rem; color:var(--text-muted); margin-top:4px;"><strong>Catatan:</strong> {{ $pinjaman->catatan_admin }}</div>
                @endif
            </div>
        </div>
    @else
        <div class="glass-card mb-4 p-3 d-flex align-items-center gap-3" style="border-left:5px solid #2E86C1; background: linear-gradient(90deg, #EBF5FB, #ffffff);">
            <div class="icon-box shadow-sm" style="background:#D6EAF8; color:#2E86C1;"><i class="fas fa-check-double"></i></div>
            <div>
                <div style="font-weight:700; color:#1A5276;">Pinjaman Lunas</div>
                <div style="font-size:0.8rem; color:#2E86C1;">Seluruh kewajiban angsuran telah dibayarkan penuh.</div>
            </div>
        </div>
    @endif

    <div class="row g-4 mb-4">
        {{-- ── Info Pinjaman ── --}}
        <div class="col-lg-6">
            <div class="glass-card h-100">
                <div class="modern-header p-3 d-flex align-items-center gap-2">
                    <div class="icon-box primary"><i class="fas fa-user-circle"></i></div>
                    <span style="font-weight:700; font-family:'Outfit', sans-serif;">Informasi Pemohon</span>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Nasabah</span>
                        <span style="font-weight:700; color:var(--text);">{{ $pinjaman->anggota->user->name ?? '-' }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Tanggal Pengajuan</span>
                        <span style="font-weight:600;">{{ $pinjaman->tanggal_pengajuan->format('d F Y') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Jumlah Pengajuan</span>
                        <span style="font-weight:800; color:var(--purple-primary); font-size:1.1rem;">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Model Pinjaman</span>
                        <span class="badge-modern text-white" style="background:var(--purple-deep);">{{ ucfirst($pinjaman->jenis_pinjaman) }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Durasi</span>
                        <span style="font-weight:600;">{{ $pinjaman->lama_angsuran ? $pinjaman->lama_angsuran . ' Bln' : '—' }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- ── Perhitungan / Form Verifikasi ── --}}
        <div class="col-lg-6">
            @if($pinjaman->status == 'menunggu')
            <div class="glass-card h-100">
                <div class="modern-header p-3 d-flex align-items-center gap-2">
                    <div class="icon-box warning"><i class="fas fa-gavel"></i></div>
                    <span style="font-weight:700; font-family:'Outfit', sans-serif;">Verifikasi Sistem</span>
                </div>
                <div class="p-4">
                    <form method="POST" action="{{ route('admin.pinjaman.verifikasi', $pinjaman->id) }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label" style="font-size:0.85rem; font-weight:600;">Tetapkan Bunga (%) <span class="text-danger">*</span></label>
                            <div class="input-group input-group-lg shadow-sm">
                                <input type="number" name="bunga_persen" id="bunga_persen"
                                       class="form-control" style="font-weight:600;"
                                       value="{{ old('bunga_persen', 3) }}" min="0" step="0.01" oninput="hitungPreview()">
                                <span class="input-group-text bg-white border-start-0 text-muted">%</span>
                            </div>
                        </div>

                        {{-- Preview Kalkulasi --}}
                        <div id="previewBox" class="p-3 bg-light rounded-3 mb-4 border shadow-sm">
                            <div class="d-flex justify-content-between mb-2 pb-1 border-bottom">
                                <span class="text-muted" style="font-size:0.8rem;">Pokok Pinjaman</span>
                                <span style="font-weight:700;">Rp {{ number_format($pinjaman->jumlah, 0, ',', '.') }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 pb-1 border-bottom">
                                <span class="text-muted" style="font-size:0.8rem;">Estimasi Bunga</span>
                                <span style="font-weight:700; color:#E67E22;" id="prev_bunga">—</span>
                            </div>
                            <div class="d-flex justify-content-between mb-2 pb-1 border-bottom">
                                <span class="text-muted" style="font-size:0.8rem;">Total Kewajiban</span>
                                <span style="font-weight:800; color:var(--purple-primary);" id="prev_total">—</span>
                            </div>
                            <div class="d-flex justify-content-between" id="rowAngsuran">
                                <span class="text-muted" style="font-size:0.8rem;">Angsuran/Bulan</span>
                                <span style="font-weight:800; color:var(--purple-deep);" id="prev_angsuran">—</span>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" name="status" value="disetujui" class="btn btn-success flex-fill shadow-sm" style="border-radius:10px; font-weight:600;">
                                <i class="fas fa-check-circle me-1"></i> Setujui
                            </button>
                            <button type="button" class="btn btn-danger flex-fill shadow-sm" style="border-radius:10px; font-weight:600;" 
                                    data-bs-toggle="collapse" data-bs-target="#tolakSection">
                                <i class="fas fa-times-circle me-1"></i> Tolak
                            </button>
                        </div>
                        
                        <div class="collapse mt-3" id="tolakSection">
                            <div class="form-group mb-2">
                                <textarea name="catatan_admin" class="form-control" rows="2" placeholder="Alasan penolakan..."></textarea>
                            </div>
                            <button type="submit" name="status" value="ditolak" class="btn btn-outline-danger w-100" style="border-radius:10px;"
                                    onclick="document.getElementById('bunga_persen').removeAttribute('required')">
                                Konfirmasi Penolakan
                            </button>
                        </div>
                    </form>
                </div>
            </div>

            @elseif($pinjaman->status == 'disetujui' || $pinjaman->status == 'lunas')
            <div class="glass-card h-100">
                <div class="modern-header p-3 d-flex align-items-center gap-2">
                    <div class="icon-box success"><i class="fas fa-wallet"></i></div>
                    <span style="font-weight:700; font-family:'Outfit', sans-serif;">Rincian Kalkulasi Tetap</span>
                </div>
                <div class="p-4">
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Pencairan Diterima (Potong 8%)</span>
                        <span style="font-weight:700; color:#27AE60;">Rp {{ number_format($pinjaman->jumlah * 0.92, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Total Mutlak Pinjaman (Pokok + Bunga)</span>
                        <span style="font-weight:800; color:var(--purple-primary); font-size:1.1rem;">Rp {{ number_format($pinjaman->total_bayar, 0, ',', '.') }}</span>
                    </div>
                    @if($pinjaman->jenis_pinjaman == 'bulanan')
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Tagihan per Bulan</span>
                        <span style="font-weight:700;">Rp {{ number_format($pinjaman->angsuran_per_bulan, 0, ',', '.') }}</span>
                    </div>
                    @endif
                    <div class="d-flex justify-content-between mb-3 border-bottom pb-2">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Sudah Dibayar</span>
                        <span style="font-weight:700; color:#27AE60;">Rp {{ number_format($pinjaman->total_terbayar, 0, ',', '.') }}</span>
                    </div>
                    <div class="d-flex justify-content-between">
                        <span class="text-muted" style="font-weight:500; font-size:0.85rem;">Tunggakan Sisa Pinjaman</span>
                        <span style="font-weight:800; color:var(--red-primary); font-size:1.05rem;">Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>

    @if($pinjaman->status == 'disetujui')
    <div class="row g-4 mb-4">
        {{-- Progress Pembayaran --}}
        <div class="col-lg-6">
            <div class="glass-card shadow-sm">
                <div class="p-4 text-center">
                    @php $pct = $pinjaman->total_bayar > 0 ? ($pinjaman->total_terbayar / $pinjaman->total_bayar) * 100 : 0; @endphp
                    <div style="font-family:'Outfit', sans-serif; font-size:2rem; font-weight:800; color:var(--purple-primary); line-height:1;">
                        {{ number_format($pct, 1) }}%
                    </div>
                    <div class="text-muted mb-3" style="font-size:0.8rem; font-weight:600; text-transform:uppercase; letter-spacing:1px;">Progress Pelunasan</div>
                    <div class="progress" style="height:12px; border-radius:10px; background:var(--neutral-200);">
                        <div class="progress-bar progress-bar-striped progress-bar-animated" style="width: {{ $pct }}%; background: linear-gradient(90deg, var(--purple-deep), var(--purple-primary));"></div>
                    </div>
                    <div class="d-flex justify-content-between mt-2" style="font-size:0.8rem; font-weight:600;">
                        <span class="text-success"><i class="fas fa-check"></i> Rp {{ number_format($pinjaman->total_terbayar, 0, ',', '.') }}</span>
                        <span class="text-danger"><i class="fas fa-hourglass-half"></i> Rp {{ number_format($pinjaman->sisa_pinjaman, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Panel Aksi Angsuran dan Gagal Bayar --}}
        <div class="col-lg-6">
            <div class="glass-card h-100">
                <div class="modern-header p-3 d-flex align-items-center gap-2">
                    <div class="icon-box primary"><i class="fas fa-cash-register"></i></div>
                    <span style="font-weight:700; font-family:'Outfit', sans-serif;">Pencatatan Keuangan</span>
                </div>
                <div class="p-4">
                    {{-- Form Setor Uang --}}
                    <form method="POST" action="{{ route('admin.pinjaman.angsuran', $pinjaman->id) }}" class="mb-4">
                        @csrf
                        <div class="row g-2">
                            <div class="col-md-5">
                                <input type="number" name="jumlah_bayar" class="form-control form-control-sm" style="font-weight:600;" placeholder="Setoran (Rp)" value="{{ $pinjaman->angsuran_per_bulan ?? '' }}" step="any" required>
                            </div>
                            <div class="col-md-4">
                                <input type="date" name="tanggal_bayar" class="form-control form-control-sm" value="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-primary btn-sm w-100" style="font-weight:600;">Setor <i class="fas fa-paper-plane"></i></button>
                            </div>
                        </div>
                    </form>

                    {{-- Fitur Catat Gagal Bayar --}}
                    <div style="border-top:1px dashed var(--neutral-300);" class="pt-3">
                        <div class="d-flex align-items-center justify-content-between">
                            <div>
                                <span style="font-size:0.8rem; font-weight:600; color:var(--text-muted); display:block;">Nasabah menunggak jadwal / tidak stor kewajiban?</span>
                                <small class="text-danger" style="font-size:0.7rem; font-weight:500;">
                                    Max 2 pelanggaran sebelum status anggota diblacklist. (Saat ini: {{ $pinjaman->gagal_bayar_count }})
                                </small>
                            </div>
                            <form action="{{ route('admin.pinjaman.gagal-bayar', $pinjaman->id) }}" method="POST" onsubmit="return confirm('Yakinkan bahwa nasabah melanggar janji bayar? Tindakan ini akan tercatat oleh sistem.')">
                                @csrf
                                <button type="submit" class="btn btn-outline-danger btn-sm" style="border-radius:8px; font-weight:600; font-size:0.75rem;">
                                    <i class="fas fa-exclamation-triangle"></i> Catat Mangkir
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif

    {{-- ── Riwayat Pembayaran ── --}}
    @if($pinjaman->status == 'disetujui' || $pinjaman->status == 'lunas')
    <div class="glass-card shadow-sm mb-5">
        <div class="modern-header p-3 d-flex align-items-center gap-2">
            <div class="icon-box success"><i class="fas fa-history"></i></div>
            <span style="font-weight:700; font-family:'Outfit', sans-serif;">Riwayat Laporan Keuangan Angsuran</span>
        </div>
        <div class="p-0">
            @if($pinjaman->angsurans->isEmpty())
                <div class="text-center py-5">
                    <div style="width:60px;height:60px;border-radius:16px;background:var(--neutral-100);display:flex;align-items:center;justify-content:center;margin:0 auto 1rem;">
                        <i class="fas fa-folder-open text-muted" style="font-size:1.5rem;"></i>
                    </div>
                    <p class="text-muted fw-bold mb-0">Belum ada riwayat pembayaran yang masuk.</p>
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0" style="font-size:0.85rem;">
                        <thead style="background:var(--bg-2);">
                            <tr>
                                <th class="ps-4">No. Resi</th>
                                <th>Rekam Tanggal</th>
                                <th class="text-end">Tunai Disetor</th>
                                <th class="text-end pe-4">Sisa Hutang</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($pinjaman->angsurans as $i => $angsuran)
                            <tr>
                                <td class="ps-4 fw-bold text-muted">#RES-{{ str_pad($angsuran->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $angsuran->tanggal_bayar->format('d M Y') }}</td>
                                <td class="text-end fw-bold text-success">Rp {{ number_format($angsuran->jumlah_bayar, 0, ',', '.') }}</td>
                                <td class="text-end pe-4 fw-bold" style="color:var(--red-primary);">Rp {{ number_format($angsuran->sisa_pinjaman, 0, ',', '.') }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                        <tfoot style="background:#f8fafc;">
                            <tr>
                                <td colspan="2" class="text-end fw-bold text-muted">Akumulasi Total:</td>
                                <td class="text-end fw-bold text-success fs-6">Rp {{ number_format($pinjaman->total_terbayar, 0, ',', '.') }}</td>
                                <td></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>
    </div>
    @endif

</div>
@endsection

@section('scripts')
<script>
    const JUMLAH = {{ $pinjaman->jumlah ?? 0 }};
    const JENIS = '{{ $pinjaman->jenis_pinjaman ?? "bulanan" }}';
    const LAMA = {{ $pinjaman->lama_angsuran ?? 1 }};

    function rp(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    function hitungPreview() {
        if(typeof JUMLAH === 'undefined') return;
        const input = document.getElementById('bunga_persen');
        if(!input) return;
        
        const bunga = parseFloat(input.value) || 0;
        const totalBunga = JENIS === 'harian' ? JUMLAH * (bunga / 100) : JUMLAH * (bunga / 100) * LAMA;
        const totalBayar = JUMLAH + totalBunga;
        const angsuran = LAMA > 0 ? totalBayar / LAMA : null;

        document.getElementById('prev_bunga').textContent = rp(totalBunga);
        document.getElementById('prev_total').textContent = rp(totalBayar);
        
        if (JENIS === 'bulanan') {
            document.getElementById('prev_angsuran').textContent = rp(angsuran);
            document.getElementById('rowAngsuran').style.display = 'flex';
        } else {
            document.getElementById('rowAngsuran').style.display = 'none';
        }
    }
    document.addEventListener('DOMContentLoaded', hitungPreview);
</script>
@endsection
