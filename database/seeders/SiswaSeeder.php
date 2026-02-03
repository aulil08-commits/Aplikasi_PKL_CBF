<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat user siswa dengan password yang jelas
        User::updateOrCreate(
            ['email' => 'siswa@pkl.com'],
            [
                'name' => 'Siswa PKL',
                'password' => Hash::make('siswa123'),
                'role' => 'siswa',
                'email_verified_at' => now(),
            ]
        );

        echo "User siswa berhasil dibuat!\n";
        echo "Email: siswa@pkl.com\n";
        echo "Password: siswa123\n";
        echo "Role: siswa\n";
    }
}

