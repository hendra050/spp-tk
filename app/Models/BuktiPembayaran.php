<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BuktiPembayaran extends Model
{
    use HasFactory;

    protected $table = 'bukti_pembayaran';
    
    protected $fillable = [
        'id_siswa',
        'jenis', // tambahkan ini
        'kelas',
        'bulan',
        'tahun',
        'keterangan',
        'bukti_pembayaran',
        'status'
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relasi ke model Siswa
     */
    public function siswa()
    {
        return $this->belongsTo(Siswa::class, 'id_siswa');
    }

    /**
     * Scope untuk filter berdasarkan jenis
     */
    public function scopeJenis($query, $jenis)
    {
        if ($jenis) {
            return $query->where('jenis', $jenis);
        }
        return $query;
    }

    /**
     * Get label untuk jenis pembayaran
     */
    public function getJenisLabelAttribute()
    {
        return [
            'spp' => 'SPP',
            'daftar_ulang' => 'Daftar Ulang'
        ][$this->jenis] ?? $this->jenis;
    }
}