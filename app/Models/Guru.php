<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    /**
     * PERBAIKAN:
     * 1. Hapus 'mapel_id'
     * 2. Tambahkan semua kolom kepegawaian baru yang kita migrasikan
     */
    protected $fillable = [
        'nip', 
        'nama', 
        'no_telp', 
        'alamat', 
        'foto',
        'user_id', // Pastikan user_id juga ada di sini
        // Kolom Kepegawaian Baru
        'jenis_kelamin',
        'tempat_lahir',
        'tgl_lahir',
        'agama',
        'nik',
        'nuptk',
        'npwp',
        'status_kepegawaian',
        'jabatan',
        'golongan',
        'tugas_tambahan',
        'pendidikan_terakhir',
    ];

    /**
     * PERBAIKAN:
     * Ganti relasi 'mapel()' (singular, belongsTo)
     * menjadi 'mapels()' (plural, belongsToMany)
     */
    public function mapels() 
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id');
    }

    /**
     * Relasi ke User (opsional tapi bagus untuk dimiliki)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}