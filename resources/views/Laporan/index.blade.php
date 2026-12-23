@extends('layouts.app')

@section('title', 'Laporan Hasil SPK')
@section('page-title', 'Laporan Hasil Pemilihan Ketua Himpunan')

@section('content')
<style>
    @media print {
        @page {
            size: A4 portrait;
            margin: 15mm;
        }
        body {
            background-color: #ffffff !important;
            color: #000000 !important;
            font-size: 11pt !important;
            -webkit-print-color-adjust: exact !important;
            print-color-adjust: exact !important;
        }
        .sidebar, .topbar, .no-print {
            display: none !important;
        }
        .container-fluid, .row, main, .p-4 {
            padding: 0 !important;
            margin: 0 !important;
            width: 100% !important;
            max-width: 100% !important;
        }
        .card {
            box-shadow: none !important;
            border: none !important;
            padding: 0 !important;
        }
        .table-print {
            width: 100% !important;
            border-collapse: collapse !important;
            margin-bottom: 16px !important;
        }
        .table-print th, .table-print td {
            border: 1px solid #333333 !important;
            padding: 6px 8px !important;
            font-size: 10pt !important;
        }
        .table-print thead th {
            background-color: #E2E8F0 !important;
            color: #000000 !important;
            font-weight: bold !important;
        }
        .ttd-box {
            page-break-inside: avoid !important;
            margin-top: 30px !important;
        }
    }

    /* Tampilan di Layar Browser */
    .table-print th, .table-print td {
        border: 1px solid #CBD5E1;
        padding: 10px 12px;
    }
    .table-print thead th {
        background-color: #F1F5F9;
    }
</style>

<div class="d-flex justify-content-between align-items-center mb-3 no-print">
    <p class="text-muted mb-0 small">Pratinjau dokumen resmi siap cetak 1 halaman A4.</p>
    <button onclick="window.print()" class="btn btn-danger fw-semibold">
        <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan sebagai PDF
    </button>
</div>

<div class="card p-4 p-md-5 bg-white">
    <!-- Kop Surat Laporan -->
    <div class="text-center pb-3 mb-4" style="border-bottom: 3px double #1E3A8A;">
        <h6 class="fw-bold mb-1 text-uppercase tracking-wide" style="letter-spacing: 1px;">Panitia Pemilihan Ketua Himpunan (PILKAHIM)</h6>
        <h4 class="fw-bold mb-1" style="color: #1E3A8A;">HIMPUNAN MAHASISWA AI & ROBOTIK (HIMAIRO)</h4>
        <div class="small text-muted">Berita Acara Hasil Seleksi & Perankingan Kandidat Metode Simple Additive Weighting (SAW)</div>
    </div>

    <!-- Info Dokumen -->
    <table class="table table-borderless table-sm mb-3" style="width: auto;">
        <tr>
            <td class="ps-0 fw-semibold" width="160">Tanggal Cetak</td>
            <td>: {{ now()->translatedFormat('d F Y') }}</td>
        </tr>
        <tr>
            <td class="ps-0 fw-semibold">Metode Seleksi</td>
            <td>: Simple Additive Weighting (SAW)</td>
        </tr>
        <tr>
            <td class="ps-0 fw-semibold">Status Dokumen</td>
            <td>: Resmi / Final</td>
        </tr>
    </table>

    <!-- Tabel 1: Hasil Peringkat Akhir -->
    <h6 class="fw-bold mb-2 mt-2">A. Tabel Peringkat Akhir Kandidat (Nilai Preferensi Vi)</h6>
    <table class="table-print mb-4">
        <thead>
            <tr>
                <th width="80" class="text-center">Peringkat</th>
                <th width="120">NIM</th>
                <th>Nama Lengkap Kandidat</th>
                <th>Program Studi / Jurusan</th>
                <th width="110" class="text-center">Skor (Vi)</th>
                <th width="140" class="text-center">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($hasils as $h)
            <tr style="{{ $h->ranking == 1 ? 'background-color: #FEF9C3; font-weight: bold;' : '' }}">
                <td class="text-center">#{{ $h->ranking }}</td>
                <td>{{ $h->kandidat->nim }}</td>
                <td>{{ $h->kandidat->nama_kandidat }}</td>
                <td>{{ $h->kandidat->jurusan }}</td>
                <td class="text-center">{{ number_format($h->skor_akhir, 4) }}</td>
                <td class="text-center">
                    {{ $h->ranking == 1 ? 'Rekomendasi Terpilih' : 'Kandidat' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="6" class="text-center text-muted py-3">
                    Data ranking belum diproses. Silakan jalankan proses SAW terlebih dahulu pada menu Perhitungan SAW.
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <!-- Tabel 2: Rekapitulasi Nilai Kriteria -->
    <h6 class="fw-bold mb-2">B. Rekapitulasi Matriks Keputusan (X)</h6>
    <table class="table-print mb-4">
        <thead>
            <tr>
                <th>Nama Kandidat</th>
                @foreach($kriterias as $c)
                    <th class="text-center">
                        {{ $c->kode_kriteria }} - {{ $c->nama_kriteria }}<br>
                        <span style="font-size: 8.5pt; font-weight: normal;">(Bobot: {{ $c->bobot }} | {{ ucfirst($c->atribut) }})</span>
                    </th>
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

    <!-- Bagian Pengesahan (Tanda Tangan Rata Kanan Rapi) -->
    <div class="ttd-box d-flex justify-content-end mt-4">
        <div class="text-center" style="width: 240px;">
            <p class="mb-1">Bogor, {{ now()->translatedFormat('d F Y') }}</p>
            <p class="mb-5">Mengetahui,<br><strong>Ketua Panitia PILKAHIM</strong></p>
            <div style="height: 35px;"></div>
            <p class="fw-bold text-decoration-underline mb-0">{{ Auth::user()->nama }}</p>
            <small class="text-muted">Panitia Pemilihan Umum HIMAIRO</small>
        </div>
    </div>
</div>
@endsection