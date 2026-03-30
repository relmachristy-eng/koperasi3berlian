<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Angsuran extends Model
{
    use HasFactory;

    protected $table = 'angsurans';
    
    protected $fillable = [
        'pinjaman_id', 'jumlah_bayar', 'tanggal_bayar', 'sisa_pinjaman'
    ];

    protected $casts = [
        'tanggal_bayar' => 'date',
        'jumlah_bayar' => 'decimal:2',
        'sisa_pinjaman' => 'decimal:2'
    ];

    public function pinjaman()
    {
        return $this->belongsTo(Pinjaman::class);
    }
}