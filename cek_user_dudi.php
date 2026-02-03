<?php

/**
 * Script untuk cek dan update user DUDI
 * Jalankan: php cek_user_dudi.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

echo "========================================\n";
echo "CEK USER DUDI\n";
echo "========================================\n\n";

$email = 'dudi4@example.com';
$password = '123456@info-pkl';

// Cek apakah user ada
$user = User::where('email', $email)->first();

if ($user) {
    echo "✓ User ditemukan!\n";
    echo "  - Email: {$user->email}\n";
    echo "  - Nama: {$user->name}\n";
    echo "  - Role: {$user->role}\n\n";
    
    // Test password
    if (Hash::check($password, $user->password)) {
        echo "✓ Password BENAR! Login akan berhasil.\n\n";
    } else {
        echo "✗ Password SALAH! Password di database tidak cocok.\n";
        echo "  Mengupdate password...\n\n";
        
        $user->password = Hash::make($password);
        $user->save();
        
        echo "✓ Password berhasil diupdate!\n";
        echo "  Sekarang login akan berhasil dengan password: $password\n\n";
    }
    
    // Pastikan role adalah dudi
    if ($user->role !== 'dudi') {
        echo "⚠ Role saat ini: {$user->role}\n";
        echo "  Mengubah role menjadi 'dudi'...\n\n";
        
        $user->role = 'dudi';
        $user->save();
        
        echo "✓ Role berhasil diubah menjadi 'dudi'!\n\n";
    } else {
        echo "✓ Role sudah benar: dudi\n\n";
    }
    
    echo "========================================\n";
    echo "INFORMASI LOGIN\n";
    echo "========================================\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "Role: dudi\n";
    echo "========================================\n";
    
} else {
    echo "✗ User TIDAK ditemukan!\n";
    echo "  Membuat user baru...\n\n";
    
    $user = User::create([
        'name' => 'DUDI 4',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'dudi',
    ]);
    
    echo "✓ User berhasil dibuat!\n\n";
    echo "========================================\n";
    echo "INFORMASI LOGIN\n";
    echo "========================================\n";
    echo "Email: $email\n";
    echo "Password: $password\n";
    echo "Role: dudi\n";
    echo "========================================\n";
}

