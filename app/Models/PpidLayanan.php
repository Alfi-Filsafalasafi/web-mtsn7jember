<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PpidLayanan extends Model
{
    use HasFactory;

    /**
     * Daftar kategori layanan (dipakai di form admin & filter halaman publik).
     */
    public const KATEGORI = [
        'Siswa'            => 'Siswa',
        'Pegawai'          => 'Pegawai',
        'Informasi Publik' => 'Informasi Publik',
        'Umum'             => 'Umum',
    ];

    protected $fillable = [
        'name',
        'kategori',
        'hari',
        'jam_buka',
        'jam_tutup',
        'biaya',
        'keterangan',
        'sort_order',
    ];

    protected $casts = [
        'sort_order' => 'integer',
    ];

    /**
     * Jam layanan dalam format "08:00 - 15:00" (tanpa detik).
     * Kalau salah satu jam kosong, dikembalikan "-".
     */
    public function getJamLayananAttribute(): string
    {
        if (! $this->jam_buka || ! $this->jam_tutup) {
            return '-';
        }

        return substr($this->jam_buka, 0, 5) . ' - ' . substr($this->jam_tutup, 0, 5);
    }
}