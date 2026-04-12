<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resort extends Model
{
    use HasFactory;

    protected $table = 'resorts';

    protected $fillable = [
        'nama_resort',
        'kode_resort',
        'wilayah',
        'keterangan',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function anggotas()
    {
        return $this->hasMany(Anggota::class);
    }

    public function pinjamans()
    {
        return $this->hasManyThrough(Pinjaman::class, Anggota::class);
    }

    public function getTotalAnggotaAttribute()
    {
        return $this->anggotas()->count();
    }
}