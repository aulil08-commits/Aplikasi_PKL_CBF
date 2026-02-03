<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PengajuanPkl extends Model
{
    protected $table = 'pengajuan_pkl';
    protected $guarded = ['id'];

    public function siswa()
    {
        return $this->belongsTo(\App\Models\User::class, 'siswa_id', 'id');
    }

    public function dudi()
    {
        return $this->belongsTo(\App\Models\User::class, 'dudi_id', 'id');
    }

    public function lowongan()
    {
        return $this->belongsTo(\App\Models\LowonganPkl::class, 'lowongan_id', 'id');
    }
}
