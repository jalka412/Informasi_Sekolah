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
         $listJurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();
    $listMapel   = Mapel::with('jurusans')->orderBy('nama_mapel', 'asc')->get();
    return view('pages.admin.mapel.index', compact('listMapel', 'listJurusan'));
    }

    public function store(Request $request)
    {
        $this->validate($request, [
            'nama_mapel' => 'required',
            'jurusans'   => 'required|array|min:1',
        ]);

        $newMapel = Mapel::create(['nama_mapel' => $request->nama_mapel]);
        $newMapel->jurusans()->attach($request->jurusans);

        return redirect()->route('mapel.index')->with('success', 'Data mata pelajaran berhasil ditambahkan');
    }

    public function edit($id)
    {
        $id = Crypt::decrypt($id);
    $listJurusan = Jurusan::orderBy('nama_jurusan', 'asc')->get();
    $detailMapel = Mapel::with('jurusans')->findOrFail($id);

    return view('pages.admin.mapel.edit', compact('detailMapel', 'listJurusan'));
    }

    public function update(Request $request, $id)
    {
        $this->validate($request, [
            'nama_mapel' => 'required',
            'jurusans'   => 'required|array|min:1',
        ]);

        $mapel = Mapel::findOrFail($id);
        $mapel->update(['nama_mapel' => $request->nama_mapel]);
        $mapel->jurusans()->sync($request->jurusans);

        return redirect()->route('mapel.index')->with('success', 'Data mata pelajaran berhasil diperbarui');
    }

    public function destroy($id)
    {
        $mapel = Mapel::findOrFail($id);
        $mapel->delete();

        return back()->with('success', 'Data mapel berhasil dihapus!');
    }
}
