<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lowongan_pkl', function (Blueprint $table) {
            $table->id();
            $table->foreignId('dudi_id')->constrained('users')->onDelete('cascade');
            $table->string('posisi');
            $table->text('deskripsi')->nullable();
            $table->integer('kuota')->default(1);
            $table->json('jurusan_dibutuhkan')->nullable();
            $table->json('skill_dibutuhkan')->nullable();
            $table->enum('status', ['aktif', 'penuh', 'ditutup'])->default('aktif');
            $table->date('tanggal_buka')->nullable();
            $table->date('tanggal_tutup')->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lowongan_pkl');
    }
};