<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pinjaman;
use App\Models\Angsuran;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pinjaman::with('anggota.user');

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $query->whereHas('anggota.user', function ($q) use ($request) {
                $q->where('name', 'like', '%' . $request->search . '%');
            });
        }

        $pinjamans      = $query->latest()->paginate(10)->withQueryString();
        $totalSemua     = Pinjaman::count();
        $totalMenunggu  = Pinjaman::where('status', 'menunggu')->count();
        $totalDisetujui = Pinjaman::where('status', 'disetujui')->count();
        $totalLunas     = Pinjaman::where('status', 'lunas')->count();

        return view('admin.pinjaman.index', compact(
            'pinjamans', 'totalSemua', 'totalMenunggu', 'totalDisetujui', 'totalLunas'
        ));
    }

    public function show($id)
    {
        $pinjaman = Pinjaman::with('anggota.user', 'angsurans')->findOrFail($id);
        return view('admin.pinjaman.show', compact('pinjaman'));
    }

    public function verifikasi(Request $request, $id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        $request->validate([
            'status'        => 'required|in:disetujui,ditolak',
            'bunga_persen'  => 'required_if:status,disetujui|nullable|numeric|min:0',
            'catatan_admin' => 'nullable|string|max:500',
        ], [
            'bunga_persen.required_if' => 'Bunga persen wajib diisi saat menyetujui pinjaman.',
            'bunga_persen.numeric'     => 'Bunga persen harus berupa angka.',
        ]);

        DB::transaction(function () use ($pinjaman, $request) {

            if ($request->status === 'disetujui') {
                $jumlah = $pinjaman->jumlah;
                $bunga  = $request->bunga_persen;
                $lama   = $pinjaman->lama_angsuran;

                $total_bunga = $pinjaman->jenis_pinjaman === 'harian'
                    ? $jumlah * ($bunga / 100)
                    : $jumlah * ($bunga / 100) * ($lama ?? 1);

                $total_bayar        = $jumlah + $total_bunga;
                $angsuran_per_bulan = ($lama > 0) ? $total_bayar / $lama : null;

                $pinjaman->update([
                    'status'             => 'disetujui',
                    'bunga_persen'       => $bunga,
                    'total_bayar'        => $total_bayar,
                    'angsuran_per_bulan' => $angsuran_per_bulan,
                    'sisa_pinjaman'      => $total_bayar,
                    'total_terbayar'     => 0,
                    'catatan_admin'      => $request->catatan_admin,
                ]);

                $potongan_admin = $jumlah * 0.08;
                $dana_diterima  = $jumlah - $potongan_admin;

                Transaksi::create([
                    'anggota_id'      => $pinjaman->anggota_id,
                    'jenis_transaksi' => 'pinjaman',
                    'jumlah'          => $dana_diterima,
                    'keterangan'      => 'Pencairan Pinjaman (Pokok Rp' . number_format($jumlah, 0, ',', '.') . ' - Admin 8%)',
                    'tanggal'         => now(),
                ]);

                // Integrasi WhatsApp Fonnte Notification
                $token = env('FONNTE_TOKEN');
                if ($token && $pinjaman->anggota && $pinjaman->anggota->no_hp) {
                    $nama = $pinjaman->anggota->user->name ?? 'Anggota';
                    $target = $pinjaman->anggota->no_hp;
                    $pesan = "Halo *$nama*,\n\nPengajuan Pinjaman Anda sejumlah *Rp " . number_format($jumlah, 0, ',', '.') . "* telah *DISETUJUI*.\nSilakan cek dashboard portal Anda untuk melihat jadwal dan rincian angsuran.\n\n_Terima kasih,\nAdmin Koperasi Tiga Berlian_";
                    
                    $curl = curl_init();
                    curl_setopt_array($curl, array(
                        CURLOPT_URL => 'https://api.fonnte.com/send',
                        CURLOPT_RETURNTRANSFER => true,
                        CURLOPT_ENCODING => '',
                        CURLOPT_MAXREDIRS => 10,
                        CURLOPT_TIMEOUT => 0,
                        CURLOPT_FOLLOWLOCATION => true,
                        CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
                        CURLOPT_CUSTOMREQUEST => 'POST',
                        CURLOPT_POSTFIELDS => array(
                            'target' => $target,
                            'message' => $pesan,
                        ),
                        CURLOPT_HTTPHEADER => array(
                            "Authorization: $token"
                        ),
                    ));
                    curl_exec($curl);
                    curl_close($curl);
                }

            } else {
                $pinjaman->update([
                    'status'        => 'ditolak',
                    'catatan_admin' => $request->catatan_admin,
                ]);
            }
        });

        $message = $request->status === 'disetujui'
            ? 'Pinjaman berhasil disetujui dan perhitungan telah disimpan.'
            : 'Pinjaman telah ditolak.';

        return redirect()->route('admin.pinjaman.show', $id)
            ->with('success', $message);
    }

    public function inputAngsuran(Request $request, $id)
    {
        $pinjaman = Pinjaman::with('anggota')->findOrFail($id);

        if ($pinjaman->status !== 'disetujui') {
            return redirect()->back()->with('error', 'Hanya pinjaman berstatus disetujui yang dapat menerima angsuran.');
        }

        $request->validate([
            'jumlah_bayar'  => 'required|numeric|min:1',
            'tanggal_bayar' => 'required|date',
        ], [
            'jumlah_bayar.required'  => 'Jumlah bayar wajib diisi.',
            'jumlah_bayar.min'       => 'Jumlah bayar minimal Rp 1.',
            'tanggal_bayar.required' => 'Tanggal bayar wajib diisi.',
        ]);

        if ($request->jumlah_bayar > $pinjaman->sisa_pinjaman) {
            return redirect()->back()
                ->withErrors(['jumlah_bayar' => 'Jumlah bayar (Rp ' . number_format($request->jumlah_bayar, 0, ',', '.') . ') melebihi sisa pinjaman (Rp ' . number_format($pinjaman->sisa_pinjaman, 0, ',', '.') . ').'])
                ->withInput();
        }

        DB::transaction(function () use ($pinjaman, $request) {
            $sisaBaru      = $pinjaman->sisa_pinjaman - $request->jumlah_bayar;
            $totalTerbayar = $pinjaman->total_terbayar + $request->jumlah_bayar;

            Angsuran::create([
                'pinjaman_id'   => $pinjaman->id,
                'jumlah_bayar'  => $request->jumlah_bayar,
                'tanggal_bayar' => $request->tanggal_bayar,
                'sisa_pinjaman' => $sisaBaru,
            ]);

            Transaksi::create([
                'anggota_id'      => $pinjaman->anggota_id,
                'jenis_transaksi' => 'angsuran',
                'jumlah'          => $request->jumlah_bayar,
                'keterangan'      => 'Pembayaran angsuran pinjaman #' . $pinjaman->id,
                'tanggal'         => $request->tanggal_bayar,
            ]);

            $pinjaman->update([
                'sisa_pinjaman'  => $sisaBaru,
                'total_terbayar' => $totalTerbayar,
                'status'         => $sisaBaru <= 0 ? 'lunas' : 'disetujui',
            ]);
        });

        return redirect()->route('admin.pinjaman.show', $id)
            ->with('success', 'Angsuran berhasil dicatat.');
    }

    public function tandaiGagalBayar(Request $request, $id)
    {
        $pinjaman = Pinjaman::with('anggota')->findOrFail($id);

        if ($pinjaman->status !== 'disetujui' && $pinjaman->status !== 'lunas') {
            return redirect()->back()->with('error', 'Hanya pinjaman yang berjalan yang dapat dicatat pelanggarannya.');
        }

        DB::transaction(function () use ($pinjaman) {
            $pinjaman->increment('gagal_bayar_count');

            if ($pinjaman->gagal_bayar_count >= 2) {
                if ($pinjaman->anggota) {
                    $pinjaman->anggota->update([
                        'status_keuangan' => 'bermasalah',
                        'catatan_sistem'  => 'Sistem: Nasabah telah gagal bayar ' . $pinjaman->gagal_bayar_count . ' kali pada Pinjaman PNJ-' . str_pad($pinjaman->id, 5, '0', STR_PAD_LEFT)
                    ]);
                }
            }
        });

        return redirect()->route('admin.pinjaman.show', $id)
            ->with('success', 'Berhasil mencatat gagal bayar. Total gagal bayar saat ini: ' . ($pinjaman->gagal_bayar_count + 1) . ' kali.');
    }
}