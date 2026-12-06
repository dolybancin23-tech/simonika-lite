<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Lurah 
        User::create([
            'name' => 'Lurah Hargomulyo',
            'email' => 'lurah@hargomulyo.go.id',
            'password' => Hash::make('password123'),
            'role' => 'lurah',
            'jabatan' => 'Lurah',
        ]);

        // Akun Pamong 1
        User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@hargomulyo.go.id',
            'password' => Hash::make('password123'),
            'role' => 'pamong',
            'jabatan' => 'Kasi Pemerintahan',
        ]);

        User::create([
            'name' => 'Siti Rahmawati',
            'email' => 'siti@hargomulyo.go.id',
            'password' => Hash::make('password123'),
            'role' => 'pamong',
            'jabatan' => 'Kaur Keuangan',
        ]);

        User::create([
            'name' => 'Eko Prasetyo',
            'email' => 'eko@hargomulyo.go.id',
            'password' => Hash::make('password123'),
            'role' => 'pamong',
            'jabatan' => 'Kasi Pemerintahan',
        ]);

        
        User::create([
            'name' => 'Dewi Lestari',
            'email' => 'dewi@hargomulyo.go.id',
            'password' => Hash::make('password123'),
            'role' => 'pamong',
            'jabatan' => 'Kasi Kesejahteraan',
        ]);
    }
}