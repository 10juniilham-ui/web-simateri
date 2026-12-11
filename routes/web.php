<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MataPelajaranController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\MateriController;
use App\Models\MataPelajaran;
use App\Models\Kategori;
use App\Models\Materi;

// Route untuk pengguna yang belum Login
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
});

// Route untuk pengguna yang sudah Login
Route::middleware('auth')->group(function () {
    // Dashboard Dinamis + 5 Materi Terbaru
    Route::get('/', function () {
        $jumlahMapel    = MataPelajaran::count();
        $jumlahKategori = Kategori::count();$jumlahMateri   = Materi::count();
        $mapelChart     = MataPelajaran::withCount('materis')->get();$materiTerbaru  = Materi::with(['mataPelajaran', 'kategori'])->latest()->take(5)->get();

        return view('dashboard', compact('jumlahMapel', 'jumlahKategori', 'jumlahMateri', 'mapelChart', 'materiTerbaru'));
    })->name('dashboard');

    // CRUD Mata Pelajaran
    Route::get('/mapel', [MataPelajaranController::class, 'index'])->name('mapel.index');
    Route::post('/mapel', [MataPelajaranController::class, 'store'])->name('mapel.store');
    Route::put('/mapel/{id}', [MataPelajaranController::class, 'update'])->name('mapel.update');
    Route::delete('/mapel/{id}', [MataPelajaranController::class, 'destroy'])->name('mapel.destroy');

    // CRUD Kategori
    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::put('/kategori/{id}', [KategoriController::class, 'update'])->name('kategori.update');
    Route::delete('/kategori/{id}', [KategoriController::class, 'destroy'])->name('kategori.destroy');

    // CRUD Materi Pembelajaran + Upload File + Cetak PDF
    Route::get('/materi', [MateriController::class, 'index'])->name('materi.index');
    Route::get('/materi/tambah', [MateriController::class, 'create'])->name('materi.create');
    Route::post('/materi', [MateriController::class, 'store'])->name('materi.store');
    Route::get('/materi/{id}/edit', [MateriController::class, 'edit'])->name('materi.edit');
    Route::put('/materi/{id}', [MateriController::class, 'update'])->name('materi.update');
    Route::delete('/materi/{id}', [MateriController::class, 'destroy'])->name('materi.destroy');
    Route::get('/materi/cetak-pdf', [MateriController::class, 'cetakPdf'])->name('materi.cetak_pdf');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});