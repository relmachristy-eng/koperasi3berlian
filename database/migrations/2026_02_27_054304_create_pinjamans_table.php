<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pinjamans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('anggota_id')->constrained('anggotas')->onDelete('cascade');
            $table->decimal('jumlah', 15, 2);
            $table->decimal('bunga_persen', 8, 2)->nullable();
            $table->enum('jenis_pinjaman', ['harian', 'bulanan']);
            $table->integer('lama_angsuran')->nullable();
            $table->decimal('total_bayar', 15, 2)->nullable();
            $table->decimal('angsuran_per_bulan', 15, 2)->nullable();
            $table->decimal('sisa_pinjaman', 15, 2)->nullable();
            $table->decimal('total_terbayar', 15, 2)->default(0);
            $table->text('catatan_admin')->nullable();
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak', 'lunas'])->default('menunggu');
            $table->timestamp('tanggal_pengajuan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pinjamans');
    }
};