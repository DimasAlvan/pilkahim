<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\KriteriaController;
use App\Http\Controllers\SubKriteriaController;
use App\Http\Controllers\KandidatController;
use App\Http\Controllers\EvaluasiController;
use App\Http\Controllers\SawController;
use App\Http\Controllers\LaporanController;
use App\Models\Kandidat;
use App\Models\Kriteria;
use App\Models\HasilSaw;

Route::get('/', function () {
    return redirect()->route('login');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.post');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', function () {
        $totalKandidat = Kandidat::count();
        $totalKriteria = Kriteria::count();
        $totalBobot = Kriteria::sum('bobot');
        $hasils = HasilSaw::with('kandidat')->orderBy('ranking', 'asc')->get();
        $top = $hasils->first();
        $juaraSatu = $top && $top->kandidat ? $top->kandidat->nama_kandidat : 'Belum dihitung';

        return view('dashboard', compact('totalKandidat', 'totalKriteria', 'totalBobot', 'juaraSatu', 'hasils'));
    })->name('dashboard');

    Route::resource('kriteria', KriteriaController::class)->except(['create', 'show', 'edit']);
    Route::resource('sub-kriteria', SubKriteriaController::class)->only(['index', 'store', 'destroy']);
    Route::resource('kandidat', KandidatController::class)->except(['create', 'show', 'edit']);

    Route::get('/evaluasi', [EvaluasiController::class, 'index'])->name('evaluasi.index');
    Route::post('/evaluasi', [EvaluasiController::class, 'store'])->name('evaluasi.store');

    Route::get('/perhitungan-saw', [SawController::class, 'index'])->name('saw.index');
    Route::post('/perhitungan-saw/hitung', [SawController::class, 'hitung'])->name('saw.hitung');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
});