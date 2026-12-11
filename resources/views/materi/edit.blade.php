@extends('layouts.app')

@section('title', 'Edit Materi')

@section('content')
    <div class="mb-3">
        <h4 class="fw-bold text-dark mb-0">Form Edit Materi Pembelajaran</h4>
        <small class="text-muted">Perbarui informasi atau ganti file dokumen materi.</small>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="card card-modern">
        <div class="card-body p-4">
            <form action="{{ route('materi.update', $materi->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" class="form-select" required>
                            @foreach ($mapels as $mp)
                                <option value="{{ $mp->id }}" {{ $materi->mata_pelajaran_id == $mp->id ? 'selected' : '' }}>
                                    {{ $mp->kode_mapel }} - {{ $mp->nama_mapel }} ({{ $mp->kelas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori Materi</label>
                        <select name="kategori_id" class="form-select" required>
                            @foreach ($kategoris as $kt)
                                <option value="{{ $kt->id }}" {{ $materi->kategori_id == $kt->id ? 'selected' : '' }}>
                                    {{ $kt->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Materi</label>
                    <input type="text" name="judul_materi" class="form-control" value="{{ old('judul_materi', $materi->judul_materi) }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi / Ringkasan Materi</label>
                    <textarea name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $materi->deskripsi) }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">Ganti File Materi (Kosongkan jika tidak ingin mengganti file)</label>
                    <input type="file" name="file_materi" class="form-control">
                    <div class="mt-2">
                        <small class="text-muted">File saat ini: </small>
                        <a href="{{ asset('storage/' . $materi->file_materi) }}" target="_blank" class="text-success fw-semibold">Lihat File Saat Ini</a>
                    </div>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4">Simpan Perubahan</button>
                <a href="{{ route('materi.index') }}" class="btn btn-secondary rounded-pill px-4">Kembali</a>
            </form>
        </div>
    </div>
@endsection