<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user    = Auth::user();
        $anggota = $user->anggota->load('resort'); // eager load resort

        $totalSimpanan = $anggota->simpanans()->sum('jumlah');

        $totalPinjaman = $anggota->pinjamans()
            ->where('status', 'disetujui')
            ->sum('jumlah');

        // Selalu return Collection, tidak pernah null
        $pinjamanAktif = $anggota->pinjamans()
            ->whereIn('status', ['disetujui', 'berjalan'])
            ->get();

        $simpananPerJenis = $anggota->simpanans()
            ->select('jenis_simpanan', DB::raw('SUM(jumlah) as total'))
            ->groupBy('jenis_simpanan')
            ->get();

        $riwayatTransaksi = $anggota->transaksis()
            ->latest()
            ->limit(10)
            ->get();

        return view('anggota.dashboard', compact(
            'anggota',
            'totalSimpanan',
            'totalPinjaman',
            'pinjamanAktif',
            'simpananPerJenis',
            'riwayatTransaksi'
        ));
    }
}