<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Siswa extends Model
{
    protected $table = 'siswa';
    protected $primaryKey = 'id';
    protected $fillable = [
        'nisn', 
        'nama', 
        'password', 
        'id_kelas', 
        'id_spp',
        'alamat', 
        'nomor_telp', 
        'id_infaq_gedung', 
        // 'inklusi', 
        // 'id_inklusi', 
        'potongan_spp' 
    ];

    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'id_kelas');
    }

    public function infaqGedung()
    {
        return $this->belongsTo(InfaqGedung::class, 'id_infaq_gedung');
    }

    public function pembayaran()
    {
        return $this->hasMany(Pembayaran::class, 'id_siswa');
    }

    public function angsuranInfaq()
    {
        return $this->hasMany(AngsuranInfaq::class, 'id_siswa');
    }

        public function buktiPembayaran()
    {
        return $this->hasMany(BuktiPembayaran::class, 'id_siswa');
    }

    public function spp()
    {
        return $this->belongsTo(Spp::class, 'id_spp');
    }

    public function tabungan()
    {
        return $this->hasMany(Tabungan::class, 'id_siswa');
    }

    public function kegiatan()
    {
        return $this->belongsToMany(Kegiatan::class, 'kegiatan_siswa', 'siswa_id', 'kegiatan_id')
                    ->withPivot('ikut', 'status_bayar')
                    ->withTimestamps();
    }

    public function kegiatanSiswa()
    {
        return $this->hasMany(SiswaKegiatan::class, 'siswa_id');
    }

    // Relasi many-to-many dengan kegiatan_tahunan
    public function kegiatanTahunan()
    {
        return $this->belongsToMany(
            KegiatanTahunan::class, 
            'kegiatan_siswa',
            'siswa_id',
            'kegiatan_tahunan_id' 
        )->withTimestamps();
    }

    public function paketInklusi()
    {
        return $this->belongsTo(Inklusi::class, 'id_inklusi');
    }
    
}