<?php

use App\Http\Controllers\OrderController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ShopController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('shops', ShopController::class)->except('show');
Route::resource('orders', OrderController::class)->only('index');
