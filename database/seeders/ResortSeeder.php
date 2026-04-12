<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Resort;

class ResortSeeder extends Seeder
{
    public function run(): void
    {
        $resorts = [
            ['nama_resort' => 'Resort Pusat',    'kode_resort' => 'RST-001', 'wilayah' => 'Tomi',   'is_active' => true],
            ['nama_resort' => 'Resort Utara',    'kode_resort' => 'RST-002', 'wilayah' => 'Sahendra',   'is_active' => true],
            ['nama_resort' => 'Resort Selatan',  'kode_resort' => 'RST-003', 'wilayah' => 'Vilyo', 'is_active' => true],
            ['nama_resort' => 'Resort Timur',    'kode_resort' => 'RST-004', 'wilayah' => 'Timotius',   'is_active' => true],
            ['nama_resort' => 'Resort Barat',    'kode_resort' => 'RST-005', 'wilayah' => 'Yatsen',   'is_active' => true],
        ];

        foreach ($resorts as $resort) {
            Resort::firstOrCreate(['kode_resort' => $resort['kode_resort']], $resort);
        }
    }
}