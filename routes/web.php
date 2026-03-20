<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\DashboardController as AdminDash;
use App\Http\Controllers\Guru\DashboardController as GuruDash;
use App\Http\Controllers\Siswa\DashboardController as SiswaDash;
use App\Http\Controllers\OrangTua\DashboardController as OrangTuaDash;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\GuruController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\MapelController;
use App\Http\Controllers\Admin\JadwalController;
use App\Http\Controllers\Admin\PresensiController;
use App\Http\Controllers\Admin\NilaiController;
use App\Http\Controllers\Admin\MateriController;
use App\Http\Controllers\Admin\TugasController;
use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\PengumumanController;
use App\Http\Controllers\Admin\PengaduanController;
use App\Http\Controllers\Admin\KalenderController;
use App\Http\Controllers\Admin\UserController;
use Illuminate\Support\Facades\Route;

/* ─────────────────────────────────────────────────────
   Landing page → handled by React SPA
   ───────────────────────────────────────────────────── */
Route::get('/', function () {
    return view('landing');
})->name('home');

/* ─────────────────────────────────────────────────────
   Setelah login → redirect berdasarkan role
   ───────────────────────────────────────────────────── */
Route::get('/redirect', function () {
    $role = auth()->user()->role;
    return match($role) {
        'admin'      => redirect()->route('admin.dashboard'),
        'guru'       => redirect()->route('guru.dashboard'),
        'siswa'      => redirect()->route('siswa.dashboard'),
        'orang_tua'  => redirect()->route('ortu.dashboard'),
        default      => redirect('/'),
    };
})->middleware('auth')->name('redirect.role');

/* Alias 'dashboard' diperlukan agar middleware guest bawaan Laravel
   tidak error saat user aktif mengakses /login  */
Route::get('/dashboard', function () {
    return redirect()->route('redirect.role');
})->middleware('auth')->name('dashboard');


/* ═══════════════════════════════════════════════════════
   ADMIN ROUTES
   ═══════════════════════════════════════════════════════ */
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard',    [AdminDash::class, 'index'])->name('dashboard');

    // Users
    Route::resource('users', UserController::class);

    // Akademik
    Route::resource('siswa',    SiswaController::class);
    Route::resource('guru',     GuruController::class);
    Route::resource('kelas',    KelasController::class);
    Route::resource('mapel',    MapelController::class);
    Route::resource('jadwal',   JadwalController::class);

    // Nilai & Presensi
    Route::resource('nilai',    NilaiController::class);
    Route::resource('presensi', PresensiController::class);

    // E-Learning
    Route::resource('materi',   MateriController::class);
    Route::resource('tugas',    TugasController::class);

    // Konten Publik
    Route::resource('berita',      BeritaController::class);
    Route::resource('pengumuman',  PengumumanController::class);

    // Pengaduan & Kalender
    Route::resource('pengaduan',   PengaduanController::class);
    Route::resource('kalender',    KalenderController::class);
});

/* ═══════════════════════════════════════════════════════
   GURU ROUTES
   ═══════════════════════════════════════════════════════ */
Route::prefix('guru')->name('guru.')->middleware(['auth', 'role:guru'])->group(function () {
    Route::get('/dashboard', [GuruDash::class, 'index'])->name('dashboard');
    Route::get('/jadwal',    [GuruDash::class, 'jadwal'])->name('jadwal');
    Route::get('/materi',    [GuruDash::class, 'materi'])->name('materi');
    Route::get('/tugas',     [GuruDash::class, 'tugas'])->name('tugas');
    Route::get('/nilai',     [GuruDash::class, 'nilai'])->name('nilai');
    Route::post('/nilai/store',    [GuruDash::class, 'storeNilai'])->name('nilai.store');
    Route::get('/presensi',        [GuruDash::class, 'presensi'])->name('presensi');
    Route::post('/presensi/store', [GuruDash::class, 'storePresensi'])->name('presensi.store');
    Route::post('/materi/store',   [GuruDash::class, 'storeMateri'])->name('materi.store');
    Route::post('/tugas/store',    [GuruDash::class, 'storeTugas'])->name('tugas.store');
});

/* ═══════════════════════════════════════════════════════
   SISWA ROUTES
   ═══════════════════════════════════════════════════════ */
Route::prefix('siswa')->name('siswa.')->middleware(['auth', 'role:siswa'])->group(function () {
    Route::get('/dashboard',   [SiswaDash::class, 'index'])->name('dashboard');
    Route::get('/jadwal',      [SiswaDash::class, 'jadwal'])->name('jadwal');
    Route::get('/materi',      [SiswaDash::class, 'materi'])->name('materi');
    Route::get('/tugas',       [SiswaDash::class, 'tugas'])->name('tugas');
    Route::post('/tugas/{tugas}/kumpul', [SiswaDash::class, 'kumpulTugas'])->name('tugas.kumpul');
    Route::get('/nilai',       [SiswaDash::class, 'nilai'])->name('nilai');
    Route::get('/presensi',    [SiswaDash::class, 'presensi'])->name('presensi');
    Route::get('/pengumuman',  [SiswaDash::class, 'pengumuman'])->name('pengumuman');
});

/* ═══════════════════════════════════════════════════════
   ORANG TUA ROUTES
   ═══════════════════════════════════════════════════════ */
Route::prefix('ortu')->name('ortu.')->middleware(['auth', 'role:orang_tua'])->group(function () {
    Route::get('/dashboard',  [OrangTuaDash::class, 'index'])->name('dashboard');
    Route::get('/nilai',      [OrangTuaDash::class, 'nilai'])->name('nilai');
    Route::get('/presensi',   [OrangTuaDash::class, 'presensi'])->name('presensi');
    Route::get('/pengumuman', [OrangTuaDash::class, 'pengumuman'])->name('pengumuman');
});

/* ─────────────────────────────────────────────────────
   Profile & Auth (Breeze)
   ───────────────────────────────────────────────────── */
Route::middleware('auth')->group(function () {
    Route::get('/profile',    [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile',  [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

/* ─────────────────────────────────────────────────────
   Catch-all: Semua route publik yang tidak dikenali
   dikembalikan ke React SPA (landing page)
   PENTING: harus di paling bawah, setelah semua route lain
   ───────────────────────────────────────────────────── */
Route::get('/{any}', function () {
    return view('landing');
})->where('any', '^(?!api|login|register|logout|admin|guru|siswa|ortu|redirect|profile|password|up).*$')
  ->name('spa.fallback');

