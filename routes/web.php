<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\JenisController;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PenjualanController;
use App\Http\Controllers\Detail_PenjualanController;
use App\Http\Controllers\AuthController;




// Route::get('/', function () {
//     return redirect()->route('home.dashboard');
// })->name('root');

Route::get('/', function () {
  return view('Auth.login');

  });

Route::get('/login', [AuthController::class, 'showlogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

route::middleware(['Auth'])->group(function(){


});
//dashboard
// Route::get('/', [DashboardController::class, 'index']);
Route::get('/dashboard', [DashboardController::class, 'index'])->name('home.dashboard');

// ===================
// Routes User
// ===================
Route::get('user', [UserController::class, 'index'])->name('user.index');
Route::get('user/create', [UserController::class, 'create'])->name('user.create');
Route::post('user', [UserController::class, 'store'])->name('user.store');
Route::get('user/{user}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('user/{user}', [UserController::class, 'update'])->name('user.update');
Route::delete('user/{user}', [UserController::class, 'destroy'])->name('user.destroy');

// ===================
// Routes Jenis
// ===================
Route::get('jenis', [JenisController::class, 'index'])->name('jenis.index');
Route::get('jenis/create', [JenisController::class, 'create'])->name('jenis.create');
Route::post('jenis', [JenisController::class, 'store'])->name('jenis.store');
Route::get('jenis/{jenis}/edit', [JenisController::class, 'edit'])->name('jenis.edit');
Route::put('jenis/{jenis}', [JenisController::class, 'update'])->name('jenis.update');
Route::delete('jenis/{jenis}', [JenisController::class, 'destroy'])->name('jenis.destroy');

// ===================
// Routes Barang
// ===================
Route::get('barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('barang/create', [BarangController::class, 'create'])->name('barang.create');
Route::post('barang', [BarangController::class, 'store'])->name('barang.store');
Route::get('barang/{barang}/edit', [BarangController::class, 'edit'])->name('barang.edit');
Route::put('barang/{barang}', [BarangController::class, 'update'])->name('barang.update');
Route::delete('barang/{barang}', [BarangController::class, 'destroy'])->name('barang.destroy');

// ===================
// Routes Penjualan
// ===================
Route::get('penjualan', [PenjualanController::class, 'index'])->name('penjualan.index');
Route::get('penjualan/create', [PenjualanController::class, 'create'])->name('penjualan.create');
Route::post('penjualan', [PenjualanController::class, 'store'])->name('penjualan.store');
// Route untuk menampilkan halaman checkout
Route::get('/penjualan/{id_penjualan}/checkout',[PenjualanController::class, 'checkout'])->name('detail_penjualan.checkout');
// Route untuk menyimpan data checkout
Route::post('/penjualan/{id_penjualan}/checkout',[PenjualanController::class, 'checkoutStore'])->name('detail_penjualan.checkout.store');

// Route untuk menampilkan halaman cetak struk
Route::get('/penjualan/{id_penjualan}/cetak-struk', [PenjualanController::class, 'cetakStruk'])->name('penjualan.cetak_struk');



Route::get('detail_penjualan/{id_penjualan}', [Detail_PenjualanController::class, 'index'])->name('detail_penjualan.index');
Route::get('detail_penjualan/create/{id_penjualan}',[Detail_PenjualanController::class, 'create'])->name('detail_penjualan.create');
Route::post('detail_penjualan', [Detail_PenjualanController::class, 'store'])->name('detail_penjualan.store');


