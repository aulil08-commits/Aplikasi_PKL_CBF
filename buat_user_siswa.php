<?php

/**
 * Script untuk membuat user siswa dengan cepat
 * Jalankan: php buat_user_siswa.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "========================================\n";
echo "MEMBUAT USER SISWA\n";
echo "========================================\n\n";

try {
    $user = User::updateOrCreate(
        ['email' => 'siswa@pkl.com'],
        [
            'name' => 'Siswa PKL',
            'password' => Hash::make('siswa123'),
            'role' => 'siswa',
            'email_verified_at' => now(),
        ]
    );

    echo "✓ User berhasil dibuat/diupdate!\n\n";
    echo "========================================\n";
    echo "INFORMASI LOGIN\n";
    echo "========================================\n";
    echo "Email/Username: siswa@pkl.com\n";
    echo "Password: siswa123\n";
    echo "Role: siswa\n";
    echo "========================================\n\n";
    echo "Sekarang Anda bisa login dengan informasi di atas!\n";
    
} catch (\Exception $e) {
    echo "✗ Error: " . $e->getMessage() . "\n";
    exit(1);
}

