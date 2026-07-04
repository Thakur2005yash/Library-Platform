<?php

use App\Http\Controllers\HomeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\LibrarianController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Auth\RegisteredUserController;
use Illuminate\Support\Facades\Route;

// ==================== PUBLIC ROUTES ====================

Route::get('/', [HomeController::class, 'index'])->name('home');

// ==================== AUTH ROUTES ====================

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisteredUserController::class, 'create'])->name('register');
    Route::post('/register', [RegisteredUserController::class, 'store']);

    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store']);
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

// ==================== STUDENT ROUTES ====================

Route::middleware(['auth', 'role:student,librarian,admin'])->prefix('student')->name('student.')->group(function () {
    Route::get('/dashboard', [StudentController::class, 'dashboard'])->name('dashboard');
    Route::get('/search', [StudentController::class, 'search'])->name('search');
    Route::get('/books/{book}', [StudentController::class, 'show'])->name('books.show');
    Route::get('/books/{book}/download', [StudentController::class, 'download'])->name('books.download');
    Route::get('/downloads', [StudentController::class, 'downloads'])->name('downloads');
});

// ==================== LIBRARIAN ROUTES ====================

Route::middleware(['auth', 'role:librarian,admin'])->prefix('librarian')->name('librarian.')->group(function () {
    Route::get('/dashboard', [LibrarianController::class, 'dashboard'])->name('dashboard');
    Route::get('/books', [LibrarianController::class, 'index'])->name('books.index');
    Route::get('/books/create', [LibrarianController::class, 'create'])->name('books.create');
    Route::post('/books', [LibrarianController::class, 'store'])->name('books.store');
    Route::get('/books/{book}/edit', [LibrarianController::class, 'edit'])->name('books.edit');
    Route::put('/books/{book}', [LibrarianController::class, 'update'])->name('books.update');
    Route::delete('/books/{book}', [LibrarianController::class, 'destroy'])->name('books.destroy');
});

// ==================== ADMIN ROUTES ====================

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // User management
    Route::get('/users', [AdminController::class, 'users'])->name('users');
    Route::get('/users/{user}/edit', [AdminController::class, 'editUser'])->name('users.edit');
    Route::put('/users/{user}', [AdminController::class, 'updateUser'])->name('users.update');
    Route::delete('/users/{user}', [AdminController::class, 'destroyUser'])->name('users.destroy');

    // Category management
    Route::get('/categories', [AdminController::class, 'categories'])->name('categories');
    Route::get('/categories/create', [AdminController::class, 'createCategory'])->name('categories.create');
    Route::post('/categories', [AdminController::class, 'storeCategory'])->name('categories.store');
    Route::get('/categories/{category}/edit', [AdminController::class, 'editCategory'])->name('categories.edit');
    Route::put('/categories/{category}', [AdminController::class, 'updateCategory'])->name('categories.update');
    Route::delete('/categories/{category}', [AdminController::class, 'destroyCategory'])->name('categories.destroy');
});
