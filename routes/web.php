<?php

use App\Http\Controllers\ArtikelController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KamarHotelController;
use App\Http\Controllers\PesananKamarController;
use Illuminate\Support\Facades\Route;

// Fallback serve file lokal (jika upload jatuh ke public/uploads atau storage/app/public)
Route::get('/uploads/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('..', '', $path), '/');
    $fullPath = public_path('uploads/' . $cleanPath);

    abort_unless(is_file($fullPath), 404);

    return response()->file($fullPath);
})->where('path', '.*');

Route::get('/storage/{path}', function (string $path) {
    $cleanPath = ltrim(str_replace('..', '', $path), '/');
    $fullPath = storage_path('app/public/' . $cleanPath);

    abort_unless(is_file($fullPath), 404);

    return response()->file($fullPath);
})->where('path', '.*');

// Halaman Publik Terpisah (Tanpa Login)
Route::get('/', [KamarHotelController::class, 'beranda'])->name('home');
Route::get('/kamar', [KamarHotelController::class, 'publicIndex'])->name('kamar.publik');
Route::get('/artikel', [ArtikelController::class, 'publicIndex'])->name('artikel.publik');
Route::get('/artikel/{slug}', [ArtikelController::class, 'showPublic'])->name('artikel.detail');
Route::get('/pesan-kamar', [PesananKamarController::class, 'create'])->name('pesan.create');
Route::post('/pesan-kamar', [PesananKamarController::class, 'store'])->name('pesan.store');
Route::get('/tentang', [KamarHotelController::class, 'tentang'])->name('tentang');

// Autentikasi Login & Logout
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Halaman Backend / Admin (Wajib Login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // CRUD Data Kamar Hotel + Export PDF
    Route::get('/kamar/export-pdf', [KamarHotelController::class, 'exportPdf'])->name('kamar.pdf');
    Route::resource('kamar', KamarHotelController::class);

    // Data Pesanan Kamar + Export PDF
    Route::get('/pesanan', [PesananKamarController::class, 'index'])->name('pesanan.index');
    Route::patch('/pesanan/{pesanan}/status', [PesananKamarController::class, 'updateStatus'])->name('pesanan.status');
    Route::delete('/pesanan/{pesanan}', [PesananKamarController::class, 'destroy'])->name('pesanan.destroy');
    Route::get('/pesanan/export-pdf', [PesananKamarController::class, 'exportPdf'])->name('pesanan.pdf');

    // CRUD Artikel
    Route::resource('artikel', ArtikelController::class);
});