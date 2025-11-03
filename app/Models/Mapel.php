<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Mapel extends Model
{
    use HasFactory;

    protected $fillable = ['nama_mapel', 'jurusan_id'];

    public function jurusans() {
        // Sebuah Mapel bisa ada di BANYAK jurusan
        return $this->belongsToMany(Jurusan::class, 'jurusan_mapel');
    }

    public function gurus() {
        // Sebuah Mapel bisa diajar oleh BANYAK guru
        return $this->belongsToMany(Guru::class, 'guru_mapel');
    }
}
