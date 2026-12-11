@extends('layouts.app')

@section('title', 'Data Materi')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-3">
        <div>
            <h4 class="fw-bold text-dark mb-0">Data Materi Pembelajaran</h4>
            <small class="text-muted">Kelola dokumen materi, modul, dan bahan ajar digital.</small>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('materi.cetak_pdf', request()->query()) }}" target="_blank" class="btn btn-warning rounded-pill px-3 fw-semibold">
                <i class="bi bi-file-earmark-pdf-fill me-1"></i> Cetak Laporan PDF
            </a>
            <a href="{{ route('materi.create') }}" class="btn btn-success rounded-pill px-3">
                <i class="bi bi-cloud-arrow-up-fill me-1"></i> Upload Materi Baru
            </a>
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card card-modern mb-3">
        <div class="card-body">
            <form action="{{ route('materi.index') }}" method="GET" class="row g-2">
                <div class="col-md-4">
                    <input type="text" name="search" class="form-control" placeholder="Cari judul atau deskripsi materi..." value="{{ $search }}">
                </div>
                <div class="col-md-3">
                    <select name="mata_pelajaran_id" class="form-select">
                        <option value="">Semua Mata Pelajaran</option>
                        @foreach ($mapels as $mp)
                            <option value="{{ $mp->id }}" {{ $mapel_id == $mp->id ? 'selected' : '' }}>
                                {{ $mp->nama_mapel }} ({{ $mp->kelas }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="kategori_id" class="form-select">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kt)
                            <option value="{{ $kt->id }}" {{ $kat_id == $kt->id ? 'selected' : '' }}>
                                {{ $kt->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex gap-2">
                    <button type="submit" class="btn btn-success w-100">Filter</button>
                    <a href="{{ route('materi.index') }}" class="btn btn-outline-secondary">Reset</a>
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
                            <th>Judul Materi</th>
                            <th>Mata Pelajaran</th>
                            <th>Kategori</th>
                            <th>Pengunggah</th>
                            <th>File</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($materis as $index => $item)
                            <tr>
                                <td>{{ $materis->firstItem() + $index }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $item->judul_materi }}</div>
                                    <small class="text-muted">{{ Str::limit($item->deskripsi, 50) ?? '-' }}</small>
                                </td>
                                <td>
                                    <span class="badge bg-warning text-dark">{{ $item->mataPelajaran->kode_mapel }}</span><br>
                                    <small>{{ $item->mataPelajaran->nama_mapel }}</small>
                                </td>
                                <td><span class="badge bg-success">{{ $item->kategori->nama_kategori }}</span></td>
                                <td>{{ $item->user->name }}</td>
                                <td>
                                    <a href="{{ asset('storage/' . $item->file_materi) }}" target="_blank" class="btn btn-outline-success btn-sm rounded-pill">
                                        <i class="bi bi-download me-1"></i> Unduh
                                    </a>
                                </td>
                                <td class="text-center">
                                    <a href="{{ route('materi.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>
                                    <form action="{{ route('materi.destroy', $item->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus materi beserta filenya?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">Belum ada materi pembelajaran yang diunggah.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-3">{{ $materis->links('pagination::bootstrap-5') }}</div>
        </div>
    </div>
@endsection