<?php

use App\Http\Controllers\AdminTransactionController;
use App\Http\Controllers\AdminUserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\TransactionController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('login');
})->name('login');

Route::get('/reg', function () {
    return view('register');
})->name('angel');

Route::post('/logout', [AuthController::class, 'logout']);
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);
Route::middleware(['auth', 'murid'])->group(function () {
    Route::get('/my-books', [TransactionController::class, 'myBooks']);
    Route::post('/kembali/{transaction}', [TransactionController::class, 'kembali']);
    Route::get('/home', [DashboardController::class, 'index']);
    Route::post('/pinjam/{book}', [TransactionController::class, 'pinjam']);

});

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->group(function () {

        Route::resource('/books', BookController::class);

        Route::resource('/transactions', AdminTransactionController::class);

        Route::resource('/users', AdminUserController::class);
    });
