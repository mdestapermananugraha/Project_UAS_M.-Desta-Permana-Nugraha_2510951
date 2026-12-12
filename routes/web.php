<?php

use App\Http\Controllers\Admin\AlatController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PinjamController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'beranda'])->name('beranda');

Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('katalog');
})->middleware('auth')->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/katalog', [HomeController::class, 'katalog'])->name('katalog');
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('alat', AlatController::class);
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
    Route::patch('/peminjaman/{peminjaman}/kembalikan', [PeminjamanController::class, 'kembalikan'])->name('peminjaman.kembalikan');
});

Route::middleware(['auth', 'role:user'])->group(function () {
    Route::get('/keranjang', [PinjamController::class, 'keranjang'])->name('user.keranjang');
    Route::post('/keranjang/tambah/{alat}', [PinjamController::class, 'tambahKeranjang'])->name('user.keranjang.tambah');
    Route::delete('/keranjang/hapus/{id}', [PinjamController::class, 'hapusKeranjang'])->name('user.keranjang.hapus');
    Route::post('/pinjam/ajukan', [PinjamController::class, 'ajukanPinjam'])->name('user.ajukan');
});

require __DIR__ . '/auth.php';