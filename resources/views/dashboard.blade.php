@extends('layouts.app')

@section('title', 'Dashboard')
@section('page-title', 'Dashboard Ringkasan')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card p-3 border-start border-primary border-4">
            <div class="text-muted small fw-medium">Total Kandidat</div>
            <div class="fs-2 fw-bold text-dark mt-1">{{ $totalKandidat }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-info border-4">
            <div class="text-muted small fw-medium">Total Kriteria</div>
            <div class="fs-2 fw-bold text-dark mt-1">{{ $totalKriteria }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-warning border-4">
            <div class="text-muted small fw-medium">Total Bobot Kriteria</div>
            <div class="fs-2 fw-bold text-dark mt-1">{{ number_format($totalBobot, 2) }}</div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card p-3 border-start border-success border-4">
            <div class="text-muted small fw-medium">Kandidat Peringkat #1</div>
            <div class="fs-5 fw-bold text-success mt-2 text-truncate">{{ $juaraSatu }}</div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Grafik Perbandingan Skor -->
    <div class="col-lg-8">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-bar-chart-fill text-primary me-2"></i>Grafik Perbandingan Nilai Preferensi (Vi) Kandidat</h6>
            @if($hasils->count() > 0)
                <canvas id="chartSaw" height="120"></canvas>
            @else
                <div class="text-center text-muted py-5">
                    Grafik akan otomatis muncul setelah perhitungan SAW diproses pada menu <b>Perhitungan SAW</b>.
                </div>
            @endif
        </div>
    </div>

    <!-- Panduan Singkat -->
    <div class="col-lg-4">
        <div class="card p-4 h-100">
            <h6 class="fw-bold mb-3"><i class="bi bi-info-circle-fill text-info me-2"></i>Alur Penggunaan Sistem</h6>
            <ol class="small text-muted ps-3 mb-0">
                <li class="mb-2">Pastikan <b>Data Kriteria</b> memiliki total bobot tepat <code>1.00</code>.</li>
                <li class="mb-2">Lengkapi skala pada menu <b>Sub-Kriteria</b>.</li>
                <li class="mb-2">Tambahkan calon ketua pada menu <b>Data Kandidat</b>.</li>
                <li class="mb-2">Masukkan nilai setiap kandidat di menu <b>Input Evaluasi</b>.</li>
                <li class="mb-2">Klik tombol proses di menu <b>Perhitungan SAW</b>.</li>
                <li>Cetak berita acara di menu <b>Laporan Hasil</b>.</li>
            </ol>
        </div>
    </div>
</div>
@endsection

@push('scripts')
@if($hasils->count() > 0)
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('chartSaw');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($hasils->pluck('kandidat.nama_kandidat')) !!},
            datasets: [{
                label: 'Skor Akhir Preferensi (Vi)',
                data: {!! json_encode($hasils->pluck('skor_akhir')) !!},
                backgroundColor: ['#0D9488', '#1E3A8A', '#3B82F6', '#64748B', '#94A3B8'],
                borderRadius: 8
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: { beginAtZero: true, max: 1 }
            }
        }
    });
</script>
@endif
@endpush