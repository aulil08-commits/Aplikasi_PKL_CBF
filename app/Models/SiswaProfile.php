<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaProfile extends Model
{
    protected $table = 'siswa_profiles';

    // PK = user_id (SESUAI KEPUTUSAN)
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'user_id',
        'nama_lengkap',
        'nis',
        'nisn',
        'jurusan',
        'kelas',
        'alamat',
        'no_telepon',
        'lokasi_lat',
        'lokasi_lng',
        'skills',
        'minat',
        'portofolio_file',
        'foto',
    ];

    protected $casts = [
        'skills' => 'array',
        'minat'  => 'array',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
