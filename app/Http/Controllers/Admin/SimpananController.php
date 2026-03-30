<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Simpanan;
use App\Models\Anggota;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Storage;

class SimpananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Simpanan::with('anggota.user');

        // Filter by member
        if ($request->has('anggota_id') && !empty($request->anggota_id)) {
            $query->where('anggota_id', $request->anggota_id);
        }

        // Filter by jenis simpanan
        if ($request->has('jenis') && !empty($request->jenis)) {
            $query->where('jenis_simpanan', $request->jenis);
        }

        // Filter by date range
        if ($request->has('tanggal_awal') && !empty($request->tanggal_awal)) {
            $query->whereDate('tanggal', '>=', $request->tanggal_awal);
        }

        if ($request->has('tanggal_akhir') && !empty($request->tanggal_akhir)) {
            $query->whereDate('tanggal', '<=', $request->tanggal_akhir);
        }

        // Search by member name or NIK
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->whereHas('anggota.user', function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('username', 'like', "%{$search}%");
            })->orWhereHas('anggota', function($q) use ($search) {
                $q->where('nik', 'like', "%{$search}%");
            });
        }

        $simpanans = $query->orderBy('tanggal', 'desc')
                          ->orderBy('created_at', 'desc')
                          ->paginate(15)
                          ->withQueryString();

        // Get all anggota for filter dropdown
        $anggotas = Anggota::with('user')->orderBy('id')->get();

        return view('admin.simpanan.index', compact('simpanans', 'anggotas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(Request $request)
    {
        $anggotas = Anggota::with('user')->get();
        $selectedAnggota = $request->get('anggota_id');
        
        return view('admin.simpanan.create', compact('anggotas', 'selectedAnggota'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggotas,id',
            'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ], [
            'anggota_id.required' => 'Anggota harus dipilih',
            'anggota_id.exists' => 'Anggota tidak valid',
            'jenis_simpanan.required' => 'Jenis simpanan harus dipilih',
            'jumlah.required' => 'Jumlah simpanan harus diisi',
            'jumlah.min' => 'Jumlah simpanan minimal Rp 1.000',
            'tanggal.required' => 'Tanggal simpanan harus diisi',
            'bukti.image' => 'File harus berupa gambar',
            'bukti.mimes' => 'Format gambar harus jpeg, png, atau jpg',
            'bukti.max' => 'Ukuran gambar maksimal 2MB'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Handle bukti upload
            $buktiPath = null;
            if ($request->hasFile('bukti')) {
                $buktiPath = $request->file('bukti')->store('simpanan/bukti', 'public');
            }

            // Create simpanan
            $simpanan = Simpanan::create([
                'anggota_id' => $request->anggota_id,
                'jenis_simpanan' => $request->jenis_simpanan,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'bukti' => $buktiPath,
                'keterangan' => $request->keterangan
            ]);

            // Create transaksi record
            Transaksi::create([
                'anggota_id' => $request->anggota_id,
                'jenis_transaksi' => 'simpanan',
                'jumlah' => $request->jumlah,
                'keterangan' => 'Simpanan ' . $request->jenis_simpanan . ' - ' . ($request->keterangan ?? ''),
                'tanggal' => $request->tanggal,
                'simpanan_id' => $simpanan->id
            ]);

            DB::commit();

            return redirect()->route('admin.simpanan.index')
                ->with('success', 'Simpanan berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollback();
            
            // Delete uploaded file if exists
            if (isset($buktiPath)) {
                Storage::disk('public')->delete($buktiPath);
            }

            \Log::error('Error creating simpanan: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $simpanan = Simpanan::with('anggota.user')->findOrFail($id);
        
        return view('admin.simpanan.show', compact('simpanan'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $simpanan = Simpanan::with('anggota.user')->findOrFail($id);
        $anggotas = Anggota::with('user')->get();
        
        return view('admin.simpanan.edit', compact('simpanan', 'anggotas'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $simpanan = Simpanan::findOrFail($id);
        
        $validator = Validator::make($request->all(), [
            'anggota_id' => 'required|exists:anggotas,id',
            'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
            'jumlah' => 'required|numeric|min:1000',
            'tanggal' => 'required|date',
            'bukti' => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        DB::beginTransaction();

        try {
            // Handle bukti upload
            if ($request->hasFile('bukti')) {
                // Delete old bukti
                if ($simpanan->bukti) {
                    Storage::disk('public')->delete($simpanan->bukti);
                }
                $buktiPath = $request->file('bukti')->store('simpanan/bukti', 'public');
                $simpanan->bukti = $buktiPath;
            }

            // Update simpanan
            $simpanan->update([
                'anggota_id' => $request->anggota_id,
                'jenis_simpanan' => $request->jenis_simpanan,
                'jumlah' => $request->jumlah,
                'tanggal' => $request->tanggal,
                'keterangan' => $request->keterangan
            ]);

            // Update related transaksi
            Transaksi::where('simpanan_id', $simpanan->id)
                ->update([
                    'anggota_id' => $request->anggota_id,
                    'jumlah' => $request->jumlah,
                    'keterangan' => 'Simpanan ' . $request->jenis_simpanan . ' - ' . ($request->keterangan ?? ''),
                    'tanggal' => $request->tanggal
                ]);

            DB::commit();

            return redirect()->route('admin.simpanan.index')
                ->with('success', 'Simpanan berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error updating simpanan: ' . $e->getMessage());
            
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     * 
     * @param  int  $id
     * @return \Illuminate\Http\RedirectResponse
     */
/**
 * Remove the specified resource from storage.
 * 
 * @param  int  $id
 * @return \Illuminate\Http\RedirectResponse
 */
public function destroy($id)
{
    \Log::info('Destroy method called for simpanan ID: ' . $id);
    
    DB::beginTransaction();

    try {
        $simpanan = Simpanan::with('anggota')->findOrFail($id);
        
        // Get data for message
        $anggotaName = $simpanan->anggota->user->name;
        $jumlah = $simpanan->jumlah;
        $jenis = $simpanan->jenis_simpanan;
        
        // Delete bukti file if exists
        if ($simpanan->bukti) {
            Storage::disk('public')->delete($simpanan->bukti);
        }
        
        // HAPUS SIMPANAN SAJA, TRANSaksi DIBIARKAN
        $simpanan->delete();

        DB::commit();

        return redirect()->route('admin.simpanan.index')
            ->with('success', "Simpanan {$jenis} Rp " . number_format($jumlah, 0, ',', '.') . " milik {$anggotaName} berhasil dihapus.");

    } catch (\Exception $e) {
        DB::rollback();
        \Log::error('Error deleting simpanan: ' . $e->getMessage());
        
        return redirect()->back()
            ->with('error', 'Terjadi kesalahan saat menghapus simpanan: ' . $e->getMessage());
    }
}
    /**
     * Get detail anggota for AJAX
     */
    public function getDetailAnggota($id)
    {
        $anggota = Anggota::with('user', 'simpanans')->findOrFail($id);
        
        $totalSimpanan = $anggota->simpanans->sum('jumlah');
        $simpananPokok = $anggota->simpanans->where('jenis_simpanan', 'pokok')->sum('jumlah');
        $simpananWajib = $anggota->simpanans->where('jenis_simpanan', 'wajib')->sum('jumlah');
        $simpananSukarela = $anggota->simpanans->where('jenis_simpanan', 'sukarela')->sum('jumlah');

        return response()->json([
            'id' => $anggota->id,
            'name' => $anggota->user->name,
            'nik' => $anggota->nik,
            'no_hp' => $anggota->no_hp,
            'alamat' => $anggota->alamat,
            'tanggal_daftar' => $anggota->tanggal_daftar->format('d/m/Y'),
            'total_simpanan' => $totalSimpanan,
            'simpanan_pokok' => $simpananPokok,
            'simpanan_wajib' => $simpananWajib,
            'simpanan_sukarela' => $simpananSukarela
        ]);
    }
}