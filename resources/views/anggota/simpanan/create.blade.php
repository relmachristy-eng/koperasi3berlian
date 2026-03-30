@extends('layouts.master')

@section('title', 'Ajukan Simpanan')

@section('styles')
<style>
    .card-header {
        background: linear-gradient(45deg, #667eea, #764ba2);
        color: white;
    }
    .preview-card {
        background-color: #f8f9fc;
        border-radius: 10px;
        padding: 20px;
        margin-top: 20px;
    }
    .preview-item {
        padding: 10px;
        border-bottom: 1px solid #e3e6f0;
    }
    .preview-item:last-child {
        border-bottom: none;
    }
    .preview-label {
        color: #6c757d;
        font-size: 0.9rem;
    }
    .preview-value {
        font-weight: bold;
        color: #4e73df;
        font-size: 1.1rem;
    }
</style>
@endsection

@section('content')
<div class="container-fluid">
    <!-- Header -->
    <div class="row mb-4">
        <div class="col-12">
            <h2 class="mb-3">
                <i class="fas fa-plus-circle me-2"></i>Ajukan Simpanan Baru
            </h2>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('anggota.dashboard') }}">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('anggota.simpanan.index') }}">Simpanan</a></li>
                    <li class="breadcrumb-item active">Ajukan Baru</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-md-8">
            <!-- Form Simpanan -->
            <div class="card shadow">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Form Pengajuan Simpanan</h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('anggota.simpanan.store') }}" id="formSimpanan">
                        @csrf

                        <div class="mb-4">
                            <label for="jenis_simpanan" class="form-label">
                                Jenis Simpanan <span class="text-danger">*</span>
                            </label>
                            <select name="jenis_simpanan" 
                                    id="jenis_simpanan" 
                                    class="form-select @error('jenis_simpanan') is-invalid @enderror" 
                                    required>
                                <option value="">-- Pilih Jenis Simpanan --</option>
                                <option value="pokok" {{ old('jenis_simpanan') == 'pokok' ? 'selected' : '' }}>
                                    Simpanan Pokok
                                </option>
                                <option value="wajib" {{ old('jenis_simpanan') == 'wajib' ? 'selected' : '' }}>
                                    Simpanan Wajib
                                </option>
                                <option value="sukarela" {{ old('jenis_simpanan') == 'sukarela' ? 'selected' : '' }}>
                                    Simpanan Sukarela
                                </option>
                            </select>
                            @error('jenis_simpanan')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Pilih jenis simpanan yang ingin Anda ajukan
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="jumlah" class="form-label">
                                Jumlah Simpanan (Rp) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text">Rp</span>
                                <input type="number" 
                                       name="jumlah" 
                                       id="jumlah" 
                                       class="form-control @error('jumlah') is-invalid @enderror" 
                                       value="{{ old('jumlah') }}" 
                                       min="10000" 
                                       step="5000"
                                       placeholder="Masukkan jumlah simpanan"
                                       required>
                            </div>
                            @error('jumlah')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Minimal Rp 10.000 (kelipatan Rp 5.000)
                            </small>
                        </div>

                        <div class="mb-4">
                            <label for="tanggal" class="form-label">
                                Tanggal Simpanan <span class="text-danger">*</span>
                            </label>
                            <input type="date" 
                                   name="tanggal" 
                                   id="tanggal" 
                                   class="form-control @error('tanggal') is-invalid @enderror" 
                                   value="{{ old('tanggal', date('Y-m-d')) }}" 
                                   required>
                            @error('tanggal')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Tanggal dilakukannya transaksi simpanan
                            </small>
                        </div>

                        <hr class="my-4">

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('anggota.simpanan.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Kembali
                            </a>
                            <button type="submit" class="btn btn-primary" id="btnSubmit">
                                <i class="fas fa-paper-plane me-2"></i>Ajukan Simpanan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <!-- Preview Card -->
            <div class="card shadow">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-eye me-2"></i>Preview Simpanan</h5>
                </div>
                <div class="card-body">
                    <div class="preview-card">
                        <div class="preview-item d-flex justify-content-between">
                            <span class="preview-label">Jenis Simpanan</span>
                            <span class="preview-value" id="previewJenis">-</span>
                        </div>
                        <div class="preview-item d-flex justify-content-between">
                            <span class="preview-label">Jumlah</span>
                            <span class="preview-value" id="previewJumlah">-</span>
                        </div>
                        <div class="preview-item d-flex justify-content-between">
                            <span class="preview-label">Tanggal</span>
                            <span class="preview-value" id="previewTanggal">-</span>
                        </div>
                    </div>

                    <!-- Informasi Tambahan -->
                    <div class="alert alert-info mt-3">
                        <h6 class="alert-heading"><i class="fas fa-lightbulb me-2"></i>Informasi:</h6>
                        <ul class="mb-0 small">
                            <li>Simpanan akan langsung tercatat setelah diajukan</li>
                            <li>Anda akan mendapatkan notifikasi transaksi</li>
                            <li>Simpanan dapat dilihat di riwayat simpanan</li>
                        </ul>
                    </div>

                    <!-- Jenis Simpanan Info -->
                    <div class="mt-3">
                        <div class="card bg-light">
                            <div class="card-body p-3">
                                <h6 class="mb-2"><i class="fas fa-question-circle me-2"></i>Jenis Simpanan:</h6>
                                <p class="mb-1 small"><strong>Pokok:</strong> Simpanan awal menjadi anggota</p>
                                <p class="mb-1 small"><strong>Wajib:</strong> Simpanan rutin setiap bulan</p>
                                <p class="mb-0 small"><strong>Sukarela:</strong> Simpanan tambahan kapan saja</p>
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
<script>
    // Update preview saat form diisi
    document.getElementById('jenis_simpanan').addEventListener('change', function() {
        var jenis = this.options[this.selectedIndex].text;
        document.getElementById('previewJenis').textContent = jenis || '-';
    });

    document.getElementById('jumlah').addEventListener('input', function() {
        var jumlah = this.value;
        if (jumlah) {
            document.getElementById('previewJumlah').textContent = 'Rp ' + new Intl.NumberFormat('id-ID').format(jumlah);
        } else {
            document.getElementById('previewJumlah').textContent = '-';
        }
    });

    document.getElementById('tanggal').addEventListener('change', function() {
        var tanggal = this.value;
        if (tanggal) {
            var tgl = new Date(tanggal);
            var options = { day: 'numeric', month: 'long', year: 'numeric' };
            document.getElementById('previewTanggal').textContent = tgl.toLocaleDateString('id-ID', options);
        } else {
            document.getElementById('previewTanggal').textContent = '-';
        }
    });

    // Validasi form sebelum submit
    document.getElementById('formSimpanan').addEventListener('submit', function(e) {
        var jumlah = document.getElementById('jumlah').value;
        if (jumlah < 10000) {
            e.preventDefault();
            alert('Jumlah simpanan minimal Rp 10.000');
        }
    });

    // Set preview awal jika ada old values
    window.onload = function() {
        if (document.getElementById('jenis_simpanan').value) {
            var event = new Event('change');
            document.getElementById('jenis_simpanan').dispatchEvent(event);
        }
        if (document.getElementById('jumlah').value) {
            var event = new Event('input');
            document.getElementById('jumlah').dispatchEvent(event);
        }
        if (document.getElementById('tanggal').value) {
            var event = new Event('change');
            document.getElementById('tanggal').dispatchEvent(event);
        }
    };
</script>
@endsection