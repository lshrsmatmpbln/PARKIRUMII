<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Parkir',
            'email' => 'admin@parkir.com',
            'password' => Hash::make('password'),
            'role' => 'admin'
        ]);

        User::create([
            'name' => 'Petugas Parkir',
            'email' => 'petugas@parkir.com',
            'password' => Hash::make('password'),
            'role' => 'petugas'
        ]);
    }
}