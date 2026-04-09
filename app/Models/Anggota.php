<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';
    
    protected $fillable = [
        'user_id', 'nik', 'alamat', 'no_hp', 'tanggal_daftar', 'status_keuangan', 'catatan_sistem'
    ];

    protected $casts = [
        'tanggal_daftar' => 'date'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function simpanans()
    {
        return $this->hasMany(Simpanan::class);
    }

    public function pinjamans()
    {
        return $this->hasMany(Pinjaman::class);
    }

    public function transaksis()
    {
        return $this->hasMany(Transaksi::class);
    }

    public function getTotalSimpananAttribute()
    {
        return $this->simpanans()->sum('jumlah');
    }

    public function getTotalPinjamanAttribute()
    {
        return $this->pinjamans()->where('status', 'disetujui')->sum('jumlah');
    }

    public function getPinjamanAktifAttribute()
    {
        return $this->pinjamans()
            ->where('status', 'disetujui')
            ->where('jumlah', '>', function($query) {
                $query->selectRaw('COALESCE(SUM(jumlah_bayar), 0)')
                    ->from('angsurans')
                    ->whereColumn('pinjaman_id', 'pinjamans.id');
            })->get();
    }
}