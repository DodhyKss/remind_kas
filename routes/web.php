<?php

use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\Bendahara\BendaharaController;
use App\Http\Controllers\Siswa\SiswaController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

Route::get('/', function () {
    return view('auth.login');
})->name('auth.login.page');

// ============================ ROUTE AUTH =============================
Route::get('auth/register', [AuthController::class, 'registerPage'])->name('auth.register.page');
Route::post('auth/register/proses', [AuthController::class, 'prosesRegister'])->name('auth.register.proses');
Route::post('auth/login/proses', [AuthController::class, 'prosesLogin'])->name('auth.login.proses');
Route::post('auth/logout', [AuthController::class, 'logout'])->name('auth.logout');

// ============================ ROUTE BENDAHARA =========================
Route::get('bendahara/dashboard', [BendaharaController::class, 'dashboardBendaharaPage'])->name('bendahara.dashboard.page');
Route::get('bendahara/bayar-kas', [BendaharaController::class, 'bayarKasPage'])->name('bendahara.bayar-kas.page');
Route::get('bendahara/laporan-pembayaran-kas', [BendaharaController::class, 'laporanPembayaranKasPage'])->name('bendahara.laporan-pembayaran-kas.page');
Route::get('bendahara/daftar-pembayaran', [BendaharaController::class, 'daftarPembayaranPage'])->name('bendahara.daftar-pembayaran.page');
Route::post('bendahara/daftar-pembayaran/terima/{id}', [BendaharaController::class, 'terimaPembayaranAct'])->name('bendahara.bayar-kas.terima');
Route::post('bendahara/daftar-pembayaran/tolak/{id}', [BendaharaController::class, 'tolakPembayaranAct'])->name('bendahara.bayar-kas.tolak');
Route::get('bendahara/daftar-anggota', [BendaharaController::class, 'daftarAnggotaPage'])->name('bendahara.daftar-anggota.page');
Route::get('bendahara/buku-kas', [BendaharaController::class, 'bukuKasKelasPage'])->name('bendahara.buku-kas.page');
Route::post('bendahara/buku-kas/pemasukan', [BendaharaController::class, 'tambahPemasukanAct'])->name('bendahara.buku-kas.pemasukan.act');
Route::post('bendahara/buku-kas/pengeluaran', [BendaharaController::class, 'tambahPengeluaranAct'])->name('bendahara.buku-kas.pengeluaran.act');

Route::get('bendahara/laporan-pemasukan', [BendaharaController::class, 'laporanPemasukanPage'])->name('bendahara.laporan-pemasukan.page');
Route::get('bendahara/laporan-pengeluaran', [BendaharaController::class, 'laporanPengeluaranPage'])->name('bendahara.laporan-pengeluaran.page');

Route::get('bendahara/notifikasi', [BendaharaController::class, 'notifikasiPage'])->name('bendahara.notifikasi.page');
Route::post('bendahara/notifikasi/simpan', [BendaharaController::class, 'simpanNotifikasiAct'])->name('bendahara.notifikasi.simpan');
Route::post('bendahara/notifikasi/hapus/{id}', [BendaharaController::class, 'hapusNotifikasiAct'])->name('bendahara.notifikasi.hapus');

Route::get('bendahara/profile', [BendaharaController::class, 'profilePage'])->name('bendahara.profile.page');
Route::post('bendahara/profile/update', [BendaharaController::class, 'updateProfileAct'])->name('bendahara.profile.update');
Route::post('bendahara/bayar-kas/proses', [BendaharaController::class, 'bayarKasAct'])->name('bendahara.bayar-kas.proses');

// ============================ ROUTE SISWA =============================
Route::get('siswa/dashboard', [SiswaController::class, 'dashboardSiswaPage'])->name('siswa.dashboard.page');
Route::post('siswa/bayar-kas/proses', [SiswaController::class, 'bayarKasAct'])->name('siswa.bayar-kas.proses');
Route::get('siswa/bayar-kas', [SiswaController::class, 'bayarKasPage'])->name('siswa.bayar-kas.page');
Route::get('siswa/laporan-pembayaran-kas', [SiswaController::class, 'laporanPembayaranKasPage'])->name('siswa.laporan-pembayaran-kas.page');
Route::get('siswa/profile', [SiswaController::class, 'profilePage'])->name('siswa.profile.page');
Route::post('siswa/profile/update', [SiswaController::class, 'updateProfileAct'])->name('siswa.profile.update');
