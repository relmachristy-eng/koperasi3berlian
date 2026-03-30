<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;

class SimpananController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $simpanans = Simpanan::where('anggota_id', $user->anggota->id)
            ->latest()
            ->paginate(10);

        $totalPerJenis = Simpanan::where('anggota_id', $user->anggota->id)
            ->select('jenis_simpanan', DB::raw('SUM(jumlah) as total'))
            ->groupBy('jenis_simpanan')
            ->get();

        return view('anggota.simpanan.index', compact('simpanans', 'totalPerJenis'));
    }

    public function create()
    {
        return view('anggota.simpanan.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:10000',
            'tanggal' => 'required|date'
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $user = Auth::user();

        DB::transaction(function() use ($request, $user) {
            $simpanan = Simpanan::create([
                'anggota_id' => $user->anggota->id,
                'jenis_simpanan' => $request->jenis_simpanan,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal
            ]);

            Transaksi::create([
                'anggota_id' => $user->anggota->id,
                'jenis_transaksi' => 'simpanan',
                'jumlah' => $request->jumlah,
                'keterangan' => 'Setoran simpanan ' . $request->jenis_simpanan,
                'tanggal' => $request->tanggal
            ]);
        });

        return redirect()->route('anggota.simpanan.index')
            ->with('success', 'Simpanan berhasil ditambahkan.');
    }
}