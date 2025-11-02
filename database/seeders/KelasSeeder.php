<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use Illuminate\Database\Seeder;

class KelasSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil ID guru placeholder sebagai wali kelas default
        $waliKelas = Guru::where('nip', 'GURU-PLACEHOLDER')->first();
        if (!$waliKelas) {
            // Jika placeholder tidak ada, ambil guru pertama
            $waliKelas = Guru::first();
        }

        // Ambil Jurusan
        $tjkt = Jurusan::where('nama_jurusan', 'TJKT')->first();
        $tsm = Jurusan::where('nama_jurusan', 'TSM')->first();

        if ($waliKelas && $tjkt) {
            Kelas::create([
                'nama_kelas' => 'X TJKT 1',
                'jurusan_id' => $tjkt->id,
                'guru_id' => $waliKelas->id, // ID Wali Kelas
            ]);
        }
        
        if ($waliKelas && $tsm) {
            Kelas::create([
                'nama_kelas' => 'X TSM 1',
                'jurusan_id' => $tsm->id,
                'guru_id' => $waliKelas->id, // ID Wali Kelas
            ]);
        }
    }
}