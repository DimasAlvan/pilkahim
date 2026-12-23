<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\Kandidat;
use App\Models\Kriteria;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EvaluasiController extends Controller
{
    public function index()
    {
        $kandidats = Kandidat::orderBy('id_kandidat', 'asc')->get();
        $kriterias = Kriteria::with('subKriteria')->orderBy('kode_kriteria', 'asc')->get();
        
        // Ambil nilai yang sudah pernah diinput oleh user yang login
        $evaluasis = Evaluasi::where('id_penilai', Auth::id())->get()
            ->keyBy(function ($item) {
                return $item->id_kandidat . '-' . $item->id_kriteria;
            });

        return view('evaluasi.index', compact('kandidats', 'kriterias', 'evaluasis'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_kandidat' => 'required|exists:kandidat,id_kandidat',
            'nilai' => 'required|array',
        ]);

        foreach ($request->nilai as $id_kriteria => $nilai_raw) {
            Evaluasi::updateOrCreate(
                [
                    'id_kandidat' => $request->id_kandidat,
                    'id_kriteria' => $id_kriteria,
                    'id_penilai' => Auth::id(),
                ],
                [
                    'nilai_raw' => $nilai_raw,
                ]
            );
        }

        return redirect()->route('evaluasi.index')->with('success', 'Nilai evaluasi kandidat berhasil disimpan.');
    }
}