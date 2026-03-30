@extends('layouts.master')

@section('title', 'Tambah Simpanan')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <h2 class="mb-4">
                <i class="fas fa-plus-circle me-2"></i>Tambah Simpanan
            </h2>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-piggy-bank me-2"></i>Form Tambah Simpanan</h5>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('admin.simpanan.store') }}" id="formSimpanan">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label for="anggota_id" class="form-label">
                            Pilih Anggota <span class="text-danger">*</span>
                        </label>
                        <select name="anggota_id" id="anggota_id" class="form-select @error('anggota_id') is-invalid @enderror" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($anggotas as $anggota)
                                <option value="{{ $anggota->id }}" {{ old('anggota_id') == $anggota->id ? 'selected' : '' }}>
                                    {{ $anggota->user->name }} - {{ $anggota->nik }}
                                </option>
                            @endforeach
                        </select>
                        @error('anggota_id')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
                        <label for="jenis_simpanan" class="form-label">
                            Jenis Simpanan <span class="text-danger">*</span>
                        </label>
                        <select name="jenis_simpanan" id="jenis_simpanan" class="form-select @error('jenis_simpanan') is-invalid @enderror" required>
                            <option value="">-- Pilih Jenis --</option>
                            <option value="pokok" {{ old('jenis_simpanan') == 'pokok' ? 'selected' : '' }}>Simpanan Pokok</option>
                            <option value="wajib" {{ old('jenis_simpanan') == 'wajib' ? 'selected' : '' }}>Simpanan Wajib</option>
                            <option value="sukarela" {{ old('jenis_simpanan') == 'sukarela' ? 'selected' : '' }}>Simpanan Sukarela</option>
                        </select>
                        @error('jenis_simpanan')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="col-md-6 mb-3">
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
                                   min="1000" 
                                   step="500"
                                   required>
                        </div>
                        @error('jumlah')
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                        <small class="text-muted">Minimal Rp 1.000</small>
                    </div>

                    <div class="col-md-6 mb-3">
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
                            <span class="text-danger small">{{ $message }}</span>
                        @enderror
                    </div>
                </div>

                <hr class="my-4">

                <!-- Informasi Anggota (akan tampil setelah pilih anggota) -->
                <div id="infoAnggota" style="display: none;" class="mb-4">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            <h6 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Anggota</h6>
                        </div>
                        <div class="card-body">
                            <div class="row" id="detailAnggota"></div>
                        </div>
                    </div>
                </div>

                <!-- Ringkasan Simpanan -->
                <div id="ringkasanSimpanan" style="display: none;" class="mb-4">
                    <div class="card border-success">
                        <div class="card-header bg-success text-white">
                            <h6 class="mb-0"><i class="fas fa-calculator me-2"></i>Ringkasan Simpanan</h6>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-4">
                                    <div class="bg-light p-3 rounded text-center">
                                        <label class="text-muted">Jenis Simpanan</label>
                                        <h5 id="ringkasanJenis">-</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-light p-3 rounded text-center">
                                        <label class="text-muted">Jumlah</label>
                                        <h5 id="ringkasanJumlah" class="text-primary">-</h5>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="bg-light p-3 rounded text-center">
                                        <label class="text-muted">Tanggal</label>
                                        <h5 id="ringkasanTanggal">-</h5>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-between">
                    <a href="{{ route('admin.simpanan.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left me-2"></i>Kembali
                    </a>
                    <button type="submit" class="btn btn-primary" id="btnSubmit">
                        <i class="fas fa-save me-2"></i>Simpan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    $(document).ready(function() {
        // Load detail anggota saat dipilih
        $('#anggota_id').change(function() {
            var anggotaId = $(this).val();
            if (anggotaId) {
                $.ajax({
                    url: '/admin/anggota/' + anggotaId + '/detail',
                    type: 'GET',
                    success: function(response) {
                        $('#infoAnggota').show();
                        var html = `
                            <div class="col-md-4 mb-2">
                                <label class="text-muted">Nama</label>
                                <p class="fw-bold">${response.user.name}</p>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="text-muted">NIK</label>
                                <p class="fw-bold">${response.nik}</p>
                            </div>
                            <div class="col-md-4 mb-2">
                                <label class="text-muted">No. HP</label>
                                <p class="fw-bold">${response.no_hp}</p>
                            </div>
                            <div class="col-md-6 mb-2">
                                <label class="text-muted">Alamat</label>
                                <p class="fw-bold">${response.alamat}</p>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="text-muted">Tanggal Daftar</label>
                                <p class="fw-bold">${new Date(response.tanggal_daftar).toLocaleDateString('id-ID')}</p>
                            </div>
                            <div class="col-md-3 mb-2">
                                <label class="text-muted">Total Simpanan</label>
                                <p class="fw-bold text-success">Rp ${new Intl.NumberFormat('id-ID').format(response.total_simpanan)}</p>
                            </div>
                        `;
                        $('#detailAnggota').html(html);
                    }
                });
            } else {
                $('#infoAnggota').hide();
                $('#ringkasanSimpanan').hide();
            }
        });

        // Update ringkasan
        $('#jenis_simpanan, #jumlah, #tanggal').on('input change', function() {
            var jenis = $('#jenis_simpanan option:selected').text();
            var jumlah = $('#jumlah').val();
            var tanggal = $('#tanggal').val();

            if (jenis && jumlah && tanggal) {
                $('#ringkasanSimpanan').show();

                // Format jenis
                var jenisText = jenis || '-';
                $('#ringkasanJenis').text(jenisText);

                // Format jumlah
                if (jumlah) {
                    $('#ringkasanJumlah').text('Rp ' + new Intl.NumberFormat('id-ID').format(jumlah));
                } else {
                    $('#ringkasanJumlah').text('-');
                }

                // Format tanggal
                if (tanggal) {
                    var tgl = new Date(tanggal);
                    $('#ringkasanTanggal').text(tgl.toLocaleDateString('id-ID'));
                } else {
                    $('#ringkasanTanggal').text('-');
                }
            } else {
                $('#ringkasanSimpanan').hide();
            }
        });

        // Validasi form sebelum submit
        $('#formSimpanan').submit(function(e) {
            var jumlah = $('#jumlah').val();
            if (jumlah < 1000) {
                e.preventDefault();
                alert('Jumlah simpanan minimal Rp 1.000');
            }
        });
    });
</script>
@endsection