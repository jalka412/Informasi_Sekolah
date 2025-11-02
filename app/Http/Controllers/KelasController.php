<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
// Hapus 'use Crypt' karena kita tidak menggunakannya lagi
// use Illuminate\Support\Facades\Crypt; 

class KelasController extends Controller
{
    /**
     * Pastikan mengirim variabel '$guru' sesuai view
     */
    public function index()
    {
        $kelas = Kelas::with('jurusan', 'guru')->orderBy('nama_kelas', 'asc')->get();
        $jurusan = Jurusan::all();
        // View Anda (index.blade.php) mengharapkan '$guru'
        $guru = Guru::orderBy('nama', 'asc')->get(); 
        return view('pages.admin.kelas.index', compact('kelas', 'jurusan', 'guru'));
    }

    public function create()
    {
        abort(404);
    }

    /**
     * Pastikan menggunakan redirect()
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_kelas' => 'required|unique:kelas',
            'jurusan_id' => 'required',
            'guru_id' => 'required', // guru_id = Wali Kelas
        ]);

        Kelas::create($request->all());

        // Ini mencegah error "...on true"
        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan');
    }

    /**
     * PERBAIKAN: Hapus Crypt::decrypt()
     */
    public function show($id)
    {
        // $id = Crypt::decrypt($id); // <-- DIHAPUS
        $kelas = Kelas::findOrFail($id); // Langsung cari ID
        $siswa = Siswa::where('kelas_id', $id)->get();
        return view('pages.admin.kelas.show', compact('kelas', 'siswa'));
    }

    /**
     * PERBAIKAN: Hapus Crypt::decrypt() dan pastikan kirim '$guru'
     */
    public function edit($id)
    {
        // $id = Crypt::decrypt($id); // <-- DIHAPUS
        $kelas = Kelas::findOrFail($id); // Langsung cari ID
        $jurusan = Jurusan::all();
        // View Anda (edit.blade.php) mengharapkan '$guru'
        $guru = Guru::all(); 
        return view('pages.admin.kelas.edit', compact('kelas', 'jurusan', 'guru'));
    }

    /**
     * Pastikan menggunakan redirect()
     */
    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $this->validate($request, [
            'nama_kelas' => 'required',
            'jurusan_id' => 'required',
            'guru_id' => 'required',
        ]);

        $kelas->update($request->all());

        // Ini mencegah error "...on true"
        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kelas = Kelas::find($id);
        $kelas->delete();
        return back()->with('success', 'Data kelas berhasil dihapus!');
    }
}