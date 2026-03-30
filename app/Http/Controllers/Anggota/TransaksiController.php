<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Transaksi;
use Barryvdh\DomPDF\Facade\Pdf;

class TransaksiController extends Controller
{
    /**
     * Menampilkan daftar riwayat transaksi anggota.
     */
    public function index(Request $request)
    {
        $anggota = Auth::user()->anggota;
        
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota tidak ditemukan.');
        }

        $query = Transaksi::where('anggota_id', $anggota->id);

        if ($request->filled('jenis_transaksi')) {
            $query->where('jenis_transaksi', $request->jenis_transaksi);
        }

        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal', [$request->start_date, $request->end_date]);
        }

        $transaksis = $query->orderBy('tanggal', 'desc')->orderBy('id', 'desc')->paginate(10)->withQueryString();

        return view('anggota.transaksi.index', compact('transaksis'));
    }

    /**
     * Menampilkan detail dari sebuah transaksi.
     */
    public function show($id)
    {
        $anggota = Auth::user()->anggota;
        
        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota tidak ditemukan.');
        }

        $transaksi = Transaksi::where('anggota_id', $anggota->id)->findOrFail($id);

        return view('anggota.transaksi.show', compact('transaksi'));
    }

    /**
     * Mengunduh daftar transaksi ke format PDF.
     */
    public function exportPdf(Request $request)
    {
        $anggota = Auth::user()->anggota;

        if (!$anggota) {
            return redirect()->back()->with('error', 'Data anggota tidak ditemukan.');
        }

        $query = Transaksi::where('anggota_id', $anggota->id);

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

        $pdf = Pdf::loadView('anggota.transaksi.pdf', compact('transaksis', 'anggota'));
        
        return $pdf->download('Riwayat_Transaksi_Anggota_' . $anggota->nik . '.pdf');
    }
}
