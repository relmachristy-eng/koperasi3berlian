<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class ProfileController extends Controller
{
    /**
     * Show the form for editing the profile.
     */
    public function edit()
    {
        $user = Auth::user();
        $anggota = $user->anggota; // bisa null jika admin

        return view('profile.edit', compact('user', 'anggota'));
    }

    /**
     * Update the profile information.
     */
    public function update(Request $request)
    {
        $user = Auth::user();
        $anggota = $user->anggota; // bisa null jika admin

        // Susun rules validasi secara dinamis
        $rules = [
            'name'     => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'email'    => 'required|string|email|max:255|unique:users,email,' . $user->id,
        ];

        // Tambah validasi field anggota hanya jika user punya data anggota
        if ($anggota) {
            $rules['nik']    = 'required|string|unique:anggotas,nik,' . $anggota->id;
            $rules['alamat'] = 'required|string';
            $rules['no_hp']  = 'required|string|max:15';
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        // Update data user
        $user->update([
            'name'     => $request->name,
            'username' => $request->username,
            'email'    => $request->email,
        ]);

        // Update data anggota hanya jika ada
        if ($anggota) {
            $anggota->update([
                'nik'    => $request->nik,
                'alamat' => $request->alamat,
                'no_hp'  => $request->no_hp,
            ]);
        }

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    /**
     * Update the password.
     */
    public function password(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'current_password' => 'required|current_password',
            'new_password'     => 'required|string|min:8|confirmed',
        ]);

        if ($validator->fails()) {
            return redirect()->back()
                ->withErrors($validator)
                ->withInput();
        }

        $user = Auth::user();
        $user->update([
            'password' => Hash::make($request->new_password)
        ]);

        return redirect()->back()->with('success', 'Password berhasil diperbarui.');
    }
}