<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Anggota extends Model
{
    use HasFactory;

    protected $table = 'anggotas';

    protected $fillable = [
        'user_id',
        'resort_id',
        'nik',
        'tempat_lahir',
        'tanggal_lahir',
        'jenis_kelamin',
        'alamat',
        'no_hp',
        'pekerjaan',
        'foto',
        'tanggal_daftar',
    ];

    protected $casts = [
        'tanggal_lahir'  => 'date',
        'tanggal_daftar' => 'date',
    ];

    // ==================== RELASI ====================

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function resort()
    {
        return $this->belongsTo(Resort::class);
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

    // ==================== ACCESSOR ====================

    public function getNamaAttribute(): string
    {
        return $this->user?->name ?? '-';
    }

    public function getFotoUrlAttribute(): string
    {
        return $this->foto
            ? asset('storage/' . $this->foto)
            : asset('images/default-avatar.png');
    }

    public function getTotalSimpananAttribute(): float
    {
        return $this->simpanans()->sum('jumlah');
    }

    public function getTotalPinjamanAttribute(): float
    {
        return $this->pinjamans()->sum('jumlah');
    }

    public function getJenisKelaminLabelAttribute(): string
    {
        return match ($this->jenis_kelamin) {
            'L' => 'Laki-laki',
            'P' => 'Perempuan',
            default => '-',
        };
    }

    // ==================== SCOPE ====================

    public function scopeAktif($query)
    {
        return $query->whereHas('user', fn($q) => $q->where('is_active', true));
    }

    public function scopeByResort($query, $resortId)
    {
        return $query->where('resort_id', $resortId);
    }
}