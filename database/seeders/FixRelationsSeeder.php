<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Jurusan;
use Illuminate\Support\Facades\DB;

class FixRelationsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // 1. Kosongkan tabel pivot untuk memastikan tidak ada data lama yang korup
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('guru_mapel')->truncate();
        DB::table('jurusan_mapel')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. Ambil semua data yang ada
        $gurus = Guru::all();
        $mapels = Mapel::all();
        $jurusans = Jurusan::all();

        // Pastikan ada data untuk dijalankan
        if ($gurus->isEmpty() || $mapels->isEmpty() || $jurusans->isEmpty()) {
            $this->command->info('Tidak ada data guru, mapel, atau jurusan untuk diproses.');
            return;
        }

        // 3. Buat relasi Guru -> Mapel
        // Setiap guru akan mengajar 1 atau 2 mapel secara acak
        foreach ($gurus as $guru) {
            try {
                $randomMapels = $mapels->random(min(2, $mapels->count()))->pluck('id');
                $guru->mapels()->sync($randomMapels);
            } catch (\Exception $e) {
                $this->command->error("Gagal merelasikan guru {$guru->id}: " . $e->getMessage());
            }
        }

        // 4. Buat relasi Mapel -> Jurusan
        // Setiap mapel akan ada di 1 atau 2 jurusan secara acak
        foreach ($mapels as $mapel) {
            try {
                $randomJurusans = $jurusans->random(min(2, $jurusans->count()))->pluck('id');
                $mapel->jurusans()->sync($randomJurusans);
            } catch (\Exception $e) {
                $this->command->error("Gagal merelasikan mapel {$mapel->id}: " . $e->getMessage());
            }
        }
        
        $this->command->info('Relasi Guru-Mapel dan Mapel-Jurusan berhasil diperbaiki.');
    }
}
