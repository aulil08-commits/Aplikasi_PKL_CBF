<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $table = 'jurusan';
    protected $fillable = ['kode', 'nama', 'deskripsi', 'aktif'];
    
    public $timestamps = true;
}

