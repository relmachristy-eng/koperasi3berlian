<?php

namespace App\Imports;

use App\Models\User;
use App\Models\Anggota;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithValidation;
use Maatwebsite\Excel\Concerns\SkipsOnError;
use Maatwebsite\Excel\Concerns\SkipsErrors;

class AnggotaImport implements ToCollection, WithHeadingRow, WithValidation, SkipsOnError
{
    use SkipsErrors;
    
    protected $successCount = 0;
    protected $errorCount = 0;

    /**
    * @param Collection $rows
    */
    public function collection(Collection $rows)
    {
        DB::beginTransaction();
        
        try {
            foreach ($rows as $row) {
                // Create user
                $user = User::create([
                    'name' => $row['nama_lengkap'],
                    'username' => $row['username'],
                    'email' => $row['email'],
                    'password' => Hash::make($row['password']),
                    'role' => 'anggota',
                    'is_active' => true
                ]);

                // Create anggota
                Anggota::create([
                    'user_id' => $user->id,
                    'nik' => $row['nik'],
                    'tempat_lahir' => $row['tempat_lahir'] ?? null,
                    'tanggal_lahir' => $row['tanggal_lahir'] ?? null,
                    'jenis_kelamin' => $row['jenis_kelamin'] ?? null,
                    'alamat' => $row['alamat'],
                    'no_hp' => $row['no_hp'],
                    'pekerjaan' => $row['pekerjaan'] ?? null,
                    'tanggal_daftar' => now()
                ]);
                
                $this->successCount++;
            }
            
            DB::commit();
            
        } catch (\Exception $e) {
            DB::rollback();
            throw $e;
        }
    }

    /**
    * @return array
    */
    public function rules(): array
    {
        return [
            'nama_lengkap' => 'required|string|max:255',
            'username' => 'required|string|max:255|unique:users,username',
            'email' => 'required|string|email|max:255|unique:users,email',
            'password' => 'required|string|min:8',
            'nik' => 'required|string|max:20|unique:anggotas,nik',
            'alamat' => 'required|string',
            'no_hp' => 'required|string|max:15',
        ];
    }

    /**
    * @return array
    */
    public function customValidationMessages()
    {
        return [
            'nama_lengkap.required' => 'Nama lengkap harus diisi',
            'username.required' => 'Username harus diisi',
            'username.unique' => 'Username sudah terdaftar',
            'email.required' => 'Email harus diisi',
            'email.unique' => 'Email sudah terdaftar',
            'password.required' => 'Password harus diisi',
            'password.min' => 'Password minimal 8 karakter',
            'nik.required' => 'NIK harus diisi',
            'nik.unique' => 'NIK sudah terdaftar',
        ];
    }
    
    public function getSuccessCount()
    {
        return $this->successCount;
    }
    
    public function getErrorCount()
    {
        return $this->errorCount;
    }
}