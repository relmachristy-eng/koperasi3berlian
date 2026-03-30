<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\Anggota;
use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\TransaksiExport;
use Illuminate\Support\Facades\DB;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar semua transaksi.
     */
    public function index(Request $request)
    {
        $query = Transaksi::with('anggota.user');

        if ($request->filled('anggota_id')) {
            $query->where('anggota_id', $request->anggota_id);
        }

        if ($request->filled('jenis_transaksi')) {
            $query->where('jenis_transaksi', $request->jenis_transaksi);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->paginate(15)->withQueryString();
        $anggotas = Anggota::with('user')->get();

        return view('admin.transaksi.index', compact('transaksis', 'anggotas'));
    }

    /**
     * Menampilkan statistik transaksi.
     */
    public function statistik(Request $request)
    {
        $query = Transaksi::query();
        
        if ($request->filled('year')) {
            $query->whereYear('tanggal', $request->year);
        }
        
        if ($request->filled('month')) {
            $query->whereMonth('tanggal', $request->month);
        }

        $statistik = $query->select('jenis_transaksi', DB::raw('SUM(jumlah) as total'))
                           ->groupBy('jenis_transaksi')
                           ->get();
                           
        $totalTransaksi = $query->count();
        $totalNominal = $query->sum('jumlah');

        return view('admin.transaksi.statistik', compact('statistik', 'totalTransaksi', 'totalNominal'));
    }

    /**
     * Menampilkan detail dari sebuah transaksi.
     */
    public function show($id)
    {
        $transaksi = Transaksi::with(['anggota.user'])->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    /**
     * Mengunduh daftar transaksi ke format PDF.
     */
    public function exportPdf(Request $request)
    {
        $query = Transaksi::with('anggota.user');

        if ($request->filled('anggota_id')) {
            $query->where('anggota_id', $request->anggota_id);
        }

        if ($request->filled('jenis_transaksi')) {
            $query->where('jenis_transaksi', $request->jenis_transaksi);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->orderBy('tanggal', 'asc')->get();

        if (!class_exists('Barryvdh\DomPDF\Facade\Pdf')) {
            return redirect()->back()->with('error', 'Plugin PDF belum diinstal.');
        }

        $pdf = Pdf::loadView('admin.transaksi.pdf', compact('transaksis'));
        
        return $pdf->download('Laporan_Transaksi.pdf');
    }

    /**
     * Mengunduh daftar transaksi ke format Excel.
     */
    public function exportExcel(Request $request)
    {
        if (!class_exists('Maatwebsite\Excel\Facades\Excel')) {
            return redirect()->back()->with('error', 'Plugin Excel belum diinstal.');
        }

        return Excel::download(
            new TransaksiExport(
                $request->start_date,
                $request->end_date,
                $request->jenis_transaksi,
                $request->anggota_id
            ), 
            'Laporan_Transaksi.xlsx'
        );
    }
}
