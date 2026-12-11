<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Mahasiswa - SISTEMSIAM</title>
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
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h3 class="mb-1 text-success">Data Mahasiswa</h3>
                        <p class="text-muted mb-0">Halaman ini digunakan untuk mengelola data mahasiswa.</p>
                    </div>
                    <a href="{{ route('mahasiswa.create') }}" class="btn btn-success shadow-sm">+ Tambah Mahasiswa</a>
                </div>

                <!-- Pesan Sukses -->
                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                <!-- Form Searching dan Filtering -->
                <div class="card border-0 shadow-sm mb-4">
                    <div class="card-body">
                        <form action="{{ route('mahasiswa.index') }}" method="GET">
                            <div class="row g-2 align-items-center">
                                <div class="col-md-5">
                                    <input type="text" name="search" class="form-control" placeholder="Cari NIM atau Nama Mahasiswa..." value="{{ request('search') }}">
                                </div>

                                <div class="col-md-4">
                                    <select name="program_studi_id" class="form-select">
                                        <option value="">Semua Program Studi</option>
                                        @foreach ($programStudi as $prodi)
                                            <option value="{{ $prodi->id }}" {{ request('program_studi_id') == $prodi->id ? 'selected' : '' }}>
                                                {{ $prodi->nama_prodi }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-3 d-flex gap-2">
                                    <button type="submit" class="btn btn-success flex-fill">Cari / Filter</button>
                                    <a href="{{ route('mahasiswa.index') }}" class="btn btn-outline-secondary">Reset</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>

                <!-- Tabel Data Mahasiswa -->
                <div class="card border-0 shadow-sm">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="table-success">
                                    <tr>
                                        <th width="5%">No</th>
                                        <th>NIM</th>
                                        <th>Nama Mahasiswa</th>
                                        <th>Jenis Kelamin</th>
                                        <th>Program Studi</th>
                                        <th>Email</th>
                                        <th width="16%" class="text-center">Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($mahasiswa as $mhs)
                                        <tr>
                                            <td>{{ $mahasiswa->firstItem() + $loop->index }}</td>
                                            <td class="fw-semibold">{{ $mhs->nim }}</td>
                                            <td>{{ $mhs->nama }}</td>
                                            <td>
                                                <span class="badge {{ $mhs->jenis_kelamin == 'Laki-laki' ? 'bg-success bg-opacity-75' : 'bg-warning text-dark' }}">
                                                    {{ $mhs->jenis_kelamin }}
                                                </span>
                                            </td>
                                            <td>{{ $mhs->programStudi->nama_prodi ?? '-' }}</td>
                                            <td>{{ $mhs->email }}</td>
                                            <td class="text-center">
                                                <div class="d-flex justify-content-center gap-1">
                                                    <a href="{{ route('mahasiswa.edit', $mhs->id) }}" class="btn btn-warning btn-sm">Edit</a>

                                                    <form action="{{ route('mahasiswa.destroy', $mhs->id) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data mahasiswa ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="7" class="text-center py-4 text-muted">Data mahasiswa tidak ditemukan.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>

                        <!-- Informasi Data dan Pagination -->
                        <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                            <small class="text-muted">
                                Menampilkan {{ $mahasiswa->firstItem() ?? 0 }} sampai {{ $mahasiswa->lastItem() ?? 0 }} dari {{ $mahasiswa->total() }} data mahasiswa.
                            </small>

                            {{ $mahasiswa->links('pagination::bootstrap-5') }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>