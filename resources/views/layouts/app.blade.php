<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'SIMATERI') - Sistem Pengelolaan Materi</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #f1f5f3;
            color: #1e293b;
        }
        /* Sidebar Gelap Modern */
        .sidebar-wrapper {
            width: 260px;
            min-height: 100vh;
            background: linear-gradient(180deg, #0d2b1d 0%, #143d29 100%);
            color: #fff;
            position: fixed;
            top: 0;
            left: 0;
            z-index: 1000;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }
        .brand-box {
            padding: 24px 22px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
        }
        .brand-icon {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #ffc107, #f59e0b);
            color: #0d2b1d;
            border-radius: 10px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.25rem;
            font-weight: bold;
        }
        .nav-menu {
            padding: 18px 14px;
        }
        .nav-label {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: rgba(255, 255, 255, 0.45);
            padding: 0 12px;
            margin-bottom: 8px;
        }
        .nav-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 11px 14px;
            color: rgba(255, 255, 255, 0.78);
            text-decoration: none;
            border-radius: 10px;
            margin-bottom: 6px;
            font-size: 0.92rem;
            font-weight: 500;
            transition: all 0.2s ease;
        }
        .nav-menu a:hover {
            background: rgba(255, 255, 255, 0.08);
            color: #fff;
            transform: translateX(3px);
        }
        .nav-menu a.active {
            background: linear-gradient(90deg, #198754 0%, #157347 100%);
            color: #fff;
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(25, 135, 84, 0.35);
            border-left: 4px solid #ffc107;
        }
        .user-footer {
            padding: 16px;
            background: rgba(0, 0, 0, 0.2);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
        /* Main Content */
        .main-content {
            margin-left: 260px;
            min-height: 100vh;
            display: flex;
            flex-direction: column;
        }
        .topbar {
            background: #ffffff;
            padding: 14px 28px;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .card-modern {
            border: none;
            border-radius: 14px;
            box-shadow: 0 2px 12px rgba(15, 23, 42, 0.04);
        }
        @media (max-width: 768px) {
            .sidebar-wrapper { position: relative; width: 100%; min-height: auto; }
            .main-content { margin-left: 0; }
        }
    </style>
</head>
<body>
    <!-- Sidebar Kiri Gelap -->
    <aside class="sidebar-wrapper">
        <div>
            <div class="brand-box d-flex align-items-center gap-3">
                <div class="brand-icon"><i class="bi bi-journal-bookmark-fill"></i></div>
                <div>
                    <h5 class="mb-0 fw-bold tracking-tight text-white">SIMATERI</h5>
                    <small class="text-white-50" style="font-size: 0.72rem;">E-Repository Bahan Ajar</small>
                </div>
            </div>

            <div class="nav-menu">
                <div class="nav-label">Navigasi Utama</div>
                <a href="{{ route('dashboard') }}" class="{{ request()->routeIs('dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i> Dashboard
                </a>
                <a href="{{ route('mapel.index') }}" class="{{ request()->routeIs('mapel.*') ? 'active' : '' }}">
                    <i class="bi bi-book-half"></i> Mata Pelajaran
                </a>
                <a href="{{ route('kategori.index') }}" class="{{ request()->routeIs('kategori.*') ? 'active' : '' }}">
                    <i class="bi bi-tags-fill"></i> Kategori Materi
                </a>
                <a href="{{ route('materi.index') }}" class="{{ request()->routeIs('materi.*') ? 'active' : '' }}">
                    <i class="bi bi-file-earmark-richtext-fill"></i> Data Materi
                </a>

                <div class="nav-label mt-4">Aksi Cepat</div>
                <a href="{{ route('materi.create') }}">
                    <i class="bi bi-cloud-arrow-up-fill text-warning"></i> Upload Materi Baru
                </a>
                <a href="{{ route('materi.cetak_pdf') }}" target="_blank">
                    <i class="bi bi-printer-fill text-info"></i> Cetak Rekap PDF
                </a>
            </div>
        </div>

        <!-- Profil & Logout di Bawah Sidebar -->
        <div class="user-footer">
            <div class="d-flex align-items-center justify-content-between">
                <div class="d-flex align-items-center gap-2">
                    <div class="rounded-circle bg-warning text-dark fw-bold d-flex align-items-center justify-content-center" style="width: 36px; height: 36px;">
                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                    </div>
                    <div style="line-height: 1.2;">
                        <div class="fw-semibold small text-white">{{ Auth::user()->name }}</div>
                        <small class="text-warning" style="font-size: 0.7rem;">{{ ucfirst(Auth::user()->role ?? 'Guru / Admin') }}</small>
                    </div>
                </div>
                <form action="{{ route('logout') }}" method="POST" class="m-0">
                    @csrf
                    <button type="submit" class="btn btn-sm btn-outline-danger border-0 text-white-50" title="Keluar">
                        <i class="bi bi-box-arrow-right fs-5"></i>
                    </button>
                </form>
            </div>
        </div>
    </aside>

    <!-- Konten Utama -->
    <div class="main-content">
        <header class="topbar">
            <div>
                <span class="text-muted small"><i class="bi bi-calendar3 me-1 text-success"></i> {{ date('d F Y') }}</span>
            </div>
            <div class="d-flex align-items-center gap-3">
                <span class="badge bg-success-subtle text-success border border-success-subtle px-3 py-2 rounded-pill">
                    <i class="bi bi-circle-fill me-1" style="font-size: 0.5rem;"></i> Sistem Aktif
                </span>
                <a href="{{ route('materi.create') }}" class="btn btn-success btn-sm rounded-pill px-3 fw-semibold">
                    <i class="bi bi-plus-lg me-1"></i> Unggah Materi
                </a>
            </div>
        </header>

        <main class="p-4">
            @yield('content')
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>