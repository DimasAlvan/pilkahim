@extends('layouts.app')

@section('title', 'Data Kriteria')
@section('page-title', 'Master Data Kriteria & Bobot')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <div>
        <span class="badge {{ round($totalBobot, 2) == 1.00 ? 'bg-success' : 'bg-warning text-dark' }} fs-6">
            Total Bobot Saat Ini: {{ number_format($totalBobot, 2) }} / 1.00
        </span>
    </div>
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambah">
        <i class="bi bi-plus-circle me-1"></i> Tambah Kriteria
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Kode</th>
                    <th>Nama Kriteria</th>
                    <th>Bobot</th>
                    <th>Atribut</th>
                    <th width="150">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kriterias as $item)
                <tr>
                    <td class="fw-bold">{{ $item->kode_kriteria }}</td>
                    <td>{{ $item->nama_kriteria }}</td>
                    <td>{{ $item->bobot }}</td>
                    <td>
                        <span class="badge {{ $item->atribut == 'benefit' ? 'bg-success' : 'bg-danger' }} text-uppercase">
                            {{ $item->atribut }}
                        </span>
                    </td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $item->id_kriteria }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('kriteria.destroy', $item->id_kriteria) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kriteria ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada data kriteria.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Semua Modal Edit Di Luar Tabel -->
@foreach($kriterias as $item)
<div class="modal fade" id="modalEdit{{ $item->id_kriteria }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kriteria.update', $item->id_kriteria) }}" method="POST" class="modal-content bg-white shadow">
            @csrf @method('PUT')
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Edit Kriteria</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria" class="form-control" value="{{ $item->kode_kriteria }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria" class="form-control" value="{{ $item->nama_kriteria }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bobot (Contoh: 0.25)</label>
                    <input type="number" step="0.01" name="bobot" class="form-control" value="{{ $item->bobot }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Atribut</label>
                    <select name="atribut" class="form-select" required>
                        <option value="benefit" {{ $item->atribut == 'benefit' ? 'selected' : '' }}>Benefit (Semakin besar semakin baik)</option>
                        <option value="cost" {{ $item->atribut == 'cost' ? 'selected' : '' }}>Cost (Semakin kecil semakin baik)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            </div>
        </form>
    </div>
</div>
@endforeach

<!-- Modal Tambah -->
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kriteria.store') }}" method="POST" class="modal-content bg-white shadow">
            @csrf
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Tambah Kriteria Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">Kode Kriteria</label>
                    <input type="text" name="kode_kriteria" class="form-control" placeholder="C1" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Kriteria</label>
                    <input type="text" name="nama_kriteria" class="form-control" placeholder="IPK Kumulatif" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Bobot (Total semua kriteria harus 1.00)</label>
                    <input type="number" step="0.01" name="bobot" class="form-control" placeholder="0.30" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Atribut</label>
                    <select name="atribut" class="form-select" required>
                        <option value="benefit">Benefit (Semakin besar semakin baik)</option>
                        <option value="cost">Cost (Semakin kecil semakin baik)</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary">Simpan</button>
            </div>
        </form>
    </div>
</div>
@endsection