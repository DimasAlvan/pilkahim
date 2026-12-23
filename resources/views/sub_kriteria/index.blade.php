@extends('layouts.app')

@section('title', 'Sub-Kriteria')
@section('page-title', 'Skala Penilaian & Sub-Kriteria')

@section('content')
@forelse($kriterias as $kriteria)
<div class="card p-4 mb-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h6 class="fw-bold mb-0 text-primary">
            [{{ $kriteria->kode_kriteria }}] {{ $kriteria->nama_kriteria }} 
            <span class="badge bg-secondary ms-2">Bobot: {{ $kriteria->bobot }}</span>
        </h6>
        <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#modalSub{{ $kriteria->id_kriteria }}">
            <i class="bi bi-plus-circle me-1"></i> Tambah Skala
        </button>
    </div>

    <table class="table table-sm table-bordered align-middle mb-0">
        <thead class="table-light">
            <tr>
                <th>Keterangan / Rentang Penilaian</th>
                <th width="120">Nilai Bobot</th>
                <th width="80">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($kriteria->subKriteria as $sub)
            <tr>
                <td>{{ $sub->keterangan }}</td>
                <td class="fw-bold">{{ $sub->nilai }}</td>
                <td>
                    <form action="{{ route('sub-kriteria.destroy', $sub->id_sub) }}" method="POST" onsubmit="return confirm('Hapus skala ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                    </form>
                </td>
            </tr>
            @empty
            <tr><td colspan="3" class="text-center text-muted small">Belum ada skala sub-kriteria.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Modal Tambah Sub -->
<div class="modal fade" id="modalSub{{ $kriteria->id_kriteria }}" tabindex="-1">
    <div class="modal-dialog">
        <form action="{{ route('sub-kriteria.store') }}" method="POST" class="modal-content">
            @csrf
            <input type="hidden" name="id_kriteria" value="{{ $kriteria->id_kriteria }}">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Skala: {{ $kriteria->nama_kriteria }}</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Keterangan Skala</label>
                    <input type="text" name="keterangan" class="form-control" placeholder="Contoh: Sangat Baik / IPK > 3.75" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nilai Angka (Contoh: 1 s.d. 5)</label>
                    <input type="number" name="nilai" class="form-control" placeholder="5" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@empty
<div class="alert alert-info">Silakan tambahkan data Kriteria terlebih dahulu.</div>
@endforelse
@endsection