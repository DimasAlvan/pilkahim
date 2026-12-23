<?php

namespace App\Http\Controllers;

use App\Models\Kriteria;
use App\Models\SubKriteria;
use Illuminate\Http\Request;

class SubKriteriaController extends Controller
{
    public function index()
    {
        $kriterias = Kriteria::with('subKriteria')->orderBy('kode_kriteria', 'asc')->get();
        return view('sub_kriteria.index', compact('kriterias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kriteria' => 'required|exists:kriteria,id_kriteria',
            'keterangan' => 'required|max:100',
            'nilai' => 'required|integer|min:1|max:100',
        ]);

        SubKriteria::create($request->all());
        return redirect()->route('sub-kriteria.index')->with('success', 'Sub-kriteria berhasil ditambahkan.');
    }

    public function destroy($id)
    {
        SubKriteria::findOrFail($id)->delete();
        return redirect()->route('sub-kriteria.index')->with('success', 'Sub-kriteria berhasil dihapus.');
    }
}