<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\StudentController;

/*
|--------------------------------------------------------------------------
| PUBLIC ROUTES (Tidak Perlu Login)
|--------------------------------------------------------------------------
*/

// Homepage
Route::get('/', function () {
    return view('welcome');
});

// Auth Routes (Login & Register)
Route::get('/login/admin', [AuthController::class, 'showLoginAdmin'])->name('login.admin');
Route::get('/login/siswa', [AuthController::class, 'showLoginSiswa'])->name('login.siswa');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

/*
|--------------------------------------------------------------------------
| PROTECTED ROUTES (Perlu Login)
|--------------------------------------------------------------------------
*/
Route::middleware('check.auth')->group(function() {
    
    // Logout
    Route::post('/logout', [AuthController::class, 'logout']);

   // Admin Routes
    Route::prefix('admin')->controller(AdminController::class)->group(function() {
    Route::get('/dashboard', 'dashboard');
    
    
    // Buku Routes
    Route::get('/books', 'booksIndex');
    Route::post('/books', 'storeBook');
    Route::put('/books/{id}', 'updateBook');
    Route::delete('/books/{id}', 'deleteBook');
    
    // Anggota Routes
    Route::get('/members', 'membersIndex');
    Route::patch('/members/{id}', 'toggleMemberStatus');
    Route::delete('/members/{id}', 'deleteMember');
    
    // Transaksi Routes
    Route::get('/transactions', 'transactionsIndex');
    Route::post('/transactions', 'createTransaction');
    Route::post('/transactions/return/{id}', 'adminReturnBook');
    });

    // Student Routes
    Route::prefix('student')->controller(StudentController::class)->group(function() {
    Route::get('/dashboard', 'dashboard');
    Route::post('/borrow', 'borrow');
    Route::post('/return/{id}', 'returnBook');
    Route::get('/read/{bookId}', 'readBook');  // ✅ Tambahkan ini
    });

    
    });