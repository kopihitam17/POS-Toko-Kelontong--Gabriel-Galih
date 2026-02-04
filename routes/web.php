<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\RiwayatTransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AnalisisController;

/* ======================
|  AUTH
|====================== */
Route::view('/', 'welcome');
Route::view('/login', 'welcome')->name('login');
Route::post('/login', [LoginController::class, 'login'])->name('login.post');
Route::post('/register', [RegisterController::class, 'register'])->name('register');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

/* ======================
|  ADMIN
|====================== */
Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        // Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

        // Kategori
        Route::controller(KategoriController::class)->prefix('kategori')->name('kategori.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

        // Produk
        Route::controller(ProdukController::class)->prefix('produk')->name('produk.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/', 'store')->name('store');
            Route::put('/{id}', 'update')->name('update');
            Route::delete('/{id}', 'destroy')->name('destroy');
        });

      // Users
        Route::controller(UserController::class)
            ->prefix('users')
            ->name('users.')
            ->group(function () {
                Route::get('/', 'index')->name('index');
                Route::post('/', 'store')->name('store');        // Tambah User
                Route::put('/{id}', 'update')->name('update');   // Edit User
                Route::delete('/{id}', 'destroy')->name('destroy'); // Hapus User
            });


        // Riwayat Transaksi - ADMIN (lengkap)
        Route::controller(RiwayatTransaksiController::class)->prefix('riwayat')->name('riwayat.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tanggal/{tanggal}', 'show')->name('show');
            Route::get('/detail/{id_transaksi}', 'detail')->name('detail');
            Route::put('/{id_transaksi}/update', 'updateTransaksi')->name('update'); // khusus admin
            Route::delete('/{id_transaksi}', 'destroy')->name('destroy');             // khusus admin
        });
    });

/* ======================
|  KASIR
|====================== */
Route::middleware(['auth', 'role:kasir'])
    ->prefix('kasir')
    ->name('kasir.')
    ->group(function () {
        // Dashboard Transaksi
        Route::controller(TransaksiController::class)->prefix('dashboard')->name('dashboard.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::post('/item', 'tambahItem')->name('item');
            Route::post('/tambah', 'tambahItem')->name('tambah');
            Route::post('/reset', 'resetTransaksi')->name('reset');
            Route::post('/simpan', 'simpanTransaksi')->name('simpan');
            Route::delete('/item/{index}', 'hapusItem')->name('hapus');
        });

        // Riwayat Transaksi - KASIR (read-only)
        Route::controller(RiwayatTransaksiController::class)->prefix('riwayat')->name('riwayat.')->group(function () {
            Route::get('/', 'index')->name('index');
            Route::get('/tanggal/{tanggal}', 'show')->name('show');
            Route::get('/detail/{id_transaksi}', 'detail')->name('detail');
        });
    });

/* ======================
|  PEMILIK
|====================== */
Route::middleware(['auth', 'role:pemilik'])
    ->prefix('pemilik')
    ->name('pemilik.')
    ->group(function () {
        Route::get('/dashboard', [LaporanController::class, 'index'])->name('dashboard');
        Route::get('/laporan/export-pdf', [LaporanController::class, 'exportPDF'])->name('laporan.pdf');
    });
