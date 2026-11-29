<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\BorrowingController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;

Route::get('/', function () {
    return view('welcome');
});

// Hanya untuk pengguna yang BELUM login
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');
    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.submit');
});

// Logout hanya untuk pengguna yang SUDAH login
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Fitur perpustakaan: admin dan petugas (harus login)
Route::middleware('auth')->group(function () {
    Route::resource('books', BookController::class);
    Route::get('/categories', [CategoryController::class, 'index'])
        ->name('categories.index');
    Route::get('/members', [MemberController::class, 'index'])
        ->name('members.index');
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard.index');

    Route::get('/borrowings', [BorrowingController::class, 'index'])
        ->name('borrowings.index');
    Route::get('/borrowings/create', [BorrowingController::class, 'create'])
        ->name('borrowings.create');
    Route::post('/borrowings', [BorrowingController::class, 'store'])
        ->name('borrowings.store');
    Route::post('/borrowings/{borrowing}/return', [BorrowingController::class, 'returnBook'])
        ->name('borrowings.return');
});

// Pengelolaan pengguna: hanya admin (Gate manage-users)
Route::middleware(['auth', 'can:manage-users'])->group(function () {
    Route::get('/users', [UserController::class, 'index'])
        ->name('users.index');
});

// Kelola kategori: hanya admin (Gate manage-categories)
Route::middleware(['auth', 'can:manage-categories'])->group(function () {
    Route::resource('categories', CategoryController::class)
        ->except(['index', 'show']);
});