<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    protected $table = 'transaksis';
    
    protected $fillable = [
        'anggota_id', 'jenis_transaksi', 'jumlah', 'keterangan', 'tanggal', 'simpanan_id', 'pinjaman_id'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }
}