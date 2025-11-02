<?php

namespace Database\Seeders;

use App\Models\Mapel;
use Illuminate\Database\Seeder;

class MapelSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Mapel Umum
        Mapel::create(['nama_mapel' => 'PABP']); // Pendidikan Agama & Budi Pekerti
        Mapel::create(['nama_mapel' => 'Pendidikan Kewarganegaraan']);
        Mapel::create(['nama_mapel' => 'Bahasa Indonesia']);
        Mapel::create(['nama_mapel' => 'PJOK']);
        Mapel::create(['nama_mapel' => 'Sejarah Indonesia']);
        Mapel::create(['nama_mapel' => 'Seni Budaya']);
        Mapel::create(['nama_mapel' => 'Bahasa Inggris']);
        Mapel::create(['nama_mapel' => 'Matematika']);
        Mapel::create(['nama_mapel' => 'IPAS']);
        Mapel::create(['nama_mapel' => 'Informatika']);

        // Mapel Produktif (Nama harus sesuai dengan yang dicari di DatabaseSeeder)
        Mapel::create(['nama_mapel' => 'Produktif TJKT']);
        Mapel::create(['nama_mapel' => 'Produktif TSM']);
        Mapel::create(['nama_mapel' => 'Produktif DKV']);
        Mapel::create(['nama_mapel' => 'Produktif TEI']);
        Mapel::create(['nama_mapel' => 'Produktif TITL']);
    }
}
