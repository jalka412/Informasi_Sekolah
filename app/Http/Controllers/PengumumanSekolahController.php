<?php

namespace App\Http\Controllers;

use App\Models\PengumumanSekolah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use App\Models\Siswa;

class PengumumanSekolahController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $pengumumans = PengumumanSekolah::orderBy('id', 'desc')->get();
        return view('pages.admin.pengumuman.index', compact('pengumumans'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    // Ambil semua ID siswa yang sudah memiliki pengumuman.
    // Pastikan hasilnya adalah array, bahkan jika kosong.
    $siswaSudahAda = PengumumanSekolah::select('siswa_id')->pluck('siswa_id')->toArray();

    // Ambil semua siswa yang berstatus 'Lulus'
    // DAN yang ID-nya tidak ada di dalam array $siswaSudahAda.
    // Urutkan berdasarkan nama agar mudah dicari.
    $siswas = Siswa::where('status', 'Lulus')
                   ->whereNotIn('id', $siswaSudahAda)
                   ->orderBy('nama', 'asc')
                   ->get();

    // Kirim data siswa yang sudah difilter ke view.
    return view('pages.admin.pengumuman.create', compact('siswas'));
}

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    $request->validate([
        'siswa_id' => 'required|unique:pengumuman_sekolahs,siswa_id',
        'status_lanjutan' => 'required',
        'nama_institusi' => 'nullable|string|max:255',
        'keterangan' => 'nullable|string',
        'tahun_kelulusan' => 'required|digits:4|integer|min:1990', // Pastikan validasi ini ada
    ]);

    PengumumanSekolah::create($request->all());

    return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil ditambahkan.');
}

public function update(Request $request, PengumumanSekolah $pengumuman)
{
    $request->validate([
        'status_lanjutan' => 'required',
        'nama_institusi' => 'nullable|string|max:255',
        'keterangan' => 'nullable|string',
        'tahun_kelulusan' => 'required|digits:4|integer|min:1990', // Pastikan validasi ini ada
    ]);

    $pengumuman->update($request->all());

    return redirect()->route('pengumuman.index')->with('success', 'Pengumuman berhasil diubah.');
}

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        abort(404);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $pengumuman = PengumumanSekolah::findOrFail(Crypt::decrypt($id));
        return view('pages.admin.pengumuman.edit', compact('pengumuman'));
    }


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            DB::beginTransaction();

            $pengumuman = PengumumanSekolah::findOrFail($id);
            $pengumuman->delete();

            DB::commit();

            return redirect()->route('pengumuman-sekolah.index')->with('success', 'Pengumuman berhasil dihapus.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Terjadi kesalahan saat menghapus pengumuman: ' . $e->getMessage());
        }
    }
}
