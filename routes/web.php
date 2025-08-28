<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\ChatController;

Route::get('/', function () {
    return view('home');
});

Route::get('/Login-daftar', [LoginController::class, 'showLoginForm'])->name('login-daftar');
Route::get('/Register', function () {
    return view('register');
})->name('Register');

Route::post('/login', [LoginController::class, 'login']);
Route::post('/register/save', [RegisterController::class, 'store'])->name('register.save');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// Rute hanya bisa diakses jika login
Route::middleware('auth')->group(function () {
    Route::get('/chat', [ChatController::class, 'chatPage'])->name('chat.page');
    Route::get('/chat/messages/{id}', [ChatController::class, 'getMessages']);
    Route::post('/chat/messages', [ChatController::class, 'sendMessage']);
    Route::get('/{name}', [ChatController::class, 'index'])->name('chat');
});
