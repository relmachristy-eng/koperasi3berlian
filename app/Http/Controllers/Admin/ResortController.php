<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Resort;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ResortController extends Controller
{
    public function index(Request $request)
    {
        $query = Resort::withCount('anggotas')
            ->withSum('pinjamans', 'jumlah')
            ->withSum('pinjamans', 'sisa_pinjaman');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_resort', 'like', "%{$search}%")
                  ->orWhere('kode_resort', 'like', "%{$search}%")
                  ->orWhere('wilayah', 'like', "%{$search}%");
            });
        }

        $resorts = $query->orderBy('kode_resort')->paginate(10)->withQueryString();

        return view('admin.resort.index', compact('resorts'));
    }

    public function create()
    {
        return view('admin.resort.create');
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_resort'  => 'required|string|max:100',
            'kode_resort'  => 'required|string|max:20|unique:resorts,kode_resort',
            'wilayah'      => 'nullable|string|max:100',
            'keterangan'   => 'nullable|string|max:500',
            'is_active'    => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        Resort::create([
            'nama_resort' => $request->nama_resort,
            'kode_resort' => strtoupper($request->kode_resort),
            'wilayah'     => $request->wilayah,
            'keterangan'  => $request->keterangan,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.resort.index')
            ->with('success', 'Resort "' . $request->nama_resort . '" berhasil ditambahkan.');
    }

    public function edit(Resort $resort)
    {
        return view('admin.resort.edit', compact('resort'));
    }

    public function update(Request $request, Resort $resort)
    {
        $validator = Validator::make($request->all(), [
            'nama_resort' => 'required|string|max:100',
            'kode_resort' => 'required|string|max:20|unique:resorts,kode_resort,' . $resort->id,
            'wilayah'     => 'nullable|string|max:100',
            'keterangan'  => 'nullable|string|max:500',
            'is_active'   => 'nullable|boolean',
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        $resort->update([
            'nama_resort' => $request->nama_resort,
            'kode_resort' => strtoupper($request->kode_resort),
            'wilayah'     => $request->wilayah,
            'keterangan'  => $request->keterangan,
            'is_active'   => $request->boolean('is_active', true),
        ]);

        return redirect()->route('admin.resort.index')
            ->with('success', 'Resort berhasil diperbarui.');
    }

    public function destroy(Resort $resort)
    {
        if ($resort->anggotas()->count() > 0) {
            return redirect()->back()
                ->with('error', 'Resort tidak dapat dihapus karena masih memiliki ' . $resort->anggotas()->count() . ' anggota.');
        }

        $nama = $resort->nama_resort;
        $resort->delete();

        return redirect()->route('admin.resort.index')
            ->with('success', 'Resort "' . $nama . '" berhasil dihapus.');
    }

    /**
     * API: ambil daftar resort aktif (untuk dropdown AJAX jika diperlukan)
     */
    public function listAktif()
    {
        $resorts = Resort::where('is_active', true)
            ->orderBy('nama_resort')
            ->get(['id', 'nama_resort', 'kode_resort', 'wilayah']);

        return response()->json($resorts);
    }
}