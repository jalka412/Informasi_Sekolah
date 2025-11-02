<?php

namespace Database\Seeders;

use App\Models\Guru;
use App\Models\User;
use Illuminate\Database\Seeder;

class GuruSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Ambil user 'guru' yang dibuat di UserSeeder
        $user1 = User::where('nip', '1234567890')->first();
        if ($user1) {
            Guru::create([
                'user_id' => $user1->id,
                'nama' => 'Guru Matematika',
                'nip' => '1234567890',
                'no_telp' => '081234567890',
                'alamat' => 'Jl. Guru 1',
                // 'mapel_id' DIHAPUS
            ]);
        }

        // Contoh guru kedua
        $user2 = User::where('nip', '0987654321')->first();
        if ($user2) {
            Guru::create([
                'user_id' => $user2->id,
                'nama' => 'Guru Bahasa Indonesia',
                'nip' => '0987654321',
                'no_telp' => '089876543210',
                'alamat' => 'Jl. Guru 2',
                // 'mapel_id' DIHAPUS
            ]);
        }
    }
}
