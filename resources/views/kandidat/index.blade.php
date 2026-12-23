@extends('layouts.app')

@section('title', 'Data Kandidat')
@section('page-title', 'Data Alternatif / Kandidat Ketua Himpunan')

@section('content')
<div class="d-flex justify-content-end mb-3">
    <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#modalTambahKandidat">
        <i class="bi bi-person-plus-fill me-1"></i> Tambah Kandidat
    </button>
</div>

<div class="card p-4">
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>NIM</th>
                    <th>Nama Kandidat</th>
                    <th>Jurusan / Prodi</th>
                    <th>Ringkasan Visi & Misi</th>
                    <th width="130">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($kandidats as $idx => $k)
                <tr>
                    <td>{{ $idx + 1 }}</td>
                    <td class="fw-semibold">{{ $k->nim }}</td>
                    <td class="fw-bold text-primary">{{ $k->nama_kandidat }}</td>
                    <td>{{ $k->jurusan }}</td>
                    <td class="small text-muted">{{ Str::limit($k->visi_misi, 80) }}</td>
                    <td>
                        <button type="button" class="btn btn-sm btn-warning" data-bs-toggle="modal" data-bs-target="#modalEditKandidat{{ $k->id_kandidat }}">
                            <i class="bi bi-pencil"></i>
                        </button>
                        <form action="{{ route('kandidat.destroy', $k->id_kandidat) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus kandidat ini?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data kandidat calon ketua himpunan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Semua Modal Edit Di Luar Tabel -->
@foreach($kandidats as $k)
<div class="modal fade" id="modalEditKandidat{{ $k->id_kandidat }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kandidat.update', $k->id_kandidat) }}" method="POST" class="modal-content bg-white shadow">
            @csrf @method('PUT')
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Edit Kandidat</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" value="{{ $k->nim }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap Kandidat</label>
                    <input type="text" name="nama_kandidat" class="form-control" value="{{ $k->nama_kandidat }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jurusan / Program Studi</label>
                    <input type="text" name="jurusan" class="form-control" value="{{ $k->jurusan }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Visi & Misi</label>
                    <textarea name="visi_misi" class="form-control" rows="3">{{ $k->visi_misi }}</textarea>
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
<div class="modal fade" id="modalTambahKandidat" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('kandidat.store') }}" method="POST" class="modal-content bg-white shadow">
            @csrf
            <div class="modal-header bg-light">
                <h5 class="modal-title fw-bold">Tambah Kandidat Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label">NIM</label>
                    <input type="text" name="nim" class="form-control" placeholder="202401001" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Nama Lengkap Kandidat</label>
                    <input type="text" name="nama_kandidat" class="form-control" placeholder="Nama Mahasiswa" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Jurusan / Program Studi</label>
                    <input type="text" name="jurusan" class="form-control" placeholder="Ilmu Komputer / AI" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Visi & Misi</label>
                    <textarea name="visi_misi" class="form-control" rows="3" placeholder="Tuliskan visi dan misi kandidat..."></textarea>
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