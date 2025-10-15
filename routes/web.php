<?php

use App\Http\Controllers\BookController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;

Route::get('/', function () {
    return view('welcome');
});



Route::get('register', [RegisterController::class, 'index'])->name('register');

Route::post('register', [RegisterController::class,'create']);


Route::get('/login', function () {
    return view('login');
});

Route::get('/dashboard', function () {
    return view('dashboard');
});
Route::post('/login', [LoginController::class, 'login'])->name('login');

Route::get('/books', [BookController::class, 'index'])->name('books');

Route::get('/bookUpload', [BookController::class, 'store'])->name('bookUpload');
