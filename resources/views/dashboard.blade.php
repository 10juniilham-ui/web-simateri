@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <!-- Hero Banner -->
    <div class="card card-modern mb-4 text-white overflow-hidden" style="background: linear-gradient(120deg, #198754 0%, #0f5132 100%);">
        <div class="card-body p-4 d-flex flex-column flex-md-row justify-content-between align-items-md-center">
            <div>
                <span class="badge bg-warning text-dark fw-bold mb-2">PANEL KENDALI BAHAN AJAR</span>
                <h3 class="fw-bold mb-1">Halo, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-white-50 mb-0">Kelola distribusi modul, slide presentasi, dan bank soal pembelajaran dalam satu tempat.</p>
            </div>
            <div class="mt-3 mt-md-0">
                <a href="{{ route('materi.index') }}" class="btn btn-warning fw-bold px-4 py-2 rounded-pill shadow-sm">
                    <i class="bi bi-folder2-open me-1"></i> Lihat Semua Materi
                </a>
            </div>
        </div>
    </div>

    <!-- 3 Kartu Statistik Modern -->
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="card card-modern h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Mata Pelajaran</span>
                        <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $jumlahMapel }}</h2>
                        <small class="text-success"><i class="bi bi-check-circle-fill"></i> Terdaftar aktif</small>
                    </div>
                    <div class="rounded-4 bg-warning-subtle text-warning p-3 fs-2">
                        <i class="bi bi-book-half"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-modern h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Kategori Bahan Ajar</span>
                        <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $jumlahKategori }}</h2>
                        <small class="text-success"><i class="bi bi-tags-fill"></i> Jenis klasifikasi</small>
                    </div>
                    <div class="rounded-4 bg-success-subtle text-success p-3 fs-2">
                        <i class="bi bi-collection-fill"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card card-modern h-100">
                <div class="card-body p-4 d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-muted small fw-semibold text-uppercase">Dokumen Materi</span>
                        <h2 class="fw-bold mb-0 mt-1 text-dark">{{ $jumlahMateri }}</h2>
                        <small class="text-primary"><i class="bi bi-cloud-check-fill"></i> Tersimpan di server</small>
                    </div>
                    <div class="rounded-4 bg-primary-subtle text-primary p-3 fs-2">
                        <i class="bi bi-file-earmark-pdf-fill"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Grafik & Materi Terbaru -->
    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card card-modern h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-bar-chart-line-fill text-success me-2"></i>Distribusi Materi per Mata Pelajaran</h6>
                </div>
                <div class="card-body px-4 pb-4">
                    <canvas id="materiChart" height="140"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card card-modern h-100">
                <div class="card-header bg-white border-0 pt-4 px-4 d-flex justify-content-between align-items-center">
                    <h6 class="fw-bold mb-0 text-dark"><i class="bi bi-clock-history text-warning me-2"></i>Materi Terbaru Diunggah</h6>
                    <a href="{{ route('materi.index') }}" class="small text-success text-decoration-none fw-semibold">Semua →</a>
                </div>
                <div class="card-body px-4">
                    @forelse ($materiTerbaru as $mt)
                        <div class="d-flex align-items-center justify-content-between py-2 border-bottom">
                            <div>
                                <div class="fw-semibold small text-dark">{{ Str::limit($mt->judul_materi, 32) }}</div>
                                <small class="text-muted">{{ $mt->mataPelajaran->nama_mapel }} • <span class="text-success">{{ $mt->kategori->nama_kategori }}</span></small>
                            </div>
                            <a href="{{ asset('storage/' . $mt->file_materi) }}" target="_blank" class="btn btn-sm btn-light text-success" title="Buka File">
                                <i class="bi bi-download"></i>
                            </a>
                        </div>
                    @empty
                        <div class="text-center text-muted py-5">
                            <i class="bi bi-inbox fs-1 d-block mb-2"></i>
                            <small>Belum ada materi yang diunggah.</small>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('materiChart');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: {!! json_encode($mapelChart->pluck('nama_mapel')) !!},
            datasets: [{
                label: 'Jumlah Materi',
                data: {!! json_encode($mapelChart->pluck('materis_count')) !!},
                backgroundColor: 'rgba(25, 135, 84, 0.85)',
                borderColor: '#ffc107',
                borderWidth: 2,
                borderRadius: 8,
                barThickness: 32
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } },
            scales: {
                y: { beginAtZero: true, ticks: { stepSize: 1 } },
                x: { grid: { display: false } }
            }
        }
    });
</script>
@endpush