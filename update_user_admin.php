<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;

$email = 'admin@pkl.com';
$password = 'admin123';

echo "========================================\n";
echo "UPDATE USER ADMIN\n";
echo "========================================\n\n";

$user = User::where('email', $email)->first();

if (!$user) {
    echo "Membuat user admin baru...\n";
    $user = User::create([
        'name' => 'Admin PKL',
        'email' => $email,
        'password' => Hash::make($password),
        'role' => 'admin',
    ]);
    echo "✓ User admin berhasil dibuat!\n\n";
} else {
    echo "User admin ditemukan, mengupdate password dan role...\n";
    $user->password = Hash::make($password);
    $user->role = 'admin';
    $user->name = 'Admin PKL';
    $user->save();
    echo "✓ User admin berhasil diupdate!\n\n";
}

echo "========================================\n";
echo "INFORMASI LOGIN ADMIN\n";
echo "========================================\n";
echo "Email: $email\n";
echo "Password: $password\n";
echo "Role: admin\n";
echo "========================================\n";
echo "\nSekarang Anda bisa login dengan informasi di atas!\n";

