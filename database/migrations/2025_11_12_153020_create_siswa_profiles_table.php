<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('siswa_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_lengkap');
            $table->string('nis')->unique()->nullable();
            $table->string('jurusan');
            $table->string('kelas')->nullable();
            $table->text('alamat')->nullable();
            $table->string('no_telepon')->nullable();
            $table->json('skills')->nullable();
            $table->json('minat')->nullable();
            $table->string('foto_profil')->nullable();
            $table->primary('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('siswa_profiles');
    }
};