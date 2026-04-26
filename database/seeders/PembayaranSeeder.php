<?php

namespace Database\Seeders;

use App\Models\Pembayaran;
use Illuminate\Database\Seeder;

class PembayaranSeeder extends Seeder
{
    public function run(): void
    {
        Pembayaran::create([
            'jenis_kendaraan' => 'motor',
            'tarif_per_jam' => 2000,
            'denda_per_jam' => 1000
        ]);

        Pembayaran::create([
            'jenis_kendaraan' => 'mobil',
            'tarif_per_jam' => 5000,
            'denda_per_jam' => 2000
        ]);
    }
}