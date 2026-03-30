<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        if (!User::where('email', 'admin@test.com')->exists()) {
            User::create([
                'name' => 'Administrator',
                'username' => 'admin',
                'email' => 'admin@test.com',
                'password' => Hash::make('password'),
                'role' => 'admin'
            ]);
        }

        // Cek apakah anggota sudah ada
        if (!User::where('email', 'anggota@test.com')->exists()) {
            User::create([
                'name' => 'Anggota Test',
                'username' => 'anggota',
                'email' => 'anggota@test.com',
                'password' => Hash::make('password'),
                'role' => 'anggota'
            ]);
        }

        $this->command->info('User berhasil dibuat!');
    }
}