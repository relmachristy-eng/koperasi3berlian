<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    protected $table = 'pinjamans';

    protected $fillable = [
        'anggota_id',
        'jumlah',
        'bunga_persen',
        'jenis_pinjaman',
        'lama_angsuran',
        'total_bayar',
        'angsuran_per_bulan',
        'sisa_pinjaman',
        'gagal_bayar_count',
        'total_terbayar',
        'catatan_admin',
        'status',
        'tanggal_pengajuan',
    ];

    protected $casts = [
        'tanggal_pengajuan'  => 'datetime',
        'jumlah'             => 'decimal:2',
        'bunga_persen'       => 'decimal:2',
        'total_bayar'        => 'decimal:2',
        'angsuran_per_bulan' => 'decimal:2',
        'sisa_pinjaman'      => 'decimal:2',
        'total_terbayar'     => 'decimal:2',
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function angsurans()
    {
        return $this->hasMany(Angsuran::class);
    }
}