<?php

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\ArsipController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Mahasiswa\NotifikasiController;
use App\Http\Controllers\Mahasiswa\DashboardController as MahasiswaDashboardController;
use App\Http\Controllers\Mahasiswa\LaporanController;
use Illuminate\Support\Facades\Route;

// Halaman awal: arahkan sesuai status login & role
Route::get('/', function () {
    $user = auth()->user();

    if (! $user) {
        return redirect()->route('login');
    }

    return redirect()->route($user->isAdmin() ? 'admin.dashboard' : 'mahasiswa.dashboard');
});

// Hanya untuk tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

// Area mahasiswa
Route::middleware(['auth', 'role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
    Route::get('dashboard', [MahasiswaDashboardController::class, 'index'])->name('dashboard');
    Route::resource('laporan', LaporanController::class);
    Route::get('notifikasi', [NotifikasiController::class, 'index'])->name('notifikasi.index');
});

// Area admin
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('laporan', AdminLaporanController::class)->only(['index', 'show', 'destroy']);
    Route::patch('laporan/{laporan}/status', [AdminLaporanController::class, 'updateStatus'])->name('laporan.status');
    Route::post('laporan/{laporan}/tanggapan', [AdminLaporanController::class, 'storeTanggapan'])->name('laporan.tanggapan');

    // Arsip: daftar + arsipkan + pulihkan
    Route::get('arsip', [ArsipController::class, 'index'])->name('arsip.index');
    Route::post('arsip', [ArsipController::class, 'store'])->name('arsip.store');
    Route::delete('arsip/{arsip}', [ArsipController::class, 'destroy'])->name('arsip.destroy');
});