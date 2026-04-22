<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Admin\TransaksisController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;

use App\Http\Controllers\User\TransaksiController;
use App\Http\Controllers\User\DashboardController;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    Route::get('/dashboard', [AdminDashboardController::class, 'index']);

    Route::resource('buku', BukuController::class);
    Route::resource('users', UserController::class);

    Route::resource('transaksis', TransaksisController::class)
        ->only(['index', 'show', 'destroy']);

    // custom action (ini yang bikin tetap fleksibel)
    Route::post('transaksis/{id}/approve', [TransaksisController::class, 'approve'])
        ->name('transaksis.approve');

    Route::post('transaksis/{id}/reject', [TransaksisController::class, 'reject'])
        ->name('transaksis.reject');

    Route::post('transaksis/{id}/kembalikan', [TransaksisController::class, 'kembalikan'])
        ->name('transaksis.kembalikan');
});

Route::middleware(['auth', 'role:user'])->prefix('user')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index']);


    // daftar buku
    Route::get('/buku', [TransaksiController::class, 'buku'])
        ->name('user.buku');

    // buku dipinjam
    Route::get('/transaksi', [TransaksiController::class, 'transaksi'])
        ->name('user.transaksi.index');

    // aksi
    Route::post('/pinjam/{id}', [TransaksiController::class, 'pinjam'])
        ->name('user.pinjam');

    Route::post('/kembali/{id}', [TransaksiController::class, 'kembali'])
        ->name('user.kembali');
});

require __DIR__ . '/auth.php';
