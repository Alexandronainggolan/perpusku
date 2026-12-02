<?php

use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\LoanController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CatalogController;
use App\Http\Controllers\MemberLoanController;
use Illuminate\Support\Facades\Route;

// Beranda: arahkan sesuai peran
Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return redirect()->route(auth()->user()->isAdmin() ? 'admin.books.index' : 'catalog.index');
});

// Hanya tamu (belum login)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

// Semua pengguna yang sudah login
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Peminjam
    Route::get('/katalog', [CatalogController::class, 'index'])->name('catalog.index');
    Route::post('/katalog/{book}/pinjam', [MemberLoanController::class, 'store'])->name('member.loans.store');
    Route::get('/pinjaman-saya', [MemberLoanController::class, 'index'])->name('member.loans.index');
    Route::get('/katalog/{book}', [CatalogController::class, 'show'])->name('catalog.show');

    // Khusus admin
    Route::middleware('admin')->prefix('admin')->name('admin.')->group(function () {
        Route::resource('books', BookController::class)->except('show');
        Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');
        Route::patch('/loans/{loan}/return', [LoanController::class, 'return'])->name('loans.return');
    });
});