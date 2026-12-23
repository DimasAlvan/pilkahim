@extends('layouts.app')

@section('title', 'Perhitungan SAW')
@section('page-title', 'Perhitungan Metode Simple Additive Weighting (SAW)')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <span class="badge {{ round($totalBobot, 2) == 1.00 ? 'bg-success' : 'bg-danger' }} fs-6">
            Total Bobot: {{ number_format($totalBobot, 2) }} (Wajib 1.00)
        </span>
    </div>
    @if(Auth::user()->role === 'admin')
    <form action="{{ route('saw.hitung') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-success fw-semibold">
            <i class="bi bi-cpu-fill me-1"></i> Proses & Simpan Ranking SAW
        </button>
    </form>
    @endif
</div>

<!-- Hasil Ranking Akhir -->
<div class="card p-4 mb-4 border-top border-success border-4">
    <h6 class="fw-bold text-success mb-3"><i class="bi bi-trophy-fill me-2"></i>Hasil Akhir Peringkat Kandidat (Nilai Preferensi Vi)</h6>
    <div class="table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-success">
                <tr>
                    <th width="100">Peringkat</th>
                    <th>NIM</th>
                    <th>Nama Kandidat</th>
                    <th>Jurusan</th>
                    <th>Skor Akhir (Vi)</th>
                </tr>
            </thead>
            <tbody>
                @forelse($hasils as $h)
                <tr class="{{ $h->ranking == 1 ? 'table-warning fw-bold' : '' }}">
                    <td>
                        @if($h->ranking == 1)
                            <span class="badge bg-warning text-dark fs-6">#1 Terpilih</span>
                        @else
                            <span class="badge bg-secondary">#{{ $h->ranking }}</span>
                        @endif
                    </td>
                    <td>{{ $h->kandidat->nim }}</td>
                    <td>{{ $h->kandidat->nama_kandidat }}</td>
                    <td>{{ $h->kandidat->jurusan }}</td>
                    <td class="fs-5 text-primary fw-bold">{{ number_format($h->skor_akhir, 4) }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-3">Belum ada hasil ranking tersimpan. Klik tombol <b>Proses & Simpan Ranking SAW</b> di atas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Matriks Keputusan (X) -->
<div class="card p-4 mb-4">
    <h6 class="fw-bold mb-3">1. Matriks Keputusan (X) — Rata-rata Nilai Evaluasi</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kandidat</th>
                    @foreach($kriterias as $c)
                        <th class="text-center">{{ $c->kode_kriteria }} ({{ $c->atribut }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($kandidats as $k)
                <tr>
                    <td class="fw-semibold">{{ $k->nama_kandidat }}</td>
                    @foreach($kriterias as $c)
                        <td class="text-center">{{ $matriksX[$k->id_kandidat][$c->id_kriteria] ?? 0 }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<!-- Detail Matriks Ternormalisasi (R) -->
<div class="card p-4">
    <h6 class="fw-bold mb-3">2. Matriks Ternormalisasi (R)</h6>
    <div class="table-responsive">
        <table class="table table-bordered table-sm align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>Kandidat</th>
                    @foreach($kriterias as $c)
                        <th class="text-center">{{ $c->kode_kriteria }} (Bobot: {{ $c->bobot }})</th>
                    @endforeach
                </tr>
            </thead>
            <tbody>
                @foreach($kandidats as $k)
                <tr>
                    <td class="fw-semibold">{{ $k->nama_kandidat }}</td>
                    @foreach($kriterias as $c)
                        <td class="text-center">{{ number_format($matriksR[$k->id_kandidat][$c->id_kriteria] ?? 0, 4) }}</td>
                    @endforeach
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection