<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pinjamans', function (Blueprint $table) {
            $table->integer('gagal_bayar_count')->default(0)->after('sisa_pinjaman');
        });

        Schema::table('anggotas', function (Blueprint $table) {
            $table->enum('status_keuangan', ['baik', 'bermasalah'])->default('baik')->after('tanggal_daftar');
            $table->text('catatan_sistem')->nullable()->after('status_keuangan');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pinjamans', function (Blueprint $table) {
            $table->dropColumn('gagal_bayar_count');
        });

        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropColumn(['status_keuangan', 'catatan_sistem']);
        });
    }
};
