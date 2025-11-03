<?php

namespace App\Http\Controllers;

use App\Models\Guru;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\GuruImport;
use App\Exports\GuruTemplateExport;

class GuruController extends Controller
{
    public function index()
    {
        $allMapels = Mapel::orderBy('nama_mapel', 'asc')->get();
    $guru = Guru::with('mapels')->orderBy('nama', 'asc')->get();

    return view('pages.admin.guru.index', [
        'guru' => $guru,
        'allMapels' => $allMapels,
    ]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|unique:gurus',
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'mapels' => 'required|array|min:1',
            'mapels.*' => 'exists:mapels,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $fotoPath = $request->file('foto')->store('images/guru', 'public');

        $guru = Guru::create([
            'nama' => $request->nama,
            'nip' => $request->nip,
            'no_telp' => $request->no_telp,
            'alamat' => $request->alamat,
            'foto' => $fotoPath,
        ]);

        $guru->mapels()->attach($request->mapels);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan.');
    }

    public function show($id)
    {
        $guru = Guru::with('mapels')->findOrFail(Crypt::decrypt($id));
        return view('pages.admin.guru.profile', compact('guru'));
    }

    public function edit($id)
    {
        $guru = Guru::with('mapels')->findOrFail(Crypt::decrypt($id));
        $mapel = Mapel::orderBy('nama_mapel')->get();

        return view('pages.admin.guru.edit', compact('guru', 'mapel'));
    }

    public function update(Request $request, $id)
    {
        $guru = Guru::findOrFail($id);

        $request->validate([
            'nama' => 'required|string|max:255',
            'nip' => 'required|unique:gurus,nip,' . $guru->id,
            'no_telp' => 'required|string|max:20',
            'alamat' => 'required|string',
            'mapels' => 'required|array|min:1',
            'mapels.*' => 'exists:mapels,id',
            'foto' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        $data = $request->only(['nama', 'nip', 'no_telp', 'alamat']);

        if ($request->hasFile('foto')) {
            if ($guru->foto && File::exists(storage_path('app/public/' . $guru->foto))) {
                File::delete(storage_path('app/public/' . $guru->foto));
            }
            $data['foto'] = $request->file('foto')->store('images/guru', 'public');
        }

        $guru->update($data);
        $guru->mapels()->sync($request->mapels);

        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $guru = Guru::find($id);

        if (!$guru) {
            return back()->with('error', 'Data guru tidak ditemukan.');
        }

        if ($guru->foto && File::exists(storage_path('app/public/' . $guru->foto))) {
            File::delete(storage_path('app/public/' . $guru->foto));
        }

        if ($guru->user_id && $user = User::find($guru->user_id)) {
            $user->delete();
        }

        $guru->delete();

        return back()->with('success', 'Data guru berhasil dihapus.');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xls,xlsx']);

        try {
            Excel::import(new GuruImport, $request->file('file'));
            return redirect()->route('guru.index')->with('success', 'Data guru berhasil diimpor.');
        } catch (\Exception $e) {
            return redirect()->route('guru.index')->with('error', 'Gagal impor: ' . $e->getMessage());
        }
    }

    public function exportTemplate()
    {
        return Excel::download(new GuruTemplateExport, 'template_guru.xlsx');
    }
}
