<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\CategoryController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::get('/', [SiswaController::class, 'landingPage'])->name('welcome');

/*
|--------------------------------------------------------------------------
| Autentikasi
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

/*
|--------------------------------------------------------------------------
| Admin Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/dashboard', [AdminController::class, 'index'])->name('dashboard');

    // Kelola Data Buku & Kategori (Resource)
    Route::resource('books', BookController::class);
    Route::resource('categories', CategoryController::class);

    // Kelola Anggota & Transaksi (Grup Controller)
    Route::controller(AdminController::class)->group(function () {
        // Anggota
        Route::get('/members', 'manageMembers')->name('members');
        Route::get('/members/{id}', 'showMember')->name('members.show');
        Route::post('/members/{id}/toggle', 'toggleMemberStatus')->name('members.toggle');

        // Transaksi (Riwayat)
        Route::get('/transactions', 'manageTransactions')->name('transactions');
        Route::delete('/transactions/{id}', 'deleteTransaction')->name('transactions.destroy');
    });
});

/*
|--------------------------------------------------------------------------
| Siswa Routes
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->name('siswa.')->group(function () {

    // Dashboard Siswa
    Route::get('/dashboard', [SiswaController::class, 'index'])->name('dashboard');

    // Fitur Katalog, Pencarian & Pinjam Buku
    Route::get('/peminjaman', [SiswaController::class, 'showBooks'])->name('borrow');

    // Status Peminjaman (Buku yang sedang dibawa)
    Route::get('/status', [SiswaController::class, 'statusPeminjaman'])->name('status');

    // Proses Peminjaman dan Pengembalian (LoanController)
    Route::controller(LoanController::class)->group(function () {
        Route::post('/pinjam-proses', 'store')->name('pinjam.proses');
        Route::post('/kembali-proses/{id}', 'returnBook')->name('kembali.proses');
    });
});
