<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KegiatanTahunan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan_tahunan';

    protected $fillable = [
        'nama_kegiatan',
        'nominal',
        'keterangan'
    ];

    // Relasi many-to-many dengan siswa melalui tabel pivot kegiatan_siswa
    public function siswa()
    {
        return $this->belongsToMany(
            Siswa::class,
            'kegiatan_siswa', // nama tabel pivot
            'kegiatan_tahunan_id', // foreign key di tabel pivot untuk kegiatan
            'siswa_id' // foreign key di tabel pivot untuk siswa
        )->withTimestamps();
    }

    // Relasi ke tabel kegiatan_siswa
    public function siswaKegiatan()
    {
        return $this->hasMany(SiswaKegiatan::class, 'kegiatan_tahunan_id');
    }
}