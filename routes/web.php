<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PhotoController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\LoginController;

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/', [HomeController::class, 'index']);
Route::get('/search', [HomeController::class, 'search']);

Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', fn() => view('dashboard'));

    Route::resource('orders', OrderController::class);

    Route::post('/orders/{id}/status', [OrderController::class, 'changeStatus']);

    Route::get('/orders-archived', [OrderController::class, 'archived']);
    Route::post('/orders/{id}/restore', [OrderController::class, 'restore']);

    Route::post('/photos', [PhotoController::class, 'store']);
});