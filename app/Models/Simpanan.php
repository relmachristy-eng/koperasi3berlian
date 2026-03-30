<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Simpanan extends Model
{
    use HasFactory;

    protected $table = 'simpanans';
    
    protected $fillable = [
        'anggota_id', 
        'jenis_simpanan', 
        'jumlah', 
        'tanggal',
        'bukti',
        'keterangan'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'jumlah' => 'decimal:2'
    ];

    public function anggota()
    {
        return $this->belongsTo(Anggota::class);
    }

    public function transaksi()
    {
        return $this->hasOne(Transaksi::class, 'simpanan_id');
    }
}