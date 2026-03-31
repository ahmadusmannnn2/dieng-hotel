<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\AdminBookingController;
use App\Http\Controllers\SettingController; 
use App\Http\Controllers\PengelolaController;

// --- ALUR PUBLIK (TAMU) ---
Route::get('/', [HomeController::class, 'index']);
Route::get('/kategori', [HomeController::class, 'kategori']);
Route::get('/kategori/{id}', [HomeController::class, 'kategoriDetail']);
Route::get('/kamar/{id}', [HomeController::class, 'room']);
Route::get('/pesan/{room_id}', [HomeController::class, 'formPesan']);
Route::post('/pesan', [HomeController::class, 'simpanPesanan']);
Route::get('/konfirmasi/{id}', [HomeController::class, 'konfirmasi']);

// --- ALUR LOGIN ---
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// --- ALUR ADMIN (Wajib Login) ---
Route::middleware('auth')->group(function () {

    // Fitur Kamar
    Route::get('/admin', [AdminController::class, 'index']);
    Route::get('/admin/tambah-kamar', [AdminController::class, 'create']);
    Route::post('/admin/tambah-kamar', [AdminController::class, 'store']);
    Route::get('/admin/edit-kamar/{id}', [AdminController::class, 'edit']);
    Route::put('/admin/edit-kamar/{id}', [AdminController::class, 'update']);
    Route::get('/admin/detail-kamar/{id}', [AdminController::class, 'show']);
    Route::delete('/admin/hapus-kamar/{id}', [AdminController::class, 'destroy']);
    Route::delete('/admin/hapus-foto-kamar/{id}', [AdminController::class, 'destroyRoomImage']);

    // Fitur Kategori
    Route::get('/admin/kategori', [CategoryController::class, 'index']);
    Route::get('/admin/tambah-kategori', [CategoryController::class, 'create']);
    Route::post('/admin/tambah-kategori', [CategoryController::class, 'store']);
    Route::get('/admin/edit-kategori/{id}', [CategoryController::class, 'edit']);
    Route::put('/admin/edit-kategori/{id}', [CategoryController::class, 'update']);
    Route::delete('/admin/hapus-kategori/{id}', [CategoryController::class, 'destroy']);

    // Fitur Pesanan Tamu
    Route::get('/admin/pesanan', [AdminBookingController::class, 'index']);
    Route::put('/admin/pesanan/{id}', [AdminBookingController::class, 'updateStatus']);
    Route::delete('/admin/pesanan/{id}', [AdminBookingController::class, 'destroy']);

    // --- FITUR PENGATURAN WEB ---
    Route::get('/admin/pengaturan', [SettingController::class, 'index']);
    Route::put('/admin/pengaturan', [SettingController::class, 'update']);

    // Rute Gambar Slideshow Hero (Sudah ditambahkan /admin agar tidak 404)
    Route::delete('/admin/pengaturan/hero-image/{id}', [SettingController::class, 'destroyHeroImage']);

    // Rute Destinasi Wisata
    Route::post('/admin/pengaturan/destinasi', [SettingController::class, 'storeDestination']);
    Route::put('/admin/pengaturan/destinasi/{id}', [SettingController::class, 'updateDestination']);
    Route::delete('/admin/pengaturan/destinasi/{id}', [SettingController::class, 'destroyDestination']);

    // Rute Galeri Momen Hotel
    Route::post('/admin/pengaturan/galeri', [SettingController::class, 'storeGallery']);
    Route::delete('/admin/pengaturan/galeri/{id}', [SettingController::class, 'destroyGallery']);

    // --- RUTE MANAJEMEN PENGELOLA ---
    Route::get('/admin/pengelola', [PengelolaController::class, 'index']);
    Route::post('/admin/pengelola', [PengelolaController::class, 'store']);
    Route::put('/admin/pengelola/{id}/password', [PengelolaController::class, 'updatePassword']);
    Route::delete('/admin/pengelola/{id}', [PengelolaController::class, 'destroy']);
});