<?php

namespace App\Http\Controllers\Anggota;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PinjamanController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if (!$user->anggota) {
            return redirect()->route('anggota.dashboard')
                ->with('error', 'Data anggota tidak ditemukan.');
        }

        $pinjamans = Pinjaman::where('anggota_id', $user->anggota->id)
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('anggota.pinjaman.index', compact('pinjamans'));
    }

    public function create()
    {
        // Bunga diisi admin saat approve — anggota hanya pilih jenis & lama angsuran
        $lama_angsuran_options = [3, 6, 9, 12, 18, 24];

        // Kirim null supaya blade tidak error saat cek $bunga_harian / $bunga_bulanan
        return view('anggota.pinjaman.create', [
            'lama_angsuran_options' => $lama_angsuran_options,
            'bunga_harian'          => null,
            'bunga_bulanan'         => null,
        ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'jumlah'         => 'required|numeric|min:100000',
            'jenis_pinjaman' => 'required|in:harian,bulanan',
            'lama_angsuran'  => 'required_if:jenis_pinjaman,bulanan|nullable|integer|min:1',
        ], [
            'jumlah.required'           => 'Jumlah pinjaman wajib diisi.',
            'jumlah.numeric'            => 'Jumlah pinjaman harus berupa angka.',
            'jumlah.min'                => 'Jumlah pinjaman minimal Rp 100.000.',
            'jenis_pinjaman.required'   => 'Jenis pinjaman wajib dipilih.',
            'jenis_pinjaman.in'         => 'Jenis pinjaman tidak valid.',
            'lama_angsuran.required_if' => 'Lama angsuran wajib dipilih untuk pinjaman bulanan.',
        ]);

        DB::beginTransaction();

        try {
            $user = Auth::user();

            if (!$user->anggota) {
                throw new \Exception('Data anggota tidak ditemukan.');
            }

            Pinjaman::create([
                'anggota_id'         => $user->anggota->id,
                'jumlah'             => $request->jumlah,
                'jenis_pinjaman'     => $request->jenis_pinjaman,
                'lama_angsuran'      => $request->jenis_pinjaman === 'bulanan' ? $request->lama_angsuran : null,
                'bunga_persen'       => null,   // diisi admin saat approve
                'total_bayar'        => null,   // dihitung admin saat approve
                'angsuran_per_bulan' => null,   // dihitung admin saat approve
                'sisa_pinjaman'      => null,
                'total_terbayar'     => 0,
                'status'             => 'menunggu',
                'tanggal_pengajuan'  => now(),
            ]);

            DB::commit();

            return redirect()->route('anggota.pinjaman.index')
                ->with('success', 'Pinjaman berhasil diajukan dan sedang menunggu verifikasi admin.');

        } catch (\Exception $e) {
            DB::rollback();

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show($id)
    {
        $user = Auth::user();

        $pinjaman = Pinjaman::where('anggota_id', $user->anggota->id)
            ->with('angsurans')
            ->findOrFail($id);

        return view('anggota.pinjaman.show', compact('pinjaman'));
    }
}