@extends('layouts.app')

@section('title', 'Mata Pelajaran')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Data Mata Pelajaran</h4>
            <small class="text-muted">Kelola daftar mata pelajaran dan tingkat kelas.</small>
        </div>
        <button class="btn btn-success rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg me-1"></i> Tambah Mata Pelajaran
        </button>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $err)
                    <li>{{ $err }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-modern mb-3">
        <div class="card-body">
            <form action="{{ route('mapel.index') }}" method="GET" class="row g-2">
                <div class="col-md-9">
                    <input type="text" name="search" class="form-control" placeholder="Cari kode, nama mata pelajaran, atau kelas..." value="{{ $search }}">
                </div>
                <div class="col-md-3 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">Cari</button>
                    <a href="{{ route('mapel.index') }}" class="btn btn-outline-secondary">Reset</a>
                </div>
            </form>
        </div>
    </div>

    <div class="card card-modern">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>No</th>
                            <th>Kode Mapel</th>
                            <th>Nama Mata Pelajaran</th>
                            <th>Kelas</th>
                            <th>Jumlah Materi</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($mapels as $index => $m)
                            <tr>
                                <td>{{ $mapels->firstItem() + $index }}</td>
                                <td><span class="badge bg-warning text-dark">{{ $m->kode_mapel }}</span></td>
                                <td class="fw-semibold">{{ $m->nama_mapel }}</td>
                                <td>{{ $m->kelas }}</td>
                                <td><span class="badge bg-success-subtle text-success">{{ $m->materis->count() }} Materi</span></td>
                                <td class="text-center">
                                    <button class="btn btn-warning btn-sm" data-bs-toggle="modal" data-bs-target="#modalEdit{{ $m->id }}">Edit</button>
                                    <form action="{{ route('mapel.destroy', $m->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus mata pelajaran ini? Semua materi terkait juga akan terhapus.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>

                            <div class="modal fade" id="modalEdit{{ $m->id }}" tabindex="-1">
                                <div class="modal-dialog">
                                    <form action="{{ route('mapel.update', $m->id) }}" method="POST" class="modal-content">
                                        @csrf
                                        @method('PUT')
                                        <div class="modal-header bg-warning">
                                            <h5 class="modal-title">Edit Mata Pelajaran</h5>
                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                        </div>
                                        <div class="modal-body">
                                            <div class="mb-3">
                                                <label class="form-label">Kode Mapel</label>
                                                <input type="text" name="kode_mapel" class="form-control" value="{{ $m->kode_mapel }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Nama Mata Pelajaran</label>
                                                <input type="text" name="nama_mapel" class="form-control" value="{{ $m->nama_mapel }}" required>
                                            </div>
                                            <div class="mb-3">
                                                <label class="form-label">Kelas</label>
                                                <input type="text" name="kelas" class="form-control" value="{{ $m->kelas }}" required>
                                            </div>
                                        </div>
                                        <div class="modal-footer">
                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center text-muted py-4">Belum ada data mata pelajaran.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $mapels->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>

    <div class="modal fade" id="modalTambah" tabindex="-1">
        <div class="modal-dialog">
            <form action="{{ route('mapel.store') }}" method="POST" class="modal-content">
                @csrf
                <div class="modal-header bg-success text-white">
                    <h5 class="modal-title">Tambah Mata Pelajaran</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="mb-3">
                        <label class="form-label">Kode Mapel</label>
                        <input type="text" name="kode_mapel" class="form-control" placeholder="Contoh: TIK-10" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Nama Mata Pelajaran</label>
                        <input type="text" name="nama_mapel" class="form-control" placeholder="Contoh: Informatika Dasar" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Kelas</label>
                        <input type="text" name="kelas" class="form-control" placeholder="Contoh: X IPA 1" required>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-success">Simpan</button>
                </div>
            </form>
        </div>
    </div>
@endsection