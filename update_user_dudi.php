<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'dudi4@example.com';
$password = '123456@info-pkl';

echo "========================================\n";
echo "UPDATE USER DUDI\n";
echo "========================================\n\n";

$user = User::where('email', $email)->first();

if (!$user) {
    echo "Membuat user baru...\n";
    $user = User::create([
        'name' => 'DUDI 4',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'dudi',
    ]);
    echo "✓ User berhasil dibuat!\n\n";
} else {
    echo "User ditemukan, mengupdate password dan role...\n";
    $user->password = Hash::make($password);
    $user->role = 'dudi';
    $user->save();
    echo "✓ User berhasil diupdate!\n\n";
}

echo "========================================\n";
echo "INFORMASI LOGIN\n";
echo "========================================\n";
echo "Email: $email\n";
echo "Password: $password\n";
echo "Role: dudi\n";
echo "========================================\n";
echo "\nSekarang Anda bisa login dengan informasi di atas!\n";

