<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'nama' => 'Admin Panitia Pemilu',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        User::create([
            'nama' => 'Dr. Hendra (Penilai)',
            'username' => 'penilai',
            'password' => Hash::make('penilai123'),
            'role' => 'penilai',
        ]);
    }
}