<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController as AdminAuth;
use App\Http\Controllers\User\AuthController as UserAuth;
use App\Http\Controllers\Admin\EtalaseController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BukuController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\User\AuthController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\User\LikeController;
use App\Http\Controllers\User\CommentController;
use App\Http\Controllers\User\CommentLikeController;
use App\Http\Controllers\User\ProfileController;
use App\Http\Controllers\User\TestimonialController;
use App\Http\Controllers\User\BukuController as UserBukuController;
use App\Http\Controllers\User\PaymentController;

// ================= ADMIN =================
Route::prefix('admin')->group(function () {

    Route::get('/login', [AdminAuth::class, 'loginForm'])->name('admin.login');
    Route::post('/login', [AdminAuth::class, 'login']);

    Route::middleware('role:admin')->group(function () {
        Route::get('/dashboard', [AdminAuth::class, 'dashboard']);
        Route::post('/logout', [AdminAuth::class, 'logout'])->name('admin.logout');
        Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('admin.dashboard');

        Route::get('/user', [UserController::class, 'index']);
        Route::post('/user/store', [UserController::class, 'store']);
        Route::put('/user/update/{id}', [UserController::class, 'update']);
        Route::get('/user/delete/{id}', [UserController::class, 'destroy']);
        Route::get('/user/export', [UserController::class, 'export']);

        Route::get('/etalase', [EtalaseController::class, 'index']);
        Route::get('/etalase/create', [EtalaseController::class, 'create']);
        Route::post('/etalase/store', [EtalaseController::class, 'store']);
        Route::get('/etalase/edit/{id}', [EtalaseController::class, 'edit']);
        Route::put('/etalase/update/{id}', [EtalaseController::class, 'update']);
        Route::get('/etalase/delete/{id}', [EtalaseController::class, 'destroy']);
        Route::get('/etalase/detail/{id}', [EtalaseController::class, 'detail']);
        Route::get('/etalase/export', [EtalaseController::class, 'export']);

        Route::get('/kategori', [KategoriController::class, 'index']);
        Route::get('/kategori/create', [KategoriController::class, 'create']);
        Route::post('/kategori/store', [KategoriController::class, 'store']);
        Route::post('/kategori/update/{id}', [KategoriController::class, 'update']);
        Route::get('/kategori/delete/{id}', [KategoriController::class, 'destroy']);
        Route::put('/kategori/update/{id}', [KategoriController::class, 'update']);
        Route::get('/kategori/export', [KategoriController::class, 'export']);

        Route::get('/buku', [BukuController::class, 'index']);
        Route::get('/buku/create', [BukuController::class, 'create']);
        Route::post('/buku/store', [BukuController::class, 'store']);
        Route::get('/buku/edit/{id}', [BukuController::class, 'edit']);
        Route::put('/buku/update/{id}', [BukuController::class, 'update']);
        Route::get('/buku/delete/{id}', [BukuController::class, 'destroy']);
        Route::get('/buku/export', [BukuController::class, 'export']);
        Route::get('/buku/detail/{id}', [App\Http\Controllers\Admin\BukuController::class, 'getDetail']);

        Route::post('/buku/import', [BukuController::class, 'import'])->name('buku.import');
        Route::get('/buku/template', [BukuController::class, 'downloadTemplate'])->name('buku.template');

        Route::get('/testimoni', [App\Http\Controllers\Admin\TestimonialController::class, 'index']);
        Route::delete('/testimoni/delete/{id}', [App\Http\Controllers\Admin\TestimonialController::class, 'destroy']);
        Route::get('/testimoni/{id}/detail', [App\Http\Controllers\Admin\TestimonialController::class, 'show']);

        Route::get('/peminjaman', [App\Http\Controllers\Admin\PeminjamanController::class, 'index']);
        Route::get('/peminjaman/approve/{id}', [App\Http\Controllers\Admin\PeminjamanController::class, 'approve']);
        Route::get('/peminjaman/export', [App\Http\Controllers\Admin\PeminjamanController::class, 'export']);

        // ================= ROUTE PENGEMBALIAN (URUTAN PENTING) =================
        // Route export harus sebelum route parameter {id}
        Route::get('/pengembalian/export', [PengembalianController::class, 'export'])->name('pengembalian.export');

        // Route form dan proses
        Route::get('/pengembalian', [PengembalianController::class, 'index'])->name('pengembalian.index');
        Route::get('/pengembalian/form/{id}', [PengembalianController::class, 'form'])->name('pengembalian.form');
        Route::post('/pengembalian/proses/{id}', [PengembalianController::class, 'store'])->name('pengembalian.store');

        // Route detail dan konfirmasi
        Route::get('/pengembalian/detail/{id}', [PengembalianController::class, 'detail'])->name('pengembalian.detail');
        Route::post('/pengembalian/confirm-payment/{id}', [PengembalianController::class, 'confirmPayment'])->name('pengembalian.confirmPayment');
    });
});

// ================= USER (PUBLIC - BISA DIAKSES TANPA LOGIN) =================
Route::get('/register', [UserAuth::class, 'registerForm']);
Route::post('/register', [UserAuth::class, 'register']);

Route::get('/login', [UserAuth::class, 'loginForm'])->name('login');
Route::post('/login', [UserAuth::class, 'login']);

Route::get('/forgot-password', [AuthController::class, 'forgotForm']);
Route::post('/forgot-password', [AuthController::class, 'sendResetLink']);

Route::get('/reset-password/{token}', [AuthController::class, 'resetForm'])->name('password.reset');
Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update');

// ================= PUBLIC ROUTES (BISA DIAKSES TANPA LOGIN) =================
// Halaman Landing
Route::get('/', [UserAuth::class, 'landing']);

// Halaman Buku & Detail (PUBLIC - bisa diakses guest)
Route::get('/buku', [UserBukuController::class, 'index']);
Route::get('/buku/kategori/{id}', [UserBukuController::class, 'kategori']);
Route::get('/buku/detail/{id}', [UserBukuController::class, 'detail']);
Route::get('/buku/rekomendasi', [UserBukuController::class, 'rekomendasi'])->name('buku.rekomendasi');

// ================= USER AREA (WAJIB LOGIN) =================
Route::middleware('role:user')->group(function () {
    Route::get('/home', [UserAuth::class, 'home']);
    Route::get('/logout', [UserAuth::class, 'logout']);

    // Fitur yang butuh login
    Route::post('/like/{id}', [LikeController::class, 'toggle']);
    Route::post('/comment/{id}', [CommentController::class, 'store']);
    Route::delete('/comment/{id}', [CommentController::class, 'destroy']);
    Route::post('/comment/{id}/reply', [CommentController::class, 'reply']);
    Route::post('/comment/{id}/like', [CommentLikeController::class, 'toggle']);

    Route::get('/keranjang', [App\Http\Controllers\User\KeranjangController::class, 'index']);
    Route::get('/keranjang/tambah/{id}', [App\Http\Controllers\User\KeranjangController::class, 'tambah']);
    Route::get('/keranjang/hapus/{id}', [App\Http\Controllers\User\KeranjangController::class, 'hapus']);
    Route::post('/keranjang/pinjam', [App\Http\Controllers\User\PeminjamanController::class, 'pinjamDariKeranjang']);

    Route::post('/pinjam/{id}', [App\Http\Controllers\User\PeminjamanController::class, 'store']);

    Route::post('/testimoni', [TestimonialController::class, 'store']);
    Route::put('/testimoni/{id}', [TestimonialController::class, 'update']);
    Route::delete('/testimoni/{id}', [TestimonialController::class, 'destroy']);

    Route::get('/profile', [App\Http\Controllers\User\ProfileController::class, 'index']);
    Route::post('/profile/update', [App\Http\Controllers\User\ProfileController::class, 'update']);

    Route::get('/pengembalian', [App\Http\Controllers\User\PengembalianController::class, 'index']);
    Route::get('/pengembalian/{id}', [App\Http\Controllers\User\PengembalianController::class, 'show']);
    Route::get('/api/pengembalian/detail/{id}', [App\Http\Controllers\User\PengembalianController::class, 'getDetail'])->name('pengembalian.api.detail');

    Route::get('/profile/liked', [ProfileController::class, 'getLikedBooks']);
    Route::get('/profile/borrowed', [ProfileController::class, 'getBorrowedHistory']);
    Route::get('/profile/returned', [ProfileController::class, 'getReturnedHistory']);

    Route::get('/cek-pinjaman-aktif', [App\Http\Controllers\User\PeminjamanController::class, 'cekPinjamanAktifAjax'])->name('cek.pinjaman.aktif');

    Route::get('/payment/{pengembalianId}', [PaymentController::class, 'showPayment'])->name('payment.show');
    Route::post('/payment/create/{pengembalianId}', [PaymentController::class, 'createTransaction'])->name('payment.create');
    Route::get('/payment/status/{pengembalianId}', [PaymentController::class, 'checkStatus'])->name('payment.status');
    Route::post('/api/payment/success/{id}', [PaymentController::class, 'manualSuccess']);
});
