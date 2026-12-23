<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\HasilSaw;
use App\Models\Kandidat;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $hasils = HasilSaw::with('kandidat')->orderBy('ranking', 'asc')->get();
        $kandidats = Kandidat::orderBy('id_kandidat', 'asc')->get();
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();

        // Matriks X untuk lampiran laporan
        $matriksX = [];
        foreach ($kandidats as $k) {
            foreach ($kriterias as $c) {
                $avg = Evaluasi::where('id_kandidat', $k->id_kandidat)
                    ->where('id_kriteria', $c->id_kriteria)
                    ->avg('nilai_raw');
                $matriksX[$k->id_kandidat][$c->id_kriteria] = $avg ? round($avg, 2) : 0;
            }
        }

        return view('laporan.index', compact('hasils', 'kandidats', 'kriterias', 'matriksX'));
    }
}