<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin Utama
        User::firstOrCreate(
            ['email' => 'admin@cafeorder.com'],
            [
                'name'            => 'Admin Sensasi Coffe',
                'password'        => Hash::make('admin123!'),
                'role'            => 'admin',
                'is_active'       => true,
                'approval_status' => 'approved',
                'approved_at'     => now(),
            ]
        );

        // Kasir Awal (sudah disetujui)
        User::firstOrCreate(
            ['email' => 'kasir@cafeorder.com'],
            [
                'name'            => 'Kasir 1',
                'password'        => Hash::make('kasir123!'),
                'role'            => 'kasir',
                'is_active'       => true,
                'approval_status' => 'approved',
                'approved_at'     => now(),
            ]
        );
    }
}
