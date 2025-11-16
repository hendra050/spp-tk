<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PembayaranKegiatan extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_kegiatan';

    protected $fillable = [
        'siswa_id',
        'kegiatan_tahunan_id',
        'jumlah_bayar',
        'tgl_bayar',
        'bulan', 
        'angsuran_ke',
        'is_lunas',
        'keterangan'
    ];

    protected $casts = [
        'tgl_bayar' => 'date',
        'is_lunas' => 'boolean',
        'jumlah_bayar' => 'integer'
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'siswa_id');
    }

    public function kegiatan()
    {
        return $this->belongsTo(KegiatanTahunan::class, 'kegiatan_tahunan_id');
    }
}