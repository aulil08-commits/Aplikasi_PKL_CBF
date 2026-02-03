<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DudiProfile extends Model
{
    protected $table = 'dudi_profiles';
    protected $primaryKey = 'user_id';
    public $incrementing = false;
    public $timestamps = false;

    protected $fillable = [
        'user_id','nama_perusahaan','bidang_kerja','bidang_pekerjaan','alamat','kontak',
        'deskripsi','logo','google_maps','lokasi_dudi','lokasi_lat','lokasi_lng',
        'kriteria_jurusan','kriteria_skill','tools','kriteria_tambahan',
        'status_verifikasi','verified_at','admin_id'
    ];

    protected $casts = [
        'kriteria_jurusan' => 'array',
        'kriteria_skill' => 'array',
        'tools' => 'array',
        'verified_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class,'user_id','id');
    }
}
