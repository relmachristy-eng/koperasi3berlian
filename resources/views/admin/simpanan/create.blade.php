@extends('layouts.master')

@section('title', 'Tambah Simpanan Anggota')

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
    
    .panel-card {
        border-radius: 20px;
        border: 1px solid rgba(139, 92, 246, 0.15);
        box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
        overflow: hidden;
        background: white;
    }
    
    .panel-header {
        background: rgba(139, 92, 246, 0.04);
        border-bottom: 1px solid rgba(139, 92, 246, 0.1);
        padding: 1.25rem 1.5rem;
        font-weight: 700;
        color: var(--purple-deep);
    }

    .form-control, .form-select {
        border-radius: 12px;
        border: 1px solid rgba(139, 92, 246, 0.2);
        padding: 0.75rem 1rem;
        font-size: 0.95rem;
    }
    
    .form-control:focus, .form-select:focus {
        border-color: var(--violet-500);
        box-shadow: 0 0 0 0.25rem rgba(139, 92, 246, 0.25);
    }

    .input-group-text {
        background: rgba(139, 92, 246, 0.05);
        border: 1px solid rgba(139, 92, 246, 0.2);
        color: var(--violet-600);
        border-radius: 12px;
        font-weight: 600;
    }

    .info-box {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.05), rgba(52, 211, 153, 0.05));
        border: 1px solid rgba(16, 185, 129, 0.2);
        border-radius: 16px;
        padding: 1.5rem;
        transition: all 0.3s ease;
    }
    
    .summary-box {
        background: white;
        border: 1px solid rgba(139, 92, 246, 0.1);
        border-radius: 12px;
        padding: 1.25rem;
        text-align: center;
        box-shadow: 0 4px 15px rgba(0,0,0,0.02);
    }
    
    .select2-container .select2-selection--single {
        height: 45px !important;
        border-radius: 12px !important;
        border: 1px solid rgba(139, 92, 246, 0.2) !important;
        display: flex;
        align-items: center;
    }
    .select2-container--default .select2-selection--single .select2-selection__arrow {
        height: 43px !important;
    }
</style>
<!-- Select2 CSS for better dropdown -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')
<div class="container-fluid px-4 pt-3 pb-5">
    <!-- Header -->
    <div class="dashboard-header d-flex align-items-center justify-content-between flex-wrap gap-3">
        <div class="d-flex align-items-center gap-3">
            <div style="width: 55px; height: 55px; border-radius: 16px; background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-400)); color: white; display: flex; align-items: center; justify-content: center; font-size: 1.5rem; box-shadow: 0 8px 20px rgba(139, 92, 246, 0.4);">
                <i class="fas fa-plus-circle"></i>
            </div>
            <div>
                <h2 class="mb-0" style="font-family: 'Outfit', sans-serif; font-weight: 800; color: var(--purple-deep);">Rekam Transaksi Simpanan</h2>
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb mb-0 mt-1" style="font-size: 0.85rem;">
                        <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}" style="color: var(--violet-500); text-decoration: none;">Dashboard</a></li>
                        <li class="breadcrumb-item"><a href="{{ route('admin.simpanan.index') }}" style="color: var(--violet-500); text-decoration: none;">Simpanan</a></li>
                        <li class="breadcrumb-item active" style="color: var(--text-muted);">Setoran Baru</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>

    <div class="row g-4">
        <!-- Form Utama -->
        <div class="col-lg-8">
            <div class="card panel-card">
                <div class="card-header panel-header d-flex align-items-center gap-2">
                    <div style="width: 28px; height: 28px; border-radius: 8px; background: var(--violet-500); color: white; display: flex; align-items: center; justify-content: center; font-size: 0.8rem; box-shadow: 0 4px 10px rgba(139, 92, 246, 0.4);">
                        <i class="fas fa-money-bill-wave"></i>
                    </div>
                    Formulir Setoran Tunai
                </div>
                <div class="card-body p-4 p-md-5">
                    <form method="POST" action="{{ route('admin.simpanan.store') }}" id="formSimpanan">
                        @csrf

                        <div class="row g-4">
                            <div class="col-12 border-bottom pb-4">
                                <label for="anggota_id" class="form-label" style="font-weight: 600; color: var(--purple-deep);">
                                    Rekening Anggota (Koperasi) <span class="text-danger">*</span>
                                </label>
                                <select name="anggota_id" id="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                                    <option value="">-- Ketik Nama atau NIK Anggota --</option>
                                    @foreach($anggotas as $anggota)
                                        <option value="{{ $anggota->id }}" {{ (old('anggota_id') == $anggota->id || request('anggota_id') == $anggota->id) ? 'selected' : '' }}>
                                            {{ $anggota->user->name }} - {{ $anggota->nik }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('anggota_id') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 pt-2">
                                <label for="jenis_simpanan" class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                    Bentuk Simpanan <span class="text-danger">*</span>
                                </label>
                                <select name="jenis_simpanan" id="jenis_simpanan" class="form-select @error('jenis_simpanan') is-invalid @enderror" required>
                                    <option value="">-- Ketuk Memilih --</option>
                                    <option value="pokok" {{ old('jenis_simpanan') == 'pokok' ? 'selected' : '' }}>Simpanan Pokok (Awal Masuk)</option>
                                    <option value="wajib" {{ old('jenis_simpanan') == 'wajib' ? 'selected' : '' }}>Simpanan Wajib (Rutin Bulanan)</option>
                                    <option value="sukarela" {{ old('jenis_simpanan') == 'sukarela' ? 'selected' : '' }}>Simpanan Sukarela (Bebas)</option>
                                </select>
                                @error('jenis_simpanan') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-md-6 pt-2">
                                <label for="tanggal" class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                    Tanggal Transaksi <span class="text-danger">*</span>
                                </label>
                                <input type="date" name="tanggal" id="tanggal" class="form-control @error('tanggal') is-invalid @enderror" value="{{ old('tanggal', date('Y-m-d')) }}" required>
                                @error('tanggal') <span class="text-danger small mt-1 d-block">{{ $message }}</span> @enderror
                            </div>

                            <div class="col-12 mt-4">
                                <label for="jumlah" class="form-label" style="font-weight: 600; color: var(--text-primary);">
                                    Nominal Disetor (Rp) <span class="text-danger">*</span>
                                </label>
                                <div class="input-group input-group-lg">
                                    <span class="input-group-text border-end-0">Rp</span>
                                    <input type="number" name="jumlah" id="jumlah" class="form-control border-start-0 @error('jumlah') is-invalid @enderror" style="font-family: monospace; font-size: 1.2rem; font-weight: bold; color: var(--purple-deep);" value="{{ old('jumlah') }}" min="1000" step="500" placeholder="0" required>
                                </div>
                                <small class="text-muted d-block mt-2"><i class="fas fa-info-circle me-1"></i> Kebijakan batas minimal simpanan adalah Rp 1.000,- per transaksi.</small>
                                @error('jumlah') <span class="text-danger small">{{ $message }}</span> @enderror
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-5 pt-4" style="border-top: 1px dashed rgba(139, 92, 246, 0.2);">
                            <a href="{{ route('admin.simpanan.index') }}" class="btn" style="background: rgba(100, 116, 139, 0.1); color: var(--text-muted); padding: 0.7rem 1.5rem; border-radius: 12px; font-weight: 600;">
                                <i class="fas fa-arrow-left me-2"></i> Kembali
                            </a>
                            <button type="submit" class="btn" id="btnSubmit" style="background: linear-gradient(135deg, var(--violet-500), var(--fuchsia-500)); color: white; padding: 0.7rem 2.5rem; border-radius: 12px; font-weight: 600; box-shadow: 0 4px 15px rgba(139, 92, 246, 0.3);">
                                <i class="fas fa-save me-2"></i> Verifikasi & Simpan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Panel Kanan (Info & Ringkasan) -->
        <div class="col-lg-4">
            
            <!-- Informasi Anggota Detail (Ajax Load) -->
            <div id="infoAnggota" style="display: none;" class="mb-4">
                <div class="info-box">
                    <h6 style="color: #059669; font-weight: 700; margin-bottom: 1.2rem; border-bottom: 1px solid rgba(16, 185, 129, 0.2); padding-bottom: 0.8rem;">
                        <i class="fas fa-id-card-alt me-2"></i>Kredensial Penyetor Aktif
                    </h6>
                    <div id="detailAnggota">
                        <!-- Loaded via Ajax -->
                    </div>
                </div>
            </div>

            <!-- Ringkasan Cepat -->
            <div id="ringkasanSimpanan" style="display: none;">
                <div class="card panel-card" style="border-color: rgba(14, 165, 233, 0.2);">
                    <div class="card-header panel-header" style="background: rgba(14, 165, 233, 0.05); color: #0284C7;">
                        <i class="fas fa-calculator me-2"></i>Rangkuman Transaksi
                    </div>
                    <div class="card-body p-4">
                        <div class="d-flex flex-column gap-3">
                            <div class="summary-box">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Kategori Setoran</small>
                                <h5 id="ringkasanJenis" style="color: var(--text-primary); font-family: 'DM Sans', sans-serif; font-weight: 700; margin-top: 5px; margin-bottom: 0;">-</h5>
                            </div>
                            
                            <div class="summary-box" style="background: linear-gradient(135deg, rgba(139, 92, 246, 0.05), rgba(217, 70, 239, 0.05)); border: 1px solid rgba(139, 92, 246, 0.2);">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Nominal Uang</small>
                                <h4 id="ringkasanJumlah" style="color: var(--purple-deep); font-weight: 800; font-family: monospace; margin-top: 5px; margin-bottom: 0;">-</h4>
                            </div>

                            <div class="summary-box">
                                <small class="text-muted text-uppercase fw-bold" style="font-size: 0.7rem; letter-spacing: 1px;">Diterima Tanggal</small>
                                <h6 id="ringkasanTanggal" style="color: var(--text-primary); font-family: 'DM Sans', sans-serif; font-weight: 600; margin-top: 5px; margin-bottom: 0;">-</h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        // Initialize Select2 untuk pencarian anggota cerdas
        $('#anggota_id').select2({
            placeholder: '-- Ketik Nama atau NIK Anggota --',
            allowClear: true,
            width: '100%'
        });

        // Trigger on load jika anggota sudah ada (misalnya dari request param atau old)
        if($('#anggota_id').val() !== '') {
            $('#anggota_id').trigger('change');
        }

        // Load detail anggota saat dipilih
        $('#anggota_id').on('change', function() {
            var anggotaId = $(this).val();
            if (anggotaId) {
                $.ajax({
                    url: '/admin/anggota/' + anggotaId + '/detail',
                    type: 'GET',
                    success: function(response) {
                        $('#infoAnggota').fadeIn();
                        var html = `
                            <div class="d-flex align-items-center gap-3 mb-3 pb-3 border-bottom" style="border-color: rgba(16, 185, 129, 0.2) !important;">
                                <div style="width: 50px; height: 50px; border-radius: 50%; background: #059669; color: white; display: flex; align-items: center; justify-content: center; font-size: 1.2rem; font-weight: bold; flex-shrink: 0;">
                                    ${response.user.name.charAt(0)}
                                </div>
                                <div style="overflow: hidden;">
                                    <h6 style="color: #047857; font-weight: 700; margin-bottom: 2px; text-overflow: ellipsis; white-space: nowrap; overflow: hidden;">${response.user.name}</h6>
                                    <span style="font-size: 0.8rem; color: #10B981; font-family: monospace;">${response.nik}</span>
                                </div>
                            </div>
                            <div style="font-size: 0.85rem;" class="mb-2">
                                <span class="d-block text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Akses Telp/WA</span>
                                <span style="font-weight: 600; color: #065F46;">${response.no_hp}</span>
                            </div>
                            <div style="font-size: 0.85rem;" class="mb-3">
                                <span class="d-block text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Keaktifan Berjalan</span>
                                <span style="font-weight: 600; color: #065F46;">Sejak ${new Date(response.tanggal_daftar).toLocaleDateString('id-ID')}</span>
                            </div>
                            <div style="font-size: 0.85rem; background: rgba(52, 211, 153, 0.1); border-radius: 8px; padding: 10px;">
                                <span class="d-block text-muted" style="font-size: 0.75rem; text-transform: uppercase;">Portofolio Simpanan Current</span>
                                <span style="font-family: monospace; font-size: 1.1rem; font-weight: 700; color: #059669;">Rp ${new Intl.NumberFormat('id-ID').format(response.total_simpanan)}</span>
                            </div>
                        `;
                        $('#detailAnggota').html(html);
                    }
                });
            } else {
                $('#infoAnggota').fadeOut();
                $('#ringkasanSimpanan').fadeOut();
            }
        });

        // Update ringkasan real-time
        $('#jenis_simpanan, #jumlah, #tanggal').on('input change', function() {
            var jenis = $('#jenis_simpanan option:selected').text();
            var jumlah = $('#jumlah').val();
            var tanggal = $('#tanggal').val();

            if (jenis !== '-- Ketuk Memilih --' && jumlah && tanggal) {
                $('#ringkasanSimpanan').fadeIn();

                // Format jenis
                var jenisText = jenis || '-';
                $('#ringkasanJenis').text(jenisText.replace(/\([^)]+\)/g, '').trim());

                // Format jumlah
                if (jumlah) {
                    $('#ringkasanJumlah').text('Rp ' + new Intl.NumberFormat('id-ID').format(jumlah));
                } else {
                    $('#ringkasanJumlah').text('-');
                }

                // Format tanggal
                if (tanggal) {
                    var tgl = new Date(tanggal);
                    $('#ringkasanTanggal').text(tgl.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' }));
                } else {
                    $('#ringkasanTanggal').text('-');
                }
            } else {
                $('#ringkasanSimpanan').fadeOut();
            }
        });

        // Validasi form sebelum submit
        $('#formSimpanan').submit(function(e) {
            var jumlah = $('#jumlah').val();
            if (jumlah < 1000) {
                e.preventDefault();
                Swal.fire({
                    icon: 'warning',
                    title: 'Kesalahan Nominal',
                    text: 'Dana yang disetorkan di bawah standar kebijakan Rp 1.000.',
                    confirmButtonColor: '#8B5CF6'
                });
            }
        });
    });
</script>
@endsection