<?php

namespace App\Http\Controllers;

use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\SiswaImport;
use App\Exports\SiswaTemplateExport;

class SiswaController extends Controller
{
    /**
     * Menampilkan daftar semua siswa.
     */
    public function index()
    {
        $siswas = Siswa::with('kelas')->orderBy('nama', 'asc')->get();
        $kelas = Kelas::all();
        return view('pages.admin.siswa.index', compact('siswas', 'kelas'));
    }

    /**
     * Menyimpan siswa baru dari form modal.
     */
    public function store(Request $request)
    {
        // ✅ Hanya nama dan NIS yang required
        $this->validate($request, [
            'nama' => 'required|string|max:255',
            'nis'  => 'required|unique:siswas,nis',
            'telp' => 'nullable|string',
            'alamat' => 'nullable|string',
            'kelas_id' => 'nullable|integer',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        // Jika ada foto, simpan ke storage
        $fotoPath = $request->hasFile('foto')
            ? $request->file('foto')->store('siswa', 'public')
            : null;

        Siswa::create([
            'nama' => $request->nama,
            'nis' => $request->nis,
            'telp' => $request->telp,
            'alamat' => $request->alamat,
            'kelas_id' => $request->kelas_id,
            'foto' => $fotoPath,
        ]);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil ditambahkan');
    }

    /**
     * Import data siswa dari file Excel.
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,xls,xlsx',
        ]);

        try {
            Excel::import(new SiswaImport, $request->file('file'));
            return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->route('siswa.index')->with(
                'error',
                'Terjadi kesalahan saat impor. Pesan: ' . $e->getMessage()
            );
        }
    }

    /**
     * Download template Excel siswa.
     */
    public function exportTemplate()
    {
        return Excel::download(new SiswaTemplateExport, 'template_siswa.xlsx');
    }

    public function show($id)
    {
        $id = Crypt::decrypt($id);
        $siswa = Siswa::findOrFail($id);
        return view('pages.admin.siswa.profile', compact('siswa'));
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $kelas = Kelas::all();
        $siswa = Siswa::findOrFail($id);
        return view('pages.admin.siswa.edit', compact('siswa', 'kelas'));
    }

    public function update(Request $request, Siswa $siswa)
    {
        if ($request->nis != $siswa->nis) {
            $this->validate($request, ['nis' => 'unique:siswas']);
        }

        $dataToUpdate = $request->only(['nama', 'nis', 'telp', 'alamat', 'kelas_id', 'status']);

        if ($request->hasFile('foto')) {
            if ($siswa->foto && File::exists(storage_path('app/public/' . $siswa->foto))) {
                File::delete(storage_path('app/public/' . $siswa->foto));
            }
            $dataToUpdate['foto'] = $request->file('foto')->store('siswa', 'public');
        }

        $siswa->update($dataToUpdate);

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil diubah');
    }

    public function destroy($id)
    {
        $siswa = Siswa::find($id);
        if ($siswa->foto && File::exists(storage_path('app/public/' . $siswa->foto))) {
            File::delete(storage_path('app/public/' . $siswa->foto));
        }
        $siswa->delete();

        return redirect()->route('siswa.index')->with('success', 'Data siswa berhasil dihapus');
    }
}
