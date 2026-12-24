<?php declare(strict_types=1);

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ShopController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/shops');

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'create'])->name('login');
    Route::post('/login', [LoginController::class, 'store'])->name('login.store');
});

Route::middleware('auth')->group(function () {
    Route::resource('shops', ShopController::class)->except('show');
    Route::resource('orders', OrderController::class)->only(['index', 'show', 'update']);
    Route::post('/logout', [LoginController::class, 'destroy'])->name('login.destroy');
    Route::resource('users', UserController::class)->only(['index']);
    Route::view('/dashboard', 'dashboard')->name('dashboard.index');
});

