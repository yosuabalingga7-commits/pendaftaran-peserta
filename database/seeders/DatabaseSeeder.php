<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Administrator
        User::create([
            'name' => 'Administrator Yayasan',
            'username' => 'AdminLP3TKP',
            'password' => Hash::make('Yayasan@2026!'),
            'role' => 'admin', // TAMBAHAN
        ]);

        // Akun Pimpinan (Kaka Jose)
        User::create([
            'name' => 'Kaka Jose',
            'username' => 'PimpinanLP3TKP',
            'password' => Hash::make('Pimpinan@2026!'),
            'role' => 'pimpinan', // TAMBAHAN
        ]);
    }
}