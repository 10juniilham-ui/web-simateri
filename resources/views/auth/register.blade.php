<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun - SIMATERI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            background: linear-gradient(135deg, #eef7f2 0%, #e2efe8 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
        }
        .auth-card {
            border-radius: 18px;
            overflow: hidden;
        }
        .brand-panel {
            background: linear-gradient(155deg, #198754 0%, #0f5132 100%);
            color: #fff;
        }
        .gold-badge {
            background-color: #ffc107;
            color: #143d29;
            font-weight: 700;
            font-size: 0.75rem;
        }
        .btn-simateri {
            background-color: #198754;
            border-color: #198754;
            color: #fff;
            font-weight: 600;
            padding: 11px;
            border-radius: 10px;
        }
        .btn-simateri:hover {
            background-color: #146c43;
            color: #fff;
        }
    </style>
</head>
<body>
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-lg-10 col-xl-9">
                <div class="card border-0 shadow-lg auth-card">
                    <div class="row g-0">
                        <!-- Panel Kiri: Branding -->
                        <div class="col-md-5 brand-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge gold-badge px-3 py-2 rounded-pill mb-3">REGISTRASI PENGGUNA</span>
                                <h2 class="fw-bold mb-2">SIMATERI</h2>
                                <p class="text-white-50 small mb-4">
                                    Daftarkan akun Anda untuk mulai mengelola mata pelajaran, kategori, dan mengunggah dokumen materi pembelajaran.
                                </p>

                                <div class="p-3 rounded-3" style="background: rgba(255,255,255,0.1);">
                                    <small class="text-warning fw-bold d-block mb-1"><i class="bi bi-shield-check me-1"></i> Keamanan Akun</small>
                                    <small class="text-white-50">Password dienkripsi otomatis dengan Bcrypt dan dilindungi middleware autentikasi.</small>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top border-white border-opacity-25">
                                <small class="text-white-50 d-block">Proyek UAS Pemrograman Web</small>
                                <small class="fw-semibold text-warning">PTIK • FTIK UIN Bukittinggi</small>
                            </div>
                        </div>

                        <!-- Panel Kanan: Form Register -->
                        <div class="col-md-7 bg-white p-4 p-lg-5">
                            <div class="mb-3">
                                <h4 class="fw-bold text-dark mb-1">Buat Akun Baru</h4>
                                <p class="text-muted small mb-0">Lengkapi data diri di bawah ini untuk mendaftar.</p>
                            </div>

                            @if (session('success'))
                                <div class="alert alert-success py-2 small">
                                    <i class="bi bi-check-circle me-1"></i> {{ session('success') }}
                                </div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger py-2 small">
                                    <ul class="mb-0 ps-3">
                                        @foreach ($errors->all() as $error)
                                            <li>{{ $error }}</li>
                                        @endforeach
                                    </ul>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register.process') }}">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Nama Lengkap</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-person-badge text-success"></i></span>
                                        <input type="text" name="name" class="form-control" placeholder="Contoh: Ilham Maulana" value="{{ old('name') }}" required>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold small">Username</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-at text-success"></i></span>
                                            <input type="text" name="username" class="form-control" placeholder="Username unik" value="{{ old('username') }}" required>
                                        </div>
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold small">Email</label>
                                        <div class="input-group">
                                            <span class="input-group-text bg-light"><i class="bi bi-envelope text-success"></i></span>
                                            <input type="email" name="email" class="form-control" placeholder="email@contoh.com" value="{{ old('email') }}" required>
                                        </div>
                                    </div>
                                </div>

                                <div class="row">
                                    <div class="col-md-6 mb-3">
                                        <label class="form-label fw-semibold small">Password</label>
                                        <input type="password" name="password" class="form-control" placeholder="Min. 8 karakter" required>
                                    </div>

                                    <div class="col-md-6 mb-4">
                                        <label class="form-label fw-semibold small">Konfirmasi Password</label>
                                        <input type="password" name="password_confirmation" class="form-control" placeholder="Ulangi password" required>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-simateri w-100 shadow-sm">
                                    <i class="bi bi-person-plus me-1"></i> Daftar Sekarang
                                </button>
                            </form>

                            <div class="text-center mt-3">
                                <small class="text-muted">Sudah punya akun?
                                    <a href="{{ route('login') }}" class="text-success fw-bold text-decoration-none">Masuk di sini</a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>