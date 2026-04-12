<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Anggota;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Transaksi;
use App\Models\Resort;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAnggota = Anggota::count();
        
        $totalSimpanan = Simpanan::sum('jumlah');
        
        $totalPinjamanAktif = Pinjaman::where('status', 'disetujui')
            ->whereRaw('jumlah > (SELECT COALESCE(SUM(jumlah_bayar), 0) FROM angsurans WHERE pinjaman_id = pinjamans.id)')
            ->sum('jumlah');
        
        $totalPinjamanLunas = Pinjaman::where('status', 'lunas')->count();

        // Grafik simpanan per bulan (6 bulan terakhir)
        $simpananPerBulan = Simpanan::select(
            DB::raw('MONTH(tanggal) as bulan'),
            DB::raw('YEAR(tanggal) as tahun'),
            DB::raw('SUM(jumlah) as total')
        )
        ->where('tanggal', '>=', now()->subMonths(6))
        ->groupBy('tahun', 'bulan')
        ->orderBy('tahun', 'asc')
        ->orderBy('bulan', 'asc')
        ->get();

        // Grafik pinjaman per bulan (6 bulan terakhir)
        $pinjamanPerBulan = Pinjaman::select(
            DB::raw('MONTH(tanggal_pengajuan) as bulan'),
            DB::raw('YEAR(tanggal_pengajuan) as tahun'),
            DB::raw('SUM(jumlah) as total')
        )
        ->where('tanggal_pengajuan', '>=', now()->subMonths(6))
        ->groupBy('tahun', 'bulan')
        ->orderBy('tahun', 'asc')
        ->orderBy('bulan', 'asc')
        ->get();

        $transaksiTerbaru = Transaksi::with('anggota.user')
            ->latest()
            ->limit(10)
            ->get();

        $resorts = Resort::withCount('anggotas')
            ->withSum('pinjamans', 'jumlah')
            ->withSum('pinjamans', 'sisa_pinjaman')
            ->where('is_active', true)
            ->orderBy('nama_resort', 'asc')
            ->get();

        return view('admin.dashboard', compact(
            'totalAnggota',
            'totalSimpanan',
            'totalPinjamanAktif',
            'totalPinjamanLunas',
            'simpananPerBulan',
            'pinjamanPerBulan',
            'transaksiTerbaru',
            'resorts'
        ));
    }
}