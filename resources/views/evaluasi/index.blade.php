@extends('layouts.app')

@section('title', 'Input Evaluasi')
@section('page-title', 'Input Nilai Evaluasi Kandidat')

@section('content')
<div class="card p-4">
    <p class="text-muted small mb-4">
        Klik tombol <b>Input Nilai</b> pada masing-masing kandidat untuk memasukkan skor penilaian sesuai kriteria yang ditetapkan.
    </p>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th width="60">No</th>
                    <th>Nama Kandidat</th>
                    @foreach($kriterias as $c)
                        <th class="text-center">{{ $c->kode_kriteria }}<br><small class="text-muted fw-normal">{{ $c->nama_kriteria }}</small></th>
                    @endforeach
                    <th width="150" class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kandidats as $idx => $k)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="fw-bold">{{ $k->nama_kandidat }}<br><small class="text-muted fw-normal">{{ $k->nim }}</small></td>
                    @foreach($kriterias as $c)
                        @php
                            $key = $k->id_kandidat . '-' . $c->id_kriteria;
                            $nilai = isset($evaluasis[$key]) ? $evaluasis[$key]->nilai_raw : null;
                        @endphp
                        <td class="text-center">
                            @if($nilai !== null)
                                <span class="badge bg-success fs-6">{{ $nilai }}</span>
                            @else
                                <span class="badge bg-secondary">Belum dinilai</span>
                            @endif
                        </td>
                    @endforeach
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalNilai{{ $k->id_kandidat }}">
                            <i class="bi bi-pencil-square me-1"></i> Input Nilai
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="{{ 3 + $kriterias->count() }}" class="text-center text-muted py-4">Belum ada data kandidat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Semua Modal Diletakkan Di Luar Tabel Agar Tidak Transparan/Menumpuk -->
@foreach($kandidats as $k)
<div class="modal fade" id="modalNilai{{ $k->id_kandidat }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('evaluasi.store') }}" method="POST" class="modal-content bg-white shadow">
            @csrf
            <input type="hidden" name="id_kandidat" value="{{ $k->id_kandidat }}">
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Penilaian: {{ $k->nama_kandidat }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                @foreach($kriterias as $c)
                    @php
                        $key = $k->id_kandidat . '-' . $c->id_kriteria;
                        $currentVal = isset($evaluasis[$key]) ? $evaluasis[$key]->nilai_raw : '';
                    @endphp
                    <div class="mb-3">
                        <label class="form-label fw-semibold">
                            [{{ $c->kode_kriteria }}] {{ $c->nama_kriteria }}
                            <span class="badge {{ $c->atribut == 'benefit' ? 'bg-success' : 'bg-danger' }} ms-1">{{ $c->atribut }}</span>
                        </label>

                        @if($c->subKriteria->count() > 0)
                            <select name="nilai[{{ $c->id_kriteria }}]" class="form-select" required>
                                <option value="">-- Pilih Skala Penilaian --</option>
                                @foreach($c->subKriteria as $sub)
                                    <option value="{{ $sub->nilai }}" {{ $currentVal == $sub->nilai ? 'selected' : '' }}>
                                        {{ $sub->keterangan }} (Nilai: {{ $sub->nilai }})
                                    </option>
                                @endforeach
                            </select>
                        @else
                            <input type="number" step="0.01" name="nilai[{{ $c->id_kriteria }}]" class="form-control" value="{{ $currentVal }}" placeholder="Masukkan nilai angka" required>
                        @endif
                    </div>
                @endforeach
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Nilai</button>
            </div>
        </form>
    </div>
</div>
@endforeach
@endsection