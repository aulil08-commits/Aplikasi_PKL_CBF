<?php

/**
 * Script untuk membuat user baru dengan password yang diketahui
 * 
 * Cara menggunakan:
 * 1. Buka terminal/command prompt
 * 2. Jalankan: php create_user.php
 * 3. Masukkan informasi yang diminta
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "=== Script Membuat User Baru ===\n\n";

// Input data
echo "Masukkan nama: ";
$name = trim(fgets(STDIN));

echo "Masukkan email: ";
$email = trim(fgets(STDIN));

echo "Masukkan password: ";
$password = trim(fgets(STDIN));

echo "Masukkan role (siswa/guru/admin): ";
$role = trim(fgets(STDIN));

// Validasi role
if (!in_array($role, ['siswa', 'guru', 'admin', 'dudi'])) {
    echo "Error: Role harus salah satu dari: siswa, guru, admin, dudi\n";
    exit(1);
}

// Cek apakah email sudah ada
$existingUser = User::where('email', $email)->first();
if ($existingUser) {
    echo "Error: Email sudah terdaftar!\n";
    exit(1);
}

// Buat user baru
try {
    $user = User::create([
        'name' => $name,
        'email' => $email,
        'password' => Hash::make($password),
        'role' => $role,
    ]);

    echo "\n=== User berhasil dibuat! ===\n";
    echo "ID: {$user->id}\n";
    echo "Nama: {$user->name}\n";
    echo "Email: {$user->email}\n";
    echo "Role: {$user->role}\n";
    echo "\nAnda sekarang bisa login dengan:\n";
    echo "Email: {$email}\n";
    echo "Password: (password yang Anda masukkan)\n";
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    exit(1);
}

