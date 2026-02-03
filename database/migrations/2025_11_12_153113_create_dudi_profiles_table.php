<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dudi_profiles', function (Blueprint $table) {
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('nama_perusahaan');
            $table->string('bidang_kerja')->default('-');
            $table->string('alamat')->default('-');
            $table->string('kontak')->default('-')->nullable();
            $table->text('deskripsi')->nullable();
            $table->json('kriteria_jurusan')->nullable();
            $table->json('kriteria_skill')->nullable();
            $table->json('tools')->nullable();
            $table->enum('status_verifikasi', ['pending', 'verified', 'rejected'])->default('pending');
            $table->timestamp('verified_at')->nullable();
            $table->string('logo')->nullable();
            $table->primary('user_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dudi_profiles');
    }
};