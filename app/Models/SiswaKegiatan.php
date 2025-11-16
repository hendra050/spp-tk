<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SiswaKegiatan extends Model
{
    protected $table = 'kegiatan_siswa';
    
    protected $fillable = [
        'siswa_id', 
        'kegiatan_tahunan_id',
        'created_at',
        'updated_at'
    ];

    public function kegiatan()
    {
        return $this->belongsTo(KegiatanTahunan::class, 'kegiatan_tahunan_id');
    }

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }
}