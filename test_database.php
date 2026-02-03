<?php

/**
 * Script untuk test koneksi database
 * Jalankan: php test_database.php
 */

require __DIR__.'/vendor/autoload.php';

$app = require_once __DIR__.'/bootstrap/app.php';
$app->make('Illuminate\Contracts\Console\Kernel')->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

echo "========================================\n";
echo "TEST KONEKSI DATABASE\n";
echo "========================================\n\n";

try {
    // Test koneksi database
    DB::connection()->getPdo();
    echo "✓ Koneksi database BERHASIL!\n\n";
    
    // Tampilkan informasi koneksi
    $config = config('database.connections.mysql');
    echo "Informasi Koneksi:\n";
    echo "  - Host: " . $config['host'] . "\n";
    echo "  - Port: " . $config['port'] . "\n";
    echo "  - Database: " . $config['database'] . "\n";
    echo "  - Username: " . $config['username'] . "\n";
    echo "  - Driver: " . $config['driver'] . "\n\n";
    
    // Test apakah database ada
    $databaseName = $config['database'];
    $databases = DB::select("SHOW DATABASES LIKE '$databaseName'");
    
    if (count($databases) > 0) {
        echo "✓ Database '$databaseName' ditemukan!\n\n";
        
        // Cek tabel yang ada
        $tables = DB::select('SHOW TABLES');
        $tableName = 'Tables_in_' . $databaseName;
        
        if (count($tables) > 0) {
            echo "Tabel yang ada di database:\n";
            foreach ($tables as $table) {
                echo "  - " . $table->$tableName . "\n";
            }
            echo "\n";
            
            // Cek apakah tabel users ada
            if (Schema::hasTable('users')) {
                $userCount = DB::table('users')->count();
                echo "✓ Tabel 'users' ditemukan dengan $userCount user(s)\n";
            } else {
                echo "✗ Tabel 'users' BELUM ada. Jalankan: php artisan migrate\n";
            }
        } else {
            echo "✗ Database kosong. Jalankan: php artisan migrate\n";
        }
    } else {
        echo "✗ Database '$databaseName' TIDAK ditemukan!\n";
        echo "  Buat database terlebih dahulu di MySQL/phpMyAdmin\n";
    }
    
} catch (\Exception $e) {
    echo "✗ Koneksi database GAGAL!\n\n";
    echo "Error: " . $e->getMessage() . "\n\n";
    echo "Periksa konfigurasi di file .env:\n";
    echo "  - DB_CONNECTION=mysql\n";
    echo "  - DB_HOST=127.0.0.1\n";
    echo "  - DB_PORT=3306\n";
    echo "  - DB_DATABASE=nama_database\n";
    echo "  - DB_USERNAME=username\n";
    echo "  - DB_PASSWORD=password\n";
}

echo "\n========================================\n";

