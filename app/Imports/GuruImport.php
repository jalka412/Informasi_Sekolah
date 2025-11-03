<?php

namespace App\Imports;

use App\Models\Guru;
use App\Models\Mapel;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Log; // <-- PASTIKAN INI ADA

class GuruImport implements ToModel, WithHeadingRow
{
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */
    public function model(array $row)
    {
        // 1. Log data mentah
        Log::info('[GuruImport] Memproses baris: ' . json_encode($row));

        // 2. Validasi data dasar (sesuai header file)
        $namaMapel = trim($row['mapel_yang_diampu']);
        $nip = trim($row['nip']);
        $nama = trim($row['nama']);

        if (empty($nama) || empty($nip) || empty($namaMapel)) {
            Log::warning('Import Guru Dilewati: Data utama tidak lengkap.', ['nama' => $nama, 'nip' => $nip, 'mapel' => $namaMapel]);
            return null; 
        }
        
        // 4. Cek NIP unik
        if (Guru::where('nip', $nip)->exists()) {
            // 5. Log jika NIP sudah ada (INI KEMUNGKINAN BESAR MASALAH ANDA)
            Log::warning("[GuruImport] DILEWATI: NIP {$nip} atas nama {$nama} sudah terdaftar di database.");
            return null;
        }

        // 6. Cari/Buat Mapel
        $mapel = Mapel::whereRaw('LOWER(nama_mapel) = ?', [strtolower($namaMapel)])->first();
        if (!$mapel) {
            Log::info("[GuruImport] Membuat mapel baru: '{$namaMapel}'");
            $mapel = Mapel::create(['nama_mapel' => $namaMapel]);
        }

        // 7. Siapkan Data Tambahan
        try {
            $tgl_lahir = null;
            if (!empty($row['tahun']) && !empty($row['bulan']) && !empty($row['tanggal'])) {
                $tgl_lahir = sprintf('%04d-%02d-%02d', $row['tahun'], $row['bulan'], $row['tanggal']);
            }
            
            $jenis_kelamin = $row['jenis_kelamin'];
            if (strtoupper(trim($jenis_kelamin)) == 'L') {
                $jenis_kelamin = 'Laki-laki';
            } else if (strtoupper(trim($jenis_kelamin)) == 'P') {
                $jenis_kelamin = 'Perempuan';
            }

            // 8. Buat Guru
            $guru = new Guru([
                'nama'     => $nama,
                'nip'      => $nip,
                'no_telp'  => $row['no_telp'] ?? 'Belum Diisi',
                'alamat'   => $row['alamat'] ?? 'Belum Diisi',
                'foto'     => null,
                'jenis_kelamin' => $jenis_kelamin ?? null,
                'tempat_lahir'  => $row['tempat'] ?? null,
                'tgl_lahir'     => $tgl_lahir,
                'agama'         => $row['agama'] ?? null,
                'nik'           => $row['nik'] ?? null,
                'nuptk'         => $row['nuptk'] ?? null,
                'npwp'          => $row['npwp'] ?? null,
                'status_kepegawaian' => $row['asn_non_asn'] ?? null,
                'jabatan'       => $row['jabatan'] ?? null,
                'golongan'      => $row['gol_ruang'] ?? null,
                'tugas_tambahan' => $row['tugas_tambahan'] ?? null,
                'pendidikan_terakhir' => $row['tingkat_pendidikan'] ?? null,
            ]);
            
            $guru->save(); 
            $guru->mapels()->attach($mapel->id);

            // 9. Log jika sukses
            Log::info("[GuruImport] SUKSES: NIP {$nip} atas nama {$nama} berhasil disimpan.");

        } catch (\Exception $e) {
            // 10. Log jika ada error saat penyimpanan
            Log::error("[GuruImport] GAGAL: Error saat menyimpan ke DB untuk NIP {$nip}. Pesan: " . $e->getMessage());
        }

        return null;
    }
}