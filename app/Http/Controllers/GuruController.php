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
        $mapel = Mapel::orderBy('nama_mapel', 'asc')->get();
        // Memanggil relasi 'mapels' (plural) yang baru
        $guru = Guru::with('mapels')->orderBy('nama', 'asc')->get();
        return view('pages.admin.guru.index', compact('guru', 'mapel'));
    }

    public function create()
    {
        abort(404);
    }

    /**
     * PERBAIKAN: Method store() HARUS diakhiri redirect().
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nama' => 'required',
            'nip' => 'required|unique:gurus',
            'no_telp' => 'required',
            'alamat' => 'required',
            'mapels' => 'required|array',
            'foto' => 'required|image|mimes:jpeg,png,jpg,gif,svg|max:2048'
        ]);

        $fotoPath = $request->file('foto')->store('images/guru', 'public');

        $guru = new Guru;
        $guru->nama = $request->nama;
        $guru->nip = $request->nip;
        $guru->no_telp = $request->no_telp;
        $guru->alamat = $request->alamat;
        $guru->foto = $fotoPath;
        
        $guru->save(); // $guru tetap objek, BUKAN boolean true

        $guru->mapels()->attach($request->mapels);

        // INI SOLUSINYA: Selalu redirect setelah store
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil ditambahkan');
    }

    public function show($id)
    {
        $id = Crypt::decrypt($id);
        $guru = Guru::with('mapels')->findOrFail($id);
        return view('pages.admin.guru.profile', compact('guru'));
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $mapel = Mapel::all();
        $guru = Guru::with('mapels')->findOrFail($id);
        return view('pages.admin.guru.edit', compact('guru', 'mapel'));
    }

    /**
     * PERBAIKAN: Method update() HARUS diakhiri redirect().
     */
    public function update(Request $request, $id)
    {
        $guru = Guru::find($id);

        if ($request->input('nip') != $guru->nip) {
             $this->validate($request, [ 'nip' => 'required|unique:gurus' ]);
        }
        
        $this->validate($request, [
            'nama' => 'required',
            'no_telp' => 'required',
            'alamat' => 'required',
            'mapels' => 'required|array',
        ]);

        $dataToUpdate = $request->only(['nama', 'nip', 'no_telp', 'alamat']);

        if($request->hasFile('foto'))
        {
            if ($guru->foto && File::exists(storage_path('app/public/' . $guru->foto))) {
                // Perbaikan syntax error dari chat sebelumnya
                File::delete(storage_path('app/public/' . $guru->foto)); 
            }
            $dataToUpdate['foto'] = $request->file('foto')->store('images/guru', 'public');
        }

        $guru->update($dataToUpdate); // $guru tetap objek

        $guru->mapels()->sync($request->mapels ?? []);

        // INI SOLUSINYA: Selalu redirect setelah update
        return redirect()->route('guru.index')->with('success', 'Data guru berhasil diperbarui');
    }

    public function destroy($id)
    {
        $guru = Guru::find($id);
        if (!$guru) { return back()->with('error', 'Data guru tidak ditemukan!'); }

        if ($guru->foto && File::exists(storage_path('app/public/' . $guru->foto))) {
            File::delete(storage_path('app/public/' . $guru->foto));
        }
        
        if($user = User::where('id', $guru->user_id)->first()){
            $user->delete();
        }
        
        $guru->delete();
        return back()->with('success', 'Data guru berhasil dihapus!');
    }

    public function import(Request $request)
    {
        $request->validate(['file' => 'required|mimes:csv,xls,xlsx']);
        try {
            Excel::import(new GuruImport, $request->file('file'));
            return redirect()->route('guru.index')->with('success', 'Data guru berhasil diimpor!');
        } catch (\Exception $e) {
            return redirect()->route('guru.index')->with('error', 'Terjadi kesalahan. Pastikan NIP unik. Pesan: ' . $e->getMessage());
        }
    }

    public function exportTemplate()
    {
        return Excel::download(new GuruTemplateExport, 'template_guru_kosong.xlsx');
    }
}