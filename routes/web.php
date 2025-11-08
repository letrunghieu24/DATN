<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Client\ClientController;

// Trang chính của user
    Route::get('/', [ClientController::class, 'index'])->name('main');
// Group cho user
Route::prefix('user')->name('user.')->group(function () {



});
