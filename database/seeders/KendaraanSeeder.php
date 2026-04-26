<?php

namespace Database\Seeders;

use App\Models\Kendaraan;
use Illuminate\Database\Seeder;

class KendaraanSeeder extends Seeder
{
    public function run(): void
    {
        Kendaraan::create([
            'nopol' => 'BK 1234 AB',
            'jenis_kendaraan' => 'mobil',
            'merk' => 'Toyota Avanza',
            'warna' => 'Hitam',
            'user_id' => 1
        ]);

        Kendaraan::create([
            'nopol' => 'BK 5678 CD',
            'jenis_kendaraan' => 'motor',
            'merk' => 'Honda Beat',
            'warna' => 'Merah',
            'user_id' => 2
        ]);
    }
}