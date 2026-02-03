<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'password', 'plain_password', 'role'];

    protected $hidden = ['password', 'remember_token'];


    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public function lowongan()
    {
        return $this->hasMany(LowonganPkl::class, 'dudi_id');
    }

    public function pengajuanMasuk()
    {
        return $this->hasMany(\App\Models\PengajuanPkl::class, 'dudi_id', 'id');
    }

    
    public function dudiProfile()
    {
        return $this->hasOne(\App\Models\DudiProfile::class, 'user_id', 'id');
    }

    public function siswaProfile()
    {
        return $this->hasOne(\App\Models\SiswaProfile::class, 'user_id', 'id');
    }
}