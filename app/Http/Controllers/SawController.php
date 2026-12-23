<?php

namespace App\Http\Controllers;

use App\Models\Evaluasi;
use App\Models\HasilSaw;
use App\Models\Kandidat;
use App\Models\Kriteria;
use Illuminate\Http\Request;

class SawController extends Controller
{
    public function index()
    {
        $kandidats = Kandidat::orderBy('id_kandidat', 'asc')->get();
        $kriterias = Kriteria::orderBy('kode_kriteria', 'asc')->get();
        $totalBobot = $kriterias->sum('bobot');

        // 1. Bentuk Matriks Keputusan X (rata-rata jika ada lebih dari 1 penilai)
        $matriksX = [];
        foreach ($kandidats as $k) {
            foreach ($kriterias as $c) {
                $avg = Evaluasi::where('id_kandidat', $k->id_kandidat)
                    ->where('id_kriteria', $c->id_kriteria)
                    ->avg('nilai_raw');
                $matriksX[$k->id_kandidat][$c->id_kriteria] = $avg ? round($avg, 2) : 0;
            }
        }

        // 2. Cari Nilai Max & Min tiap Kriteria untuk Normalisasi
        $maxMin = [];
        foreach ($kriterias as $c) {
            $colValues = [];
            foreach ($kandidats as $k) {
                $colValues[] = $matriksX[$k->id_kandidat][$c->id_kriteria] ?? 0;
            }
            $maxMin[$c->id_kriteria] = [
                'max' => !empty($colValues) ? max($colValues) : 0,
                'min' => !empty($colValues) ? min($colValues) : 0,
            ];
        }

        // 3. Bentuk Matriks Ternormalisasi R & Hitung Skor Akhir V
        $matriksR = [];
        $skorV = [];
        foreach ($kandidats as $k) {
            $totalV = 0;
            foreach ($kriterias as $c) {
                $x = $matriksX[$k->id_kandidat][$c->id_kriteria] ?? 0;
                $r = 0;
                if ($c->atribut === 'benefit') {
                    $max = $maxMin[$c->id_kriteria]['max'];
                    $r = $max > 0 ? ($x / $max) : 0;
                } else {
                    $min = $maxMin[$c->id_kriteria]['min'];
                    $r = $x > 0 ? ($min / $x) : 0;
                }
                $matriksR[$k->id_kandidat][$c->id_kriteria] = round($r, 4);
                $totalV += ($r * $c->bobot);
            }
            $skorV[$k->id_kandidat] = round($totalV, 4);
        }

        $hasils = HasilSaw::with('kandidat')->orderBy('ranking', 'asc')->get();

        return view('saw.index', compact(
            'kandidats', 'kriterias', 'totalBobot',
            'matriksX', 'matriksR', 'skorV', 'hasils'
        ));
    }

    public function hitung(Request $request)
    {
        $kandidats = Kandidat::all();
        $kriterias = Kriteria::all();

        // Validasi AB-01: Total bobot harus 1.00
        if (round($kriterias->sum('bobot'), 2) != 1.00) {
            return back()->withErrors(['bobot' => 'Gagal memproses! Total bobot seluruh kriteria harus tepat 1.00 (saat ini: ' . $kriterias->sum('bobot') . ').']);
        }

        if ($kandidats->isEmpty() || $kriterias->isEmpty()) {
            return back()->withErrors(['data' => 'Data kandidat atau kriteria masih kosong.']);
        }

        // Hitung Matriks X
        $matriksX = [];
        foreach ($kandidats as $k) {
            foreach ($kriterias as $c) {
                $avg = Evaluasi::where('id_kandidat', $k->id_kandidat)
                    ->where('id_kriteria', $c->id_kriteria)
                    ->avg('nilai_raw');
                if ($avg === null) {
                    return back()->withErrors(['evaluasi' => "Kandidat {$k->nama_kandidat} belum memiliki nilai lengkap pada kriteria {$c->nama_kriteria}."]);
                }
                $matriksX[$k->id_kandidat][$c->id_kriteria] = $avg;
            }
        }

        // Hitung Max & Min
        $maxMin = [];
        foreach ($kriterias as $c) {
            $colValues = array_column($matriksX, $c->id_kriteria);
            $maxMin[$c->id_kriteria] = [
                'max' => max($colValues),
                'min' => min($colValues),
            ];
        }

        // Hitung Skor V
        $hasilSementara = [];
        foreach ($kandidats as $k) {
            $totalV = 0;
            foreach ($kriterias as $c) {
                $x = $matriksX[$k->id_kandidat][$c->id_kriteria];
                if ($c->atribut === 'benefit') {
                    $r = $maxMin[$c->id_kriteria]['max'] > 0 ? ($x / $maxMin[$c->id_kriteria]['max']) : 0;
                } else {
                    $r = $x > 0 ? ($maxMin[$c->id_kriteria]['min'] / $x) : 0;
                }
                $totalV += ($r * $c->bobot);
            }
            $hasilSementara[] = [
                'id_kandidat' => $k->id_kandidat,
                'skor_akhir' => round($totalV, 4),
            ];
        }

        // Urutkan dari skor terbesar ke terkecil
        usort($hasilSementara, function ($a, $b) {
            return $b['skor_akhir'] <=> $a['skor_akhir'];
        });

        // Simpan ke database hasil_saw
        HasilSaw::truncate();
        foreach ($hasilSementara as $index => $row) {
            HasilSaw::create([
                'id_kandidat' => $row['id_kandidat'],
                'skor_akhir' => $row['skor_akhir'],
                'ranking' => $index + 1,
            ]);
        }

        return redirect()->route('saw.index')->with('success', 'Perhitungan SAW selesai dan peringkat berhasil diperbarui!');
    }
}