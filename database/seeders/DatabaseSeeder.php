<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Mapel;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     *
     * @return void
     */
    public function run()
    {
        // 1. Jalankan Seeder dasar
        // Urutan ini WAJIB benar untuk menghindari error foreign key
        $this->call([
            UserSeeder::class,
            JurusanSeeder::class,      // Buat Jurusan (TJKT, TSM, dll)
            MapelSeeder::class,        // Buat Mapel (Matematika, B. Indo, dll)
            PlaceholderGuruSeeder::class, // Buat 1 guru placeholder
            GuruSeeder::class,         // Buat guru-guru utama
            KelasSeeder::class,        // Buat kelas (membutuhkan Jurusan & Guru)
            SiswaSeeder::class,        // Buat siswa (membutuhkan Kelas)
            PengaturanSeeder::class,
        ]);

        // 2. LOGIKA BARU: Hubungkan Relasi Many-to-Many
        
        // --- Hubungkan Mapel ke Jurusan ---
        $this->linkMapelToJurusan();
        
        // --- Hubungkan Guru ke Mapel ---
        $this->linkGuruToMapel();
    }

    /**
     * Menghubungkan Mapel umum dan produktif ke Jurusan
     */
    private function linkMapelToJurusan()
    {
        // Ambil semua jurusan
        $allJurusans = Jurusan::all();
        $tjkt = Jurusan::where('nama_jurusan', 'TJKT')->first();
        $tsm = Jurusan::where('nama_jurusan', 'TSM')->first();
        $dkv = Jurusan::where('nama_jurusan', 'DKV')->first();
        $tei = Jurusan::where('nama_jurusan', 'TEI')->first();
        $titl = Jurusan::where('nama_jurusan', 'TITL')->first();

        // Ambil Mapel Umum
        $commonMapels = Mapel::whereIn('nama_mapel', [
            'PABP', 'Pendidikan Kewarganegaraan', 'Bahasa Indonesia', 'PJOK',
            'Sejarah Indonesia', 'Seni Budaya', 'Bahasa Inggris', 'Matematika', 'IPAS', 'Informatika'
        ])->get();

        // Hubungkan semua mapel umum ke SEMUA jurusan
        if ($allJurusans->isNotEmpty()) {
            foreach ($commonMapels as $mapel) {
                $mapel->jurusans()->sync($allJurusans->pluck('id'));
            }
        }
        
        // Hubungkan Mapel Produktif ke Jurusan spesifik
        if ($tjkt) Mapel::where('nama_mapel', 'Produktif TJKT')->first()?->jurusans()->sync([$tjkt->id]);
        if ($tsm) Mapel::where('nama_mapel', 'Produktif TSM')->first()?->jurusans()->sync([$tsm->id]);
        if ($dkv) Mapel::where('nama_mapel', 'Produktif DKV')->first()?->jurusans()->sync([$dkv->id]);
        if ($tei) Mapel::where('nama_mapel', 'Produktif TEI')->first()?->jurusans()->sync([$tei->id]);
        if ($titl) Mapel::where('nama_mapel', 'Produktif TITL')->first()?->jurusans()->sync([$titl->id]);
    }

    /**
     * Menghubungkan Guru (dari GuruSeeder) ke Mapel
     */
    private function linkGuruToMapel()
    {
        // Ambil mapel (pastikan namanya sama dengan di MapelSeeder)
        $mapelMTK = Mapel::where('nama_mapel', 'Matematika')->first();
        $mapelBIndo = Mapel::where('nama_mapel', 'Bahasa Indonesia')->first();
        
        // Ambil guru (pastikan NIP sama dengan di GuruSeeder/UserSeeder)
        $guru1 = Guru::where('nip', '1234567890')->first();
        $guru2 = Guru::where('nip', '0987654321')->first(); // Contoh guru kedua

        // Hubungkan
        if ($guru1 && $mapelMTK) {
            $guru1->mapels()->sync([$mapelMTK->id]);
        }
        if ($guru2 && $mapelBIndo) {
            $guru2->mapels()->sync([$mapelBIndo->id]);
        }
    }
}
