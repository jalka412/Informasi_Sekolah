<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;
    protected $table = 'jurusans';

    protected $fillable = [
        'nama_jurusan',
        'singkatan',
    ];

    public function mapels() {
        // Sebuah Jurusan memiliki BANYAK mapel
        return $this->belongsToMany(Mapel::class, 'jurusan_mapel');
    }

    public function kelas()
    {
        return $this->hasMany(Kelas::class);
    }
}
