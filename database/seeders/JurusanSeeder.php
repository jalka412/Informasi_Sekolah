<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use Illuminate\Database\Seeder;

class JurusanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        Jurusan::create([
            'nama_jurusan' => 'TJKT' // Teknik Jaringan Komputer dan Telekomunikasi
        ]);
        Jurusan::create([
            'nama_jurusan' => 'TSM' // Teknik Sepeda Motor
        ]);
        Jurusan::create([
            'nama_jurusan' => 'DKV' // Desain Komunikasi Visual
        ]);
        Jurusan::create([
            'nama_jurusan' => 'TEI' // Teknik Elektronika Industri
        ]);
        Jurusan::create([
            'nama_jurusan' => 'TITL' // Teknik Instalasi Tenaga Listrik
        ]);
    }
}
