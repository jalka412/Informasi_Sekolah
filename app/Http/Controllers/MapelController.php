<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Crypt;

class MapelController extends Controller
{
    public function index()
    {
        $jurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();
        $mapel = Mapel::with('jurusans')->orderBy('nama_mapel', 'asc')->get();
        return view('pages.admin.mapel.index', compact('mapel', 'jurusan'));
    }

    /**
     * PERBAIKAN: Method store() HARUS diakhiri redirect().
     */
    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_mapel' => 'required',
            'jurusans'   => 'required|array',
        ]);

        $mapel = Mapel::create(['nama_mapel' => $request->nama_mapel]);
        $mapel->jurusans()->attach($request->jurusans);

        // INI SOLUSINYA
        return redirect()->route('mapel.index')->with('success', 'Data mata pelajaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
        $jurusan = Jurusan::all();
        $mapel = Mapel::with('jurusans')->findOrFail($id);
        return view('pages.admin.mapel.edit', compact('mapel', 'jurusan'));
    }

    /**
     * PERBAIKAN: Method update() HARUS diakhiri redirect().
     */
    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'nama_mapel' => 'required',
            'jurusans'   => 'required|array',
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->update(['nama_mapel' => $request->nama_mapel]);
        $mapel->jurusans()->sync($request->jurusans);

        // INI SOLUSINYA
        return redirect()->route('mapel.index')->with('success', 'Data mata pelajaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $mapel = Mapel::find($id);
        $mapel->delete();
        return back()->with('success', 'Data mapel berhasil dihapus!');
    }
}