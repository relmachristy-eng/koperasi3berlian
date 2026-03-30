<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Transaksi;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $anggota = $user->anggota;

        $totalSimpanan = $anggota->total_simpanan;
        
        $totalPinjaman = $anggota->pinjamans()
            ->where('status', 'disetujui')
            ->sum('jumlah');

        $pinjamanAktif = $anggota->pinjaman_aktif;

        $simpananPerJenis = Simpanan::where('anggota_id', $anggota->id)
            ->select('jenis_simpanan', \DB::raw('SUM(jumlah) as total'))
            ->groupBy('jenis_simpanan')
            ->get();

        $riwayatTransaksi = Transaksi::where('anggota_id', $anggota->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('anggota.dashboard', compact(
            'totalSimpanan',
            'totalPinjaman',
            'pinjamanAktif',
            'simpananPerJenis',
            'riwayatTransaksi'
        ));
    }
}