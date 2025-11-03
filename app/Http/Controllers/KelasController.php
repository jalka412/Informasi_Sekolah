<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;

class KelasController extends Controller
{
    public function index()
    {
        // Ambil semua kelas dengan relasi guru & jurusan
        $kelas = Kelas::with('jurusan', 'guru')->orderBy('nama_kelas', 'asc')->get();

        // Semua jurusan untuk accordion
        $jurusan = Jurusan::all();

        // Semua guru
        $guru = Guru::orderBy('nama', 'asc')->get();

        // Hanya guru yang belum jadi wali kelas
        $availableGurus = Guru::whereDoesntHave('kelas')->orderBy('nama', 'asc')->get();

        return view('pages.admin.kelas.index', compact('kelas', 'jurusan', 'guru', 'availableGurus'));
    }

    public function create()
    {
        abort(404);
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_kelas' => 'required|unique:kelas',
            'jurusan_id' => 'required',
            'guru_id'    => 'required',
        ]);

        Kelas::create([
            'nama_kelas' => $request->nama_kelas,
            'jurusan_id' => $request->jurusan_id,
            'guru_id'    => $request->guru_id,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil ditambahkan');
    }

    public function show($id)
    {
        $kelas = Kelas::findOrFail($id);
        $siswa = Siswa::where('kelas_id', $id)->get();
        return view('pages.admin.kelas.show', compact('kelas', 'siswa'));
    }

    public function edit($id)
    {
        $kelas = Kelas::findOrFail($id);
        $jurusan = Jurusan::all();
        $guru = Guru::orderBy('nama', 'asc')->get();

        return view('pages.admin.kelas.edit', compact('kelas', 'jurusan', 'guru'));
    }

    public function update(Request $request, $id)
    {
        $kelas = Kelas::findOrFail($id);

        $this->validate($request, [
            'nama_kelas' => 'required',
            'guru_id'    => 'required',
        ]);

        $kelas->update([
            'nama_kelas' => $request->nama_kelas,
            'guru_id'    => $request->guru_id,
        ]);

        return redirect()->route('kelas.index')->with('success', 'Data kelas berhasil diperbarui');
    }

    public function destroy($id)
    {
        $kelas = Kelas::findOrFail($id);
        $kelas->delete();

        return back()->with('success', 'Data kelas berhasil dihapus!');
    }
}
