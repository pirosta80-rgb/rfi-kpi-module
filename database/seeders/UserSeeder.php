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
            'name' => 'Admin Utama',
            'email' => 'admin@rfi.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Produksi 1',
            'email' => 'produksi@rfi.com',
            'password' => Hash::make('password'),
            'role' => 'produksi',
        ]);

        User::create([
            'name' => 'QC Inspektur',
            'email' => 'qc@rfi.com',
            'password' => Hash::make('password'),
            'role' => 'qc',
        ]);

        User::create([
            'name' => 'Produksi 2',
            'email' => 'produksi2@rfi.com',
            'password' => Hash::make('password'),
            'role' => 'produksi',
        ]);
    }
}
