<?php

namespace App\Http\Controllers;

use App\Models\Kandidat;
use Illuminate\Http\Request;

class KandidatController extends Controller
{
    public function index()
    {
        $kandidats = Kandidat::orderBy('id_kandidat', 'asc')->get();
        return view('kandidat.index', compact('kandidats'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nim' => 'required|unique:kandidat,nim|max:15',
            'nama_kandidat' => 'required|max:100',
            'jurusan' => 'required|max:50',
            'visi_misi' => 'nullable|string',
        ]);

        Kandidat::create($request->all());
        return redirect()->route('kandidat.index')->with('success', 'Data kandidat berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kandidat = Kandidat::findOrFail($id);
        $request->validate([
            'nim' => 'required|max:15|unique:kandidat,nim,' . $id . ',id_kandidat',
            'nama_kandidat' => 'required|max:100',
            'jurusan' => 'required|max:50',
            'visi_misi' => 'nullable|string',
        ]);

        $kandidat->update($request->all());
        return redirect()->route('kandidat.index')->with('success', 'Data kandidat berhasil diperbarui.');
    }

    public function destroy($id)
    {
        Kandidat::findOrFail($id)->delete();
        return redirect()->route('kandidat.index')->with('success', 'Data kandidat berhasil dihapus.');
    }
}