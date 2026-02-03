<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;

class LowonganPkl extends Model
{
    protected $table = 'lowongan_pkl';
    
    // Menggunakan guarded empty agar semua field bisa mass-assignment (kecuali id)
    protected $guarded = ['id'];

    /*
    |--------------------------------------------------------------------------
    | CASTING FIELD
    |--------------------------------------------------------------------------
    */
    protected $casts = [
        'jurusan_dibutuhkan' => 'array',
        'skill_dibutuhkan'   => 'array',
        'tanggal_buka'       => 'date',
        'tanggal_tutup'      => 'date',
    ];

    /*
    |--------------------------------------------------------------------------
    | RELASI
    |--------------------------------------------------------------------------
    */
    public function dudi()
    {
        return $this->belongsTo(User::class, 'dudi_id', 'id')
            ->with('dudiProfile');
    }

    /*
    |--------------------------------------------------------------------------
    | ACCESSORS (Keamanan Data Array)
    |--------------------------------------------------------------------------
    */
    public function getJurusanDibutuhkanAttribute($value)
    {
        if (is_array($value)) return $value;
        return json_decode($value ?? '[]', true) ?: [];
    }

    public function getSkillDibutuhkanAttribute($value)
    {
        if (is_array($value)) return $value;
        return json_decode($value ?? '[]', true) ?: [];
    }
}