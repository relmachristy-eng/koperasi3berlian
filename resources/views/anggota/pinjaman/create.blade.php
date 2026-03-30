@extends('layouts.master')

@section('title', 'Ajukan Pinjaman Baru')

@section('content')
<style>
    :root {
        --primary: #c0392b;
        --primary-hover: #a93226;
        --primary-light: #fdf2f1;
        --border-color: #e2e8f0;
        --text-main: #1e293b;
        --text-muted: #64748b;
        --radius-md: 10px;
    }
    .create-wrap {
        max-width: 640px; margin: 0 auto;
        font-family: 'Inter', system-ui, -apple-system, sans-serif;
    }

    .form-wrapper {
        background: #fff;
        border: 1px solid var(--border-color);
        border-radius: 16px;
        padding: 32px;
        margin-bottom: 24px;
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.05), 0 2px 4px -2px rgba(0, 0, 0, 0.05);
    }
    .form-section-title {
        font-size: 1.1rem;
        font-weight: 700;
        color: var(--text-main);
        margin-bottom: 24px;
        padding-bottom: 12px;
        border-bottom: 1px solid var(--border-color);
        display: flex; align-items: center; gap: 10px;
    }
    .form-section-title i { color: var(--primary); font-size: 1.2rem; }

    .modern-label { font-weight: 600; font-size: 0.9rem; color: var(--text-main); margin-bottom: 8px; display: block; }
    .modern-input-group { position: relative; display: flex; align-items: center; }
    .modern-input, .modern-select {
        width: 100%; background: #fff; border: 1.5px solid var(--border-color);
        border-radius: var(--radius-md); padding: 12px 16px; font-size: 0.95rem;
        color: var(--text-main); transition: all 0.2s ease;
    }
    .modern-input:focus, .modern-select:focus {
        border-color: var(--primary); box-shadow: 0 0 0 4px rgba(192,57,43,0.1); outline: none;
    }
    .input-prefix, .input-suffix {
        position: absolute; top: 0; bottom: 0; display: flex; align-items: center; justify-content: center;
        font-weight: 600; color: var(--text-muted); background: #f8fafc;
        border: 1.5px solid var(--border-color); z-index: 10; pointer-events: none; transition: all 0.2s ease;
    }
    .modern-input:focus ~ .input-prefix, .modern-input:focus ~ .input-suffix { border-color: var(--primary); }
    .input-prefix { left: 0; width: 56px; border-right: none; border-radius: var(--radius-md) 0 0 var(--radius-md); }
    .input-suffix { right: 0; width: 68px; border-left: none; border-radius: 0 var(--radius-md) var(--radius-md) 0; }
    .has-prefix { padding-left: 70px !important; }
    .has-suffix { padding-right: 80px !important; }

    /* ── Radio List Options ── */
    .radio-list { display: flex; flex-direction: column; gap: 12px; }
    .radio-item {
        display: flex; align-items: flex-start; padding: 16px;
        border: 1.5px solid var(--border-color); border-radius: var(--radius-md);
        background: #fff; cursor: pointer; transition: all 0.2s ease;
    }
    .radio-item:hover { border-color: #cbd5e1; background: #f8fafc; }
    .radio-item.active { border-color: var(--primary); background: var(--primary-light); }
    .radio-circle {
        width: 20px; height: 20px; border-radius: 50%; border: 2px solid #cbd5e1;
        margin-right: 14px; margin-top: 2px; position: relative; display: flex; align-items: center; justify-content: center; flex-shrink: 0;
    }
    .radio-circle::after {
        content: ''; width: 10px; height: 10px; border-radius: 50%; background: var(--primary);
        transform: scale(0); transition: transform 0.2s;
    }
    .radio-item.active .radio-circle { border-color: var(--primary); }
    .radio-item.active .radio-circle::after { transform: scale(1); }
    .radio-content { flex: 1; display: flex; flex-direction: column; }
    .radio-title { font-weight: 600; color: var(--text-main); font-size: 0.95rem; display:flex; align-items: center; gap:8px;}
    .radio-desc { font-size: 0.82rem; color: var(--text-muted); margin-top: 4px; line-height: 1.4; }

    /* ── Summary & Infos ── */
    .modern-summary {
        background: #f8fafc; border: 1px dashed #cbd5e1;
        border-radius: var(--radius-md); padding: 20px 24px; margin-top: 8px;
    }
    .summary-title { font-size: 0.85rem; font-weight: 700; color: var(--text-main); margin-bottom: 16px; display: flex; align-items: center; gap: 8px; text-transform: uppercase; letter-spacing: 0.05em; }
    .summary-title i { color: var(--primary); }
    .summary-row { display: flex; justify-content: space-between; align-items: center; padding: 8px 0; font-size: 0.9rem; border-bottom: 1px solid #e2e8f0; }
    .summary-row:last-child { border-bottom: none; padding-bottom: 0; }
    .summary-row .s-label { color: var(--text-muted); font-weight: 500;}
    .summary-row .s-val { font-weight: 600; color: var(--text-main); text-align: right; }
    .summary-row.deduct .s-label { color: #e67e22; }
    .summary-row.deduct .s-val { color: #e67e22; }
    .summary-row.highlight { margin-top: 8px; padding-top: 16px; border-top: 2px solid #cbd5e1; border-bottom: none; }
    .summary-row.highlight .s-label { font-weight: 700; color: var(--text-main); font-size: 0.95rem; }
    .summary-row.highlight .s-val { color: var(--primary); font-size: 1.15rem; font-weight: 800; }

    .modern-alert {
        padding: 14px 18px; border-radius: var(--radius-md); font-size: 0.85rem;
        display: flex; gap: 12px; align-items: flex-start; margin-bottom: 16px; line-height: 1.5;
    }
    .modern-alert-info { background: #eff6ff; border: 1px solid #bfdbfe; color: #1e3a8a; }
    .modern-alert-info i { color: #3b82f6; margin-top: 2px; }
    .modern-alert-warn { background: #fefce8; border: 1px solid #fef08a; color: #854d0e; }
    .modern-alert-warn i { color: #eab308; margin-top: 2px; }

    .btn-modern {
        padding: 14px 24px; border-radius: var(--radius-md); font-weight: 600; font-size: 0.95rem;
        transition: all 0.2s; border: none; display: flex; align-items: center; justify-content: center; gap: 8px; text-decoration: none; cursor: pointer;
    }
    .btn-modern-primary { background: var(--primary); color: #fff; }
    .btn-modern-primary:hover { background: var(--primary-hover); color: #fff; transform: translateY(-1px); box-shadow: 0 4px 12px rgba(192,57,43,0.2); }
    .btn-modern-secondary { background: #f1f5f9; color: #475569; }
    .btn-modern-secondary:hover { background: #e2e8f0; color: #1e293b; }
    .action-grid { display: flex; gap: 12px; margin-top: 24px; }
    .action-grid .btn-modern-secondary { flex: 1; }
    .action-grid .btn-modern-primary { flex: 2; }
    @media (max-width: 576px) { .action-grid { flex-direction: column; } .form-wrapper { padding: 20px; } }
</style>

<div class="container-fluid px-2 px-md-4 py-4">
    <div class="create-wrap">

        <div class="mb-4">
            <h2 class="mb-1" style="font-weight: 700; font-size: 1.5rem; color: var(--text-main);">Ajukan Pinjaman Baru</h2>
            <p style="color: var(--text-muted); font-size: 0.9rem; margin-bottom: 0;">Lengkapi formulir di bawah ini dengan nominal dan jangka waktu yang diinginkan.</p>
        </div>

        @if($errors->any())
            <div class="modern-alert" style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B;">
                <i class="fas fa-exclamation-circle" style="color: #EF4444; margin-top:2px;"></i>
                <div>
                    @foreach($errors->all() as $error)
                        <div>{{ $error }}</div>
                    @endforeach
                </div>
            </div>
        @endif

        @if(session('success'))
            <div class="modern-alert" style="background: #F0FDF4; border: 1px solid #BBF7D0; color: #166534;">
                <i class="fas fa-check-circle" style="color: #22C55E; margin-top:2px;"></i>
                <div>{{ session('success') }}</div>
            </div>
        @endif

        @if(session('error'))
            <div class="modern-alert" style="background: #FEF2F2; border: 1px solid #FECACA; color: #991B1B;">
                <i class="fas fa-exclamation-circle" style="color: #EF4444; margin-top:2px;"></i>
                <div>{{ session('error') }}</div>
            </div>
        @endif

        <div class="form-wrapper">
            <form method="POST" action="{{ route('anggota.pinjaman.store') }}" id="formPinjaman">
                @csrf

                <div class="form-section-title">
                    <i class="fas fa-file-invoice-dollar"></i>
                    Informasi Peminjaman
                </div>

                <div class="mb-4">
                    <label class="modern-label">Jumlah Pinjaman</label>
                    <div class="modern-input-group">
                        <input
                            type="number"
                            name="jumlah"
                            id="jumlah"
                            class="modern-input has-prefix @error('jumlah') is-invalid @enderror"
                            value="{{ old('jumlah', '') }}"
                            min="100000"
                            step="50000"
                            placeholder="Contoh: 500000"
                            required
                            oninput="hitungSimulasi()">
                        <span class="input-prefix">Rp</span>
                    </div>
                    @error('jumlah')
                        <div style="font-size:0.8rem; color:var(--primary); margin-top:6px;">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:6px;">
                        Minimal Rp 100.000 &nbsp;·&nbsp; Kelipatan Rp 50.000
                    </div>
                </div>

                <div class="mb-4">
                    <label class="modern-label">Jenis Pinjaman</label>
                    <div class="radio-list">
                        <div class="radio-item {{ old('jenis_pinjaman') === 'harian' ? 'active' : '' }}" id="cardHarian" onclick="pilihJenis('harian')">
                            <div class="radio-circle"></div>
                            <div class="radio-content">
                                <div class="radio-title"><i class="fas fa-sun" style="color:#f59e0b;"></i> Pinjaman Harian</div>
                                <div class="radio-desc">Bunga <strong id="rateHarian">—</strong> / hari. Anda dapat menentukan durasi hari peminjaman sesuai kebutuhan.</div>
                            </div>
                        </div>
                        <div class="radio-item {{ old('jenis_pinjaman') === 'bulanan' ? 'active' : '' }}" id="cardBulanan" onclick="pilihJenis('bulanan')">
                            <div class="radio-circle"></div>
                            <div class="radio-content">
                                <div class="radio-title"><i class="fas fa-calendar-alt" style="color:#3b82f6;"></i> Pinjaman Bulanan</div>
                                <div class="radio-desc">Bunga <strong id="rateBulanan">—</strong> / bulan. Dicicil per bulan dengan angsuran bernilai tetap.</div>
                            </div>
                        </div>
                    </div>
                    <input type="hidden" name="jenis_pinjaman" id="jenis_pinjaman" value="{{ old('jenis_pinjaman', '') }}">
                    <input type="hidden" name="bunga_persen" id="bunga_persen" value="{{ old('bunga_persen', '') }}">
                    @error('jenis_pinjaman')
                        <div style="font-size:0.8rem; color:var(--primary); margin-top:6px;">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4" id="wrapHarian" style="display:none;">
                    <label class="modern-label">Durasi Pinjaman</label>
                    <div class="modern-input-group">
                        <input
                            type="number"
                            name="lama_hari"
                            id="lama_hari"
                            class="modern-input has-suffix @error('lama_hari') is-invalid @enderror"
                            value="{{ old('lama_hari', '') }}"
                            min="1"
                            max="30"
                            placeholder="Contoh: 7"
                            oninput="hitungSimulasi()">
                        <span class="input-suffix">Hari</span>
                    </div>
                    @error('lama_hari')
                        <div style="font-size:0.8rem; color:var(--primary); margin-top:6px;">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                    <div style="font-size:0.75rem; color:var(--text-muted); margin-top:6px;">
                        Maksimal 30 hari
                    </div>
                </div>

                <div class="mb-4" id="wrapAngsuran" style="display:none;">
                    <label class="modern-label">Lama Angsuran</label>
                    <select name="lama_angsuran" id="lama_angsuran" class="modern-select @error('lama_angsuran') is-invalid @enderror" onchange="hitungSimulasi()">
                        <option value="">— Pilih Durasi —</option>
                        @if(!empty($lama_angsuran_options))
                            @foreach($lama_angsuran_options as $bln)
                                <option value="{{ $bln }}" {{ old('lama_angsuran') == $bln ? 'selected' : '' }}>
                                    {{ $bln }} Bulan
                                </option>
                            @endforeach
                        @else
                            <option disabled>Belum ada pilihan — hubungi admin</option>
                        @endif
                    </select>
                    @error('lama_angsuran')
                        <div style="font-size:0.8rem; color:var(--primary); margin-top:6px;">
                            <i class="fas fa-exclamation-circle me-1"></i>{{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-4" id="wrapSummary" style="display:none;">
                    <label class="modern-label">Simulasi Pinjaman</label>
                    <div class="modern-summary">
                        <div class="summary-title">
                            <i class="fas fa-receipt"></i>
                            Rincian Estimasi
                        </div>
                        <div class="summary-row">
                            <span class="s-label">Jumlah Pinjaman</span>
                            <span class="s-val" id="s_jumlah">—</span>
                        </div>
                        <div class="summary-row deduct">
                            <span class="s-label">Biaya Admin (8%)</span>
                            <span class="s-val" id="s_admin">—</span>
                        </div>
                        <div class="summary-row" style="margin-bottom: 8px;">
                            <span class="s-label">Dana Diterima</span>
                            <span class="s-val" id="s_diterima" style="color:#059669;">—</span>
                        </div>
                        
                        <div class="summary-row">
                            <span class="s-label">Suku Bunga</span>
                            <span class="s-val" id="s_bunga">—</span>
                        </div>
                        <div class="summary-row">
                            <span class="s-label" id="s_label_durasi">Durasi</span>
                            <span class="s-val" id="s_durasi">—</span>
                        </div>
                        <div class="summary-row">
                            <span class="s-label">Total Bunga</span>
                            <span class="s-val" id="s_total_bunga">—</span>
                        </div>
                        <div class="summary-row highlight">
                            <span class="s-label">Total Pelunasan</span>
                            <span class="s-val" id="s_total_bayar">—</span>
                        </div>
                        <div class="summary-row" id="rowAngsuran" style="display:none; padding-top: 12px; border: none;">
                            <span class="s-label" style="font-weight: 600;">Angsuran per Bulan</span>
                            <span class="s-val" id="s_angsuran" style="color:var(--primary); font-weight:800; font-size:1.15rem;">—</span>
                        </div>
                    </div>
                </div>

                <div class="modern-alert modern-alert-info">
                    <i class="fas fa-shield-alt"></i>
                    <span>Pengajuan akan diverifikasi oleh sistem. <strong>Biaya administrasi 8%</strong> akan dipotong langsung dari jumlah pinjaman yang disetujui.</span>
                </div>

                <div class="modern-alert modern-alert-warn">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Bunga pinjaman ditetapkan berdasarkan kebijakan koperasi dan dapat berubah sewaktu-waktu.</span>
                </div>

                <div class="action-grid">
                    <a href="{{ route('anggota.pinjaman.index') }}" class="btn-modern btn-modern-secondary">
                        Batal
                    </a>
                    <button type="submit" class="btn-modern btn-modern-primary" id="btnSubmit">
                        <i class="fas fa-paper-plane"></i>
                        Ajukan Sekarang
                    </button>
                </div>
            </form>
        </div>

        <div style="text-align: center; color: var(--text-muted); font-size: 0.8rem; margin-top: 16px;">
            <i class="fas fa-lock me-1"></i> Transaksi Anda Dilindungi & Terenkripsi Enkripsi 256-bit
        </div>

    </div>
</div>
@endsection

@section('scripts')
<script>
    // ── Bunga dari server (diset admin) ──
    const BUNGA_HARIAN  = {{ $bunga_harian  ?? 0 }};
    const BUNGA_BULANAN = {{ $bunga_bulanan ?? 0 }};
    const ADMIN_FEE_PCT = 8;

    // ── Init tampil rate di kartu ──
    document.addEventListener('DOMContentLoaded', () => {
        document.getElementById('rateHarian').textContent  = BUNGA_HARIAN  ? BUNGA_HARIAN  + '%' : '—';
        document.getElementById('rateBulanan').textContent = BUNGA_BULANAN ? BUNGA_BULANAN + '%' : '—';

        // Restore jenis dari old() jika ada (misalnya validasi gagal)
        const oldJenis = '{{ old('jenis_pinjaman', '') }}';
        if (oldJenis === 'harian' || oldJenis === 'bulanan') {
            pilihJenis(oldJenis, true); // true = skip reset durasi field
        }
    });

    // ── Pilih Jenis ──
    function pilihJenis(jenis, isRestore = false) {
        document.getElementById('cardHarian').classList.remove('active');
        document.getElementById('cardBulanan').classList.remove('active');
        document.getElementById('jenis_pinjaman').value = jenis;

        const wrapHarian   = document.getElementById('wrapHarian');
        const wrapAngsuran = document.getElementById('wrapAngsuran');

        if (jenis === 'harian') {
            document.getElementById('cardHarian').classList.add('active');
            document.getElementById('bunga_persen').value = BUNGA_HARIAN || '';
            wrapHarian.style.display   = 'block';
            wrapAngsuran.style.display = 'none';
            // Kosongkan lama_angsuran agar tidak terkirim
            if (!isRestore) {
                document.getElementById('lama_hari').value     = '';
                document.getElementById('lama_angsuran').value = '';
            }
        } else {
            document.getElementById('cardBulanan').classList.add('active');
            document.getElementById('bunga_persen').value = BUNGA_BULANAN || '';
            wrapHarian.style.display   = 'none';
            wrapAngsuran.style.display = 'block';
            // Kosongkan lama_hari agar tidak terkirim
            if (!isRestore) {
                document.getElementById('lama_hari').value = '';
            }
        }
        hitungSimulasi();
    }

    // ── Format Rupiah ──
    function rp(n) {
        return 'Rp ' + Math.round(n).toLocaleString('id-ID');
    }

    // ── Hitung & Tampilkan Simulasi ──
    function hitungSimulasi() {
        const jumlah  = parseFloat(document.getElementById('jumlah').value) || 0;
        const jenis   = document.getElementById('jenis_pinjaman').value;
        const bunga   = parseFloat(document.getElementById('bunga_persen').value) || 0;
        const lamaBln = parseInt(document.getElementById('lama_angsuran')?.value) || 0;
        const lamaHari = parseInt(document.getElementById('lama_hari')?.value) || 0;

        const wrapSummary = document.getElementById('wrapSummary');
        const rowAngsuran = document.getElementById('rowAngsuran');

        // Sembunyikan simulasi jika belum lengkap
        const hariValid   = jenis === 'harian' && lamaHari > 0;
        const bulananValid = jenis === 'bulanan' && lamaBln > 0;

        if (jumlah < 100000 || bunga === 0 || !jenis || (!hariValid && !bulananValid)) {
            wrapSummary.style.display = 'none';
            return;
        }

        wrapSummary.style.display = 'block';

        const admin    = jumlah * (ADMIN_FEE_PCT / 100);
        const diterima = jumlah - admin;

        let totalBunga = 0;
        let keteranganBunga = bunga + '%';
        let keteranganDurasi = '';

        if (jenis === 'harian') {
            // Bunga harian: bunga per hari × jumlah hari
            totalBunga = jumlah * (bunga / 100) * lamaHari;
            keteranganBunga  = bunga + '% / hari × ' + lamaHari + ' hari';
            keteranganDurasi = lamaHari + ' Hari';
            document.getElementById('s_label_durasi').textContent = 'Durasi Pinjaman';
            rowAngsuran.style.display = 'none';
        } else {
            // Bunga bulanan: bunga per bulan × lama angsuran
            totalBunga = jumlah * (bunga / 100) * lamaBln;
            keteranganBunga  = bunga + '% / bulan × ' + lamaBln + ' bln';
            keteranganDurasi = lamaBln + ' Bulan';
            document.getElementById('s_label_durasi').textContent = 'Lama Angsuran';
        }

        const totalBayar = jumlah + totalBunga;
        const angsuran   = (jenis === 'bulanan' && lamaBln > 0) ? totalBayar / lamaBln : 0;

        document.getElementById('s_jumlah').textContent      = rp(jumlah);
        document.getElementById('s_admin').textContent       = '- ' + rp(admin);
        document.getElementById('s_diterima').textContent    = rp(diterima);
        document.getElementById('s_bunga').textContent       = keteranganBunga;
        document.getElementById('s_durasi').textContent      = keteranganDurasi;
        document.getElementById('s_total_bunga').textContent = rp(totalBunga);
        document.getElementById('s_total_bayar').textContent = rp(totalBayar);

        if (angsuran > 0) {
            document.getElementById('s_angsuran').textContent = rp(angsuran);
            rowAngsuran.style.display = 'flex';
        } else {
            rowAngsuran.style.display = 'none';
        }
    }

    // ── Validasi Submit ──
    document.getElementById('formPinjaman').addEventListener('submit', function(e) {
        const jumlah = parseFloat(document.getElementById('jumlah').value);
        const jenis  = document.getElementById('jenis_pinjaman').value;
        const lama   = document.getElementById('lama_angsuran')?.value;
        const hari   = document.getElementById('lama_hari')?.value;

        if (!jumlah || jumlah < 100000) {
            e.preventDefault();
            alert('Jumlah pinjaman minimal Rp 100.000');
            return;
        }

        if (!jenis) {
            e.preventDefault();
            alert('Silakan pilih jenis pinjaman terlebih dahulu.');
            return;
        }

        if (jenis === 'bulanan' && !lama) {
            e.preventDefault();
            alert('Silakan pilih lama angsuran untuk pinjaman bulanan.');
            return;
        }

        if (jenis === 'harian' && (!hari || parseInt(hari) < 1)) {
            e.preventDefault();
            alert('Silakan masukkan durasi pinjaman harian (minimal 1 hari).');
            return;
        }
    });
</script>
@endsection