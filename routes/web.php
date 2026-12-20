
<?php

use App\Http\Controllers\KasirCermatController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('dashboard'));

Route::get('/dashboard', [KasirCermatController::class, 'dashboard'])
    ->name('dashboard');

Route::get('/produk', [KasirCermatController::class, 'produk'])
    ->name('produk');

Route::get('/kategori', [KasirCermatController::class, 'kategori'])
    ->name('kategori');

Route::get('/transaksi', [KasirCermatController::class, 'transaksi'])
    ->name('transaksi');

Route::post('/transaksi', [KasirCermatController::class, 'simpanTransaksi'])
    ->name('transaksi.simpan');

Route::get('/riwayat', [KasirCermatController::class, 'riwayat'])
    ->name('riwayat');

Route::get('/laporan', [KasirCermatController::class, 'laporan'])
    ->name('laporan');
