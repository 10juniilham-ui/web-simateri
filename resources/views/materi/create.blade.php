@extends('layouts.app')

@section('title', 'Upload Materi Baru')

@section('content')
    <div class="mb-3">
        <h4 class="fw-bold text-dark mb-0">Form Upload Materi Pembelajaran</h4>
        <small class="text-muted">Unggah dokumen modul, slide presentasi, atau latihan soal baru.</small>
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
            <form action="{{ route('materi.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Mata Pelajaran</label>
                        <select name="mata_pelajaran_id" class="form-select" required>
                            <option value="">-- Pilih Mata Pelajaran --</option>
                            @foreach ($mapels as $mp)
                                <option value="{{ $mp->id }}" {{ old('mata_pelajaran_id') == $mp->id ? 'selected' : '' }}>
                                    {{ $mp->kode_mapel }} - {{ $mp->nama_mapel }} ({{ $mp->kelas }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Kategori Materi</label>
                        <select name="kategori_id" class="form-select" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($kategoris as $kt)
                                <option value="{{ $kt->id }}" {{ old('kategori_id') == $kt->id ? 'selected' : '' }}>
                                    {{ $kt->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Judul Materi</label>
                    <input type="text" name="judul_materi" class="form-control" placeholder="Masukkan judul materi pembelajaran" value="{{ old('judul_materi') }}" required>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Deskripsi / Ringkasan Materi</label>
                    <textarea name="deskripsi" class="form-control" rows="3" placeholder="Tuliskan penjelasan singkat mengenai materi ini...">{{ old('deskripsi') }}</textarea>
                </div>

                <div class="mb-4">
                    <label class="form-label fw-semibold">File Materi (PDF, DOCX, PPTX, ZIP, JPG/PNG - Maks. 10MB)</label>
                    <input type="file" name="file_materi" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-success rounded-pill px-4">Simpan & Upload</button>
                <a href="{{ route('materi.index') }}" class="btn btn-secondary rounded-pill px-4">Kembali</a>
            </form>
        </div>
    </div>
@endsection