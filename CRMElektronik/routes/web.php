<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DistributorController;
use App\Http\Controllers\JenistransaksiController;
use App\Http\Controllers\KonsumenController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\PoinController;
use App\Http\Controllers\RiwayatTransaksiController;
use App\Http\Controllers\SarankritikController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\TukarpoinController;
use Database\Factories\PelangganFactory;
use Illuminate\Support\Facades\Route;



/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/login', function () {
  return view('auth.login');
});
Route::get('/register', function () {
  return view('auth.register');
});

Route::get('/', [DashboardController::class, 'index']);
Route::resource('/pelanggan', PelangganController::class);
Route::resource('/konsumen', KonsumenController::class);
Route::resource('/distributor', DistributorController::class);
Route::resource('/barang', BarangController::class);

Route::resource('/transaksi', TransaksiController::class);
Route::get('/transaksi/barang/{id}', [transaksiController::class, 'getBarang']);

Route::get('/riwayat_trans_pelanggan', [RiwayatTransaksiController::class, 'transPelanggan']);
Route::get('/riwayat_trans_pelanggan/show', [RiwayatTransaksiController::class, 'showPelanggan']);
Route::get('/riwayat_trans_konsumen', [RiwayatTransaksiController::class, 'transKonsumen']);
Route::get('/riwayat_trans_konsumen/show', [RiwayatTransaksiController::class, 'showKonsumen']);

Route::resource('/jenis_transaksi', JenistransaksiController::class);
Route::resource('/poin', PoinController::class);
Route::resource('/penukaran_poin', TukarpoinController::class);
Route::resource('/saran_kritik', SarankritikController::class);
Route::resource('/admin', AdminController::class);
Route::resource('/user', UserController::class);