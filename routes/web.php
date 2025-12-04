<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\FormController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\AuthController;
use App\Http\Middleware\IsAdmin;
use App\Http\Controllers\CommentController;

// =====================
// HALAMAN UTAMA
// =====================
Route::get('/', [DashboardController::class, 'home'])->name('home');
Route::post('/welcome', [FormController::class, 'welcome'])->name('welcome');

Route::get('/master', function () {
    return view('layouts.master');
})->name('master');

// =====================
// BOOK (CRUD)
// =====================

// C, U, D → hanya Admin
Route::middleware(['auth', IsAdmin::class])->group(function () {
    Route::get('/book/create', [BookController::class, 'create'])->name('book.create');
    Route::post('/book', [BookController::class, 'store'])->name('book.store');
    Route::get('/book/{book}/edit', [BookController::class, 'edit'])->name('book.edit');
    Route::put('/book/{book}', [BookController::class, 'update'])->name('book.update');
    Route::delete('/book/{book}', [BookController::class, 'destroy'])->name('book.destroy');

    // Genre CRUD
    Route::get('/genre/create', [GenresController::class, 'create'])->name('genre.create');
    Route::post('/genre', [GenresController::class, 'store'])->name('genre.store');
    Route::get('/genre/{id}/edit', [GenresController::class, 'edit'])->name('genre.edit');
    Route::put('/genre/{id}', [GenresController::class, 'update'])->name('genre.update');
    Route::delete('/genre/{id}', [GenresController::class, 'destroy'])->name('genre.destroy');
});

// Book - READ (hanya untuk user yang login)
Route::middleware('auth')->group(function () {
    Route::get('/book', [BookController::class, 'index'])->name('book.index');
    Route::get('/book/{book}', [BookController::class, 'show'])->where('book', '[0-9]+')->name('book.show');
});

// =====================
// PROFILE (User Only)
// =====================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [AuthController::class, 'getProfile'])->name('profile.show');
    Route::get('/profile/{id}/edit', [AuthController::class, 'editProfile'])->name('profile.edit');
    Route::post('/profile', [AuthController::class, 'createProfile'])->name('profile.create');
    Route::put('/profile/{id}', [AuthController::class, 'updateProfile'])->name('profile.update');
});

Route::post('/comments/{book_id}', [CommentController::class, 'store'])->middleware('auth');




// =====================
// GENRE - READ (hanya untuk user yang login)
// =====================
Route::middleware('auth')->group(function () {
    Route::get('/genre', [GenresController::class, 'index'])->name('genre.index');
    Route::get('/genre/{id}', [GenresController::class, 'show'])->where('id', '[0-9]+')->name('genre.show');
});

// =====================
// AUTH
// =====================

// REGISTER
Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register.form');
Route::post('/register', [AuthController::class, 'registeruser'])->name('register.submit');

// LOGIN
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');

// LOGOUT
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
