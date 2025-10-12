<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class PengumumanSekolah extends Model
{
    use HasFactory;

    protected $fillable = [
        'siswa_id',
        'status_lanjutan',
        'nama_institusi',
        'keterangan',
        'tahun_kelulusan', // Pastikan baris ini ada
    ];

    public function siswa()
    {
        return $this->belongsTo(Siswa::class);
    }
}
