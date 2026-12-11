<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Masuk - SIMATERI</title>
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
            position: relative;
        }
        .gold-badge {
            background-color: #ffc107;
            color: #143d29;
            font-weight: 700;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
        }
        .feature-item {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 10px 14px;
            font-size: 0.88rem;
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
            <div class="col-lg-9 col-xl-8">
                <div class="card border-0 shadow-lg auth-card">
                    <div class="row g-0">
                        <!-- Panel Kiri: Branding -->
                        <div class="col-md-5 brand-panel p-4 p-lg-5 d-flex flex-column justify-content-between">
                            <div>
                                <span class="badge gold-badge px-3 py-2 rounded-pill mb-3">PLATFORM AKADEMIK DIGITAL</span>
                                <h2 class="fw-bold mb-2">SIMATERI</h2>
                                <p class="text-white-50 small mb-4">
                                    Sistem Informasi Pengelolaan Materi Pembelajaran berbasis Web untuk Guru & Tenaga Pendidik.
                                </p>

                                <div class="d-flex flex-column gap-2">
                                    <div class="feature-item">
                                        <i class="bi bi-folder2-open text-warning me-2"></i> Arsip Materi Terstruktur
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-cloud-arrow-up text-warning me-2"></i> Unggah & Unduh Dokumen
                                    </div>
                                    <div class="feature-item">
                                        <i class="bi bi-file-earmark-pdf text-warning me-2"></i> Laporan Rekap PDF Otomatis
                                    </div>
                                </div>
                            </div>

                            <div class="mt-4 pt-3 border-top border-white border-opacity-25">
                                <small class="text-white-50 d-block">Proyek UAS Pemrograman Web</small>
                                <small class="fw-semibold text-warning">PTIK • FTIK UIN Bukittinggi</small>
                            </div>
                        </div>

                        <!-- Panel Kanan: Form Login -->
                        <div class="col-md-7 bg-white p-4 p-lg-5">
                            <div class="mb-4">
                                <h4 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h4>
                                <p class="text-muted small mb-0">Silakan masuk menggunakan akun operator atau guru Anda.</p>
                            </div>

                            @if ($errors->any())
                                <div class="alert alert-danger py-2 small">
                                    <i class="bi bi-exclamation-circle me-1"></i> {{ $errors->first() }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.process') }}">
                                @csrf

                                <div class="mb-3">
                                    <label class="form-label fw-semibold small">Username</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-person text-success"></i></span>
                                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" value="{{ old('username') }}" required autofocus>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label fw-semibold small">Password</label>
                                    <div class="input-group">
                                        <span class="input-group-text bg-light"><i class="bi bi-lock text-success"></i></span>
                                        <input type="password" name="password" id="loginPassword" class="form-control" placeholder="Masukkan password" required>
                                        <button class="btn btn-outline-secondary" type="button" onclick="togglePass('loginPassword', this)">
                                            <i class="bi bi-eye"></i>
                                        </button>
                                    </div>
                                </div>

                                <button type="submit" class="btn btn-simateri w-100 shadow-sm">
                                    <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard
                                </button>
                            </form>

                            <div class="text-center mt-4">
                                <small class="text-muted">Belum memiliki akun?
                                    <a href="{{ route('register') }}" class="text-success fw-bold text-decoration-none">Daftar Akun Baru</a>
                                </small>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function togglePass(inputId, btn) {
            const input = document.getElementById(inputId);
            const icon = btn.querySelector('i');
            if (input.type === 'password') {
                input.type = 'text';
                icon.classList.replace('bi-eye', 'bi-eye-slash');
            } else {
                input.type = 'password';
                icon.classList.replace('bi-eye-slash', 'bi-eye');
            }
        }
    </script>
</body>
</html>