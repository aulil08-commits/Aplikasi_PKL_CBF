<?php
/**
 * Script untuk meng-hash semua password yang masih plain text di database
 * 
 * Cara menggunakan:
 * 1. Pastikan file .env sudah dikonfigurasi dengan benar
 * 2. Jalankan: php hash_all_passwords.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

echo "========================================\n";
echo "Script Hash Password\n";
echo "========================================\n\n";

// Ambil semua user
$users = User::all();

if ($users->isEmpty()) {
    echo "Tidak ada user ditemukan.\n";
    exit;
}

echo "Ditemukan {$users->count()} user.\n\n";

$updated = 0;
$skipped = 0;

foreach ($users as $user) {
    $password = $user->password;
    
    // Cek apakah password sudah di-hash
    // Password hash biasanya dimulai dengan $2y$ atau $2a$ (bcrypt)
    $isHashed = (strlen($password) >= 60 && 
                 (strpos($password, '$2y$') === 0 || 
                  strpos($password, '$2a$') === 0 ||
                  strpos($password, '$argon2') === 0));
    
    if ($isHashed) {
        echo "[SKIP] User ID {$user->id} ({$user->email}) - Password sudah di-hash\n";
        $skipped++;
        continue;
    }
    
    // Hash password yang masih plain text
    try {
        $hashedPassword = Hash::make($password);
        
        // Update password
        DB::table('users')
            ->where('id', $user->id)
            ->update(['password' => $hashedPassword]);
        
        echo "[OK] User ID {$user->id} ({$user->email}) - Password di-hash: {$password} → [HASHED]\n";
        $updated++;
    } catch (\Exception $e) {
        echo "[ERROR] User ID {$user->id} ({$user->email}) - Error: {$e->getMessage()}\n";
    }
}

echo "\n========================================\n";
echo "Selesai!\n";
echo "Total di-update: {$updated}\n";
echo "Total di-skip: {$skipped}\n";
echo "========================================\n";

