<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Petugas;
use Illuminate\Support\Facades\Hash;

class PetugasSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Administrator
        Petugas::create([
            'nama_petugas' => 'Admin Utama',
            'username' => 'admin',
            'password' => Hash::make('password123'),
            'id_level' => 1, // ID untuk administrator
        ]);

        // Akun Petugas
        Petugas::create([
            'nama_petugas' => 'Staff Lelang',
            'username' => 'petugas',
            'password' => Hash::make('password123'),
            'id_level' => 2, // ID untuk petugas
        ]);
    }
}