<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        // Buat tabel resorts
        Schema::create('resorts', function (Blueprint $table) {
            $table->id();
            $table->string('nama_resort');
            $table->string('kode_resort')->unique();
            $table->string('wilayah')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // Tambah kolom resort_id ke tabel anggotas
        Schema::table('anggotas', function (Blueprint $table) {
            $table->foreignId('resort_id')->nullable()->constrained('resorts')->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('anggotas', function (Blueprint $table) {
            $table->dropForeign(['resort_id']);
            $table->dropColumn('resort_id');
        });

        Schema::dropIfExists('resorts');
    }
};