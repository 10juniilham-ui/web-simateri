<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Mahasiswa - SISTEMSIAM</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

   <nav class="navbar navbar-dark bg-success px-4 py-3 shadow-sm">
        <div class="container-fluid px-0">
            <span class="navbar-brand mb-0 h1 fw-normal">SISTEMSIAM - Administrasi Mahasiswa</span>

            <div class="d-flex align-items-center gap-3">
                @auth
                    <span class="text-white">Halo, <strong>{{ Auth::user()->name }}</strong></span>
                @endauth
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-danger btn-sm">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <div class="col-md-2 bg-white border-end min-vh-100 p-4">
                <h6 class="text-muted mb-3">Menu Utama</h6>
                <ul class="nav flex-column">
                    <li class="nav-item mb-2">
                        <a href="{{ route('dashboard') }}" class="nav-link text-secondary px-0">Dashboard</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('mahasiswa.index') }}" class="nav-link fw-bold text-success px-0">Data Mahasiswa</a>
                    </li>
                    <li class="nav-item mb-2">
                        <a href="{{ route('mahasiswa.create') }}" class="nav-link text-secondary px-0">Tambah Mahasiswa</a>
                    </li>
                </ul>
            </div>

            <div class="col-md-10 p-5">
                <h3 class="mb-4 text-success">Form Edit Mahasiswa</h3>

                <div class="card border-0 shadow-sm">
                    <div class="card-body p-4">
                        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="mb-3">
                                <label for="nim" class="form-label">NIM</label>
                                <input type="text" name="nim" id="nim" class="form-control" placeholder="Masukkan NIM" value="{{ old('nim', $mahasiswa->nim) }}">
                                @error('nim')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Mahasiswa</label>
                                <input type="text" name="nama" id="nama" class="form-control" placeholder="Masukkan nama mahasiswa" value="{{ old('nama', $mahasiswa->nama) }}">
                                @error('nama')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <small class="text-muted">Pratinjau Nama: <strong id="pratinjau-nama">{{ old('nama', $mahasiswa->nama) ?: '-' }}</strong></small>
                            </div>

                            <div class="mb-3">
                                <label for="jenis_kelamin" class="form-label">Jenis Kelamin</label>
                                <select name="jenis_kelamin" id="jenis_kelamin" class="form-select">
                                    <option value="">Pilih jenis kelamin</option>
                                    <option value="Laki-laki" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                                    <option value="Perempuan" {{ old('jenis_kelamin', $mahasiswa->jenis_kelamin) == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                                </select>
                                @error('jenis_kelamin')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="program_studi_id" class="form-label">Program Studi</label>
                                <select name="program_studi_id" id="program_studi_id" class="form-select">
                                    <option value="">Pilih Program Studi</option>
                                    @foreach ($programStudi as $prodi)
                                        <option value="{{ $prodi->id }}" {{ old('program_studi_id', $mahasiswa->program_studi_id) == $prodi->id ? 'selected' : '' }}>
                                            {{ $prodi->nama_prodi }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('program_studi_id')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" name="email" id="email" class="form-control" placeholder="Masukkan email" value="{{ old('email', $mahasiswa->email) }}">
                                @error('email')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-4">
                                <label for="alamat" class="form-label">Alamat</label>
                                <textarea name="alamat" id="alamat" class="form-control" rows="3" placeholder="Masukkan alamat">{{ old('alamat', $mahasiswa->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="text-danger small">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                            <a href="{{ route('mahasiswa.index') }}" class="btn btn-secondary">Kembali</a>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        const inputNama = document.getElementById('nama');
        const pratinjauNama = document.getElementById('pratinjau-nama');

        inputNama.addEventListener('input', function() {
            pratinjauNama.textContent = this.value.trim() !== '' ? this.value : '-';
        });
    </script>
</body>
</html>