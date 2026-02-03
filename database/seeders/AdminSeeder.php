<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Admin',
            'email' => 'admin@pkl.test',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
        ]);

        echo "Admin berhasil dibuat\n";
    }
}
