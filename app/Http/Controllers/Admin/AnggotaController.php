<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Anggota;
use App\Models\Resort;
use App\Models\Simpanan;
use App\Models\Pinjaman;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Imports\AnggotaImport;
use App\Exports\AnggotaExport;

class AnggotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = Anggota::with(['user', 'resort'])
            ->withSum('pinjamans', 'jumlah')
            ->withSum('pinjamans', 'sisa_pinjaman');

        // Search filter
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('user', function ($userQuery) use ($search) {
                    $userQuery->where('name', 'like', "%{$search}%")
                              ->orWhere('email', 'like', "%{$search}%")
                              ->orWhere('username', 'like', "%{$search}%");
                })
                ->orWhere('nik', 'like', "%{$search}%")
                ->orWhere('no_hp', 'like', "%{$search}%")
                ->orWhere('alamat', 'like', "%{$search}%");
            });
        }

        // Filter by resort
        if ($request->filled('resort_id')) {
            $query->where('resort_id', $request->resort_id);
        }

        // Date range filter
        if ($request->filled('tanggal_awal')) {
            $query->whereDate('tanggal_daftar', '>=', $request->tanggal_awal);
        }

        if ($request->filled('tanggal_akhir')) {
            $query->whereDate('tanggal_daftar', '<=', $request->tanggal_akhir);
        }

        $query->orderBy('created_at', 'desc');

        $anggotas = $query->paginate(10)->withQueryString();

        // Statistics
        $totalAnggota  = Anggota::count();
        $totalSimpanan = Simpanan::sum('jumlah');
        $totalPinjaman = Pinjaman::whereIn('status', ['disetujui', 'lunas'])->sum('jumlah');
        $anggotaAktif  = Anggota::whereHas('user', fn($q) => $q->where('is_active', true))->count();

        // Resort list untuk filter dropdown
        $resorts = Resort::where('is_active', true)->orderBy('nama_resort')->get();

        return view('admin.anggota.index', compact(
            'anggotas',
            'totalAnggota',
            'totalSimpanan',
            'totalPinjaman',
            'anggotaAktif',
            'resorts'
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $resorts = Resort::where('is_active', true)->orderBy('nama_resort')->get();

        return view('admin.anggota.create', compact('resorts'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'username'      => 'required|string|max:255|unique:users,username',
            'email'         => 'required|string|email|max:255|unique:users,email',
            'password'      => 'required|string|min:8|confirmed',
            'nik'           => 'required|string|max:20|unique:anggotas,nik',
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat'        => 'required|string|max:500',
            'no_hp'         => 'required|string|max:15',
            'pekerjaan'     => 'nullable|string|max:100',
            'resort_id'     => 'required|exists:resorts,id',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ], [
            'resort_id.required' => 'Resort penempatan wajib dipilih.',
            'resort_id.exists'   => 'Resort yang dipilih tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            $fotoPath = null;
            if ($request->hasFile('foto')) {
                $fotoPath = $request->file('foto')->store('anggota/foto', 'public');
            }

            $user = User::create([
                'name'      => $request->name,
                'username'  => $request->username,
                'email'     => $request->email,
                'password'  => Hash::make($request->password),
                'role'      => 'anggota',
                'is_active' => true,
            ]);

            Anggota::create([
                'user_id'       => $user->id,
                'resort_id'     => $request->resort_id,
                'nik'           => $request->nik,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
                'pekerjaan'     => $request->pekerjaan,
                'foto'          => $fotoPath,
                'tanggal_daftar'=> now(),
            ]);

            DB::commit();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Anggota "' . $user->name . '" berhasil ditambahkan.');

        } catch (\Exception $e) {
            DB::rollback();

            if (isset($fotoPath)) {
                Storage::disk('public')->delete($fotoPath);
            }

            \Log::error('Error creating anggota: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menambahkan anggota. Silakan coba lagi.')
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $anggota = Anggota::with([
            'user',
            'resort',
            'simpanans'  => fn($q) => $q->orderBy('tanggal', 'desc')->limit(10),
            'pinjamans'  => fn($q) => $q->orderBy('tanggal_pengajuan', 'desc')->limit(10),
            'transaksis' => fn($q) => $q->orderBy('tanggal', 'desc')->limit(20),
        ])->findOrFail($id);

        return view('admin.anggota.show', compact('anggota'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $anggota = Anggota::with('user', 'resort')->findOrFail($id);
        $resorts = Resort::where('is_active', true)->orderBy('nama_resort')->get();

        return view('admin.anggota.edit', compact('anggota', 'resorts'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $anggota = Anggota::findOrFail($id);

        $validator = Validator::make($request->all(), [
            'name'          => 'required|string|max:255',
            'username'      => 'required|string|max:255|unique:users,username,' . $anggota->user_id,
            'email'         => 'required|string|email|max:255|unique:users,email,' . $anggota->user_id,
            'nik'           => 'required|string|max:20|unique:anggotas,nik,' . $id,
            'tempat_lahir'  => 'nullable|string|max:100',
            'tanggal_lahir' => 'nullable|date',
            'jenis_kelamin' => 'nullable|in:L,P',
            'alamat'        => 'required|string|max:500',
            'no_hp'         => 'required|string|max:15',
            'pekerjaan'     => 'nullable|string|max:100',
            'resort_id'     => 'required|exists:resorts,id',
            'foto'          => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password'      => 'nullable|string|min:8|confirmed',
            'status'        => 'nullable|in:0,1',
        ], [
            'resort_id.required' => 'Resort penempatan wajib dipilih.',
            'resort_id.exists'   => 'Resort yang dipilih tidak valid.',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        DB::beginTransaction();

        try {
            if ($request->hasFile('foto')) {
                if ($anggota->foto) {
                    Storage::disk('public')->delete($anggota->foto);
                }
                $anggota->foto = $request->file('foto')->store('anggota/foto', 'public');
            }

            $userData = [
                'name'     => $request->name,
                'username' => $request->username,
                'email'    => $request->email,
            ];

            if ($request->filled('password')) {
                $userData['password'] = Hash::make($request->password);
            }

            if ($request->has('status')) {
                $userData['is_active'] = $request->status;
            }

            $anggota->user->update($userData);

            $anggota->update([
                'resort_id'     => $request->resort_id,
                'nik'           => $request->nik,
                'tempat_lahir'  => $request->tempat_lahir,
                'tanggal_lahir' => $request->tanggal_lahir,
                'jenis_kelamin' => $request->jenis_kelamin,
                'alamat'        => $request->alamat,
                'no_hp'         => $request->no_hp,
                'pekerjaan'     => $request->pekerjaan,
                'foto'          => $anggota->foto,
            ]);

            DB::commit();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Data anggota berhasil diperbarui.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error updating anggota: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $anggota = Anggota::findOrFail($id);
        $nama    = $anggota->user->name;

        DB::beginTransaction();

        try {
            if ($anggota->foto) {
                Storage::disk('public')->delete($anggota->foto);
            }

            $anggota->simpanans()->delete();
            $anggota->pinjamans()->delete();
            $anggota->transaksis()->delete();

            $user = $anggota->user;
            $anggota->delete();

            if ($user) {
                $user->delete();
            }

            DB::commit();

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Anggota "' . $nama . '" berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollback();
            \Log::error('Error deleting anggota: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat menghapus anggota.');
        }
    }

    /**
     * Toggle status aktif/nonaktif anggota
     */
    public function toggleStatus($id)
    {
        $anggota = Anggota::findOrFail($id);
        $user    = $anggota->user;

        $user->update(['is_active' => !$user->is_active]);

        $status = $user->is_active ? 'diaktifkan' : 'dinonaktifkan';

        return redirect()->back()
            ->with('success', 'Anggota "' . $user->name . '" berhasil ' . $status . '.');
    }

    /**
     * Reset password anggota
     */
    public function resetPassword($id)
    {
        $anggota = Anggota::findOrFail($id);

        $anggota->user->update([
            'password' => Hash::make('password123'),
        ]);

        return redirect()->back()
            ->with('success', 'Password anggota "' . $anggota->user->name . '" berhasil direset menjadi "password123".');
    }

    /**
     * Get detail anggota for AJAX
     */
    public function getDetail($id)
    {
        $anggota = Anggota::with(['user', 'resort'])->findOrFail($id);
        $anggota->total_simpanan = $anggota->simpanans()->sum('jumlah');
        $anggota->total_pinjaman = $anggota->pinjamans()->sum('jumlah');

        return response()->json($anggota);
    }

    /**
     * Search anggota (AJAX)
     */
    public function search(Request $request)
    {
        $keyword  = $request->get('q', '');
        $anggotas = Anggota::with(['user', 'resort'])
            ->whereHas('user', fn($q) => $q->where('name', 'like', "%{$keyword}%"))
            ->orWhere('nik', 'like', "%{$keyword}%")
            ->limit(10)
            ->get()
            ->map(fn($a) => [
                'id'    => $a->id,
                'name'  => $a->user->name,
                'nik'   => $a->nik,
                'resort'=> $a->resort?->nama_resort ?? '-',
            ]);

        return response()->json($anggotas);
    }

    /**
     * Import anggota from Excel
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:5120',
        ]);

        try {
            Excel::import(new AnggotaImport, $request->file('file'));

            return redirect()->route('admin.anggota.index')
                ->with('success', 'Data anggota berhasil diimport.');

        } catch (\Exception $e) {
            \Log::error('Error importing anggota: ' . $e->getMessage());

            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    /**
     * Export anggota to Excel/PDF
     */
    public function export(Request $request)
    {
        $format = $request->get('format', 'excel');
        $query  = Anggota::with(['user', 'resort']);

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', fn($q) => $q->where('name', 'like', "%{$search}%"))
                  ->orWhere('nik', 'like', "%{$search}%");
        }

        $anggotas = $query->get();

        if ($format === 'pdf') {
            $pdf = Pdf::loadView('admin.anggota.pdf', compact('anggotas'));
            return $pdf->download('daftar-anggota.pdf');
        }

        return Excel::download(new AnggotaExport($anggotas), 'daftar-anggota.xlsx');
    }

    /**
     * Download template Excel untuk import
     */
    public function downloadTemplate()
    {
        $headers = [
            'Nama Lengkap', 'Username', 'Email', 'Password',
            'NIK', 'Tempat Lahir', 'Tanggal Lahir', 'Jenis Kelamin (L/P)',
            'Alamat', 'No. HP', 'Pekerjaan', 'Kode Resort',
        ];

        $data = [[
            'John Doe', 'johndoe', 'john@example.com', 'password123',
            '1234567890123456', 'Jakarta', '1990-01-01', 'L',
            'Jl. Contoh No. 123', '08123456789', 'Swasta', 'RST-001',
        ]];

        return Excel::download(
            new class($headers, $data) implements
                \Maatwebsite\Excel\Concerns\FromArray,
                \Maatwebsite\Excel\Concerns\WithHeadings
            {
                public function __construct(private $headers, private $data) {}
                public function array(): array   { return $this->data; }
                public function headings(): array { return $this->headers; }
            },
            'template-import-anggota.xlsx'
        );
    }
}