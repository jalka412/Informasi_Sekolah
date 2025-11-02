<?php

namespace Database\Seeders;

use App\Models\Guru;
use Illuminate\Database\Seeder;

class PlaceholderGuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Guru ini digunakan sebagai Wali Kelas default jika guru lain dihapus
        Guru::create([
            'nama' => 'WALI KELAS PLACHOLDER',
            'nip' => 'GURU-PLACEHOLDER',
            'no_telp' => '0000',
            'alamat' => 'Alamat Sekolah',
            // 'mapel_id' DIHAPUS
        ]);
    }
}
