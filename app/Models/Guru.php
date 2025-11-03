<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Guru extends Model
{
    use HasFactory;

    protected $fillable = [
        'nip', 
        'nama', 
        'no_telp', 
        'alamat', 
        'foto',
        'user_id',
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
     * Relasi Many-to-Many ke Mapel
     */
    public function mapels() 
    {
        return $this->belongsToMany(Mapel::class, 'guru_mapel', 'guru_id', 'mapel_id');
    }

    /**
     * Relasi ke User (opsional)
     */
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    /**
     * ✅ Relasi ke Kelas (satu guru bisa jadi wali satu kelas)
     */
    public function kelas()
    {
        return $this->hasOne(Kelas::class, 'guru_id', 'id');
    }
}
