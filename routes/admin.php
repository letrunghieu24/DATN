<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\BookingController;
use App\Http\Controllers\Admin\CustomerController; // ⭐ ĐÃ SỬ DỤNG
use App\Http\Controllers\Admin\ProductCategoryController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ServiceCategoryController;
use App\Http\Controllers\Admin\ServiceComboController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\StaffController; // ⭐ ĐÃ SỬ DỤNG
use Illuminate\Support\Facades\Route;


// Router của admin (Authentication)
Route::get('/admin/login', [AuthController::class, 'login'])->name('login');
Route::post('/admin/login', [AuthController::class, 'postLogin'])->name('postLogin');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {
        Route::get('dashboard', [AdminController::class, 'index'])->name('dashboard');

        // QUẢN LÝ DỊCH VỤ
        Route::resource('service-categories', ServiceCategoryController::class);
        Route::resource('services', ServiceController::class);
        Route::resource('services-combos', ServiceComboController::class)->parameters(['services-combos' => 'combo']);

        // QUẢN LÝ KHÁCH HÀNG (FULL RESOURCE CRUD)
        Route::resource('customers', CustomerController::class);

        // QUẢN LÝ NHÂN VIÊN (FULL RESOURCE CRUD)
        Route::resource('staffs', StaffController::class);


        // QUẢN LÝ BOOKING (Route chi tiết - Giữ theo ý bạn)
        Route::get('booking-list', [BookingController::class, 'index'])->name('booking.list');
        Route::get('booking/create', [BookingController::class, 'create'])->name('booking.create');
        Route::post('booking/store', [BookingController::class, 'store'])->name('booking.store');
        Route::get('booking/{booking}', [BookingController::class, 'show'])->name('booking.show'); // <-- BỔ SUNG
        Route::get('booking/{booking}/edit', [BookingController::class, 'edit'])->name('booking.edit');
        Route::put('booking/{booking}/update', [BookingController::class, 'update'])->name('booking.update');
        Route::delete('booking/{booking}/delete', [BookingController::class, 'destroy'])->name('booking.destroy');

        // (Tùy chọn) Thêm route cho giao diện Lịch
        Route::get('booking-calendar', [BookingController::class, 'calendar'])->name('booking.calendar');


        // QUẢN LÝ DANH MỤC SẢN PHẨM (Route chi tiết)
        Route::get('product-category-list', [ProductCategoryController::class, 'productCategory'])->name('product-category.list');
        Route::get('product-category/create', [ProductCategoryController::class, 'create'])->name('product-category.create');
        Route::post('product-category/store', [ProductCategoryController::class, 'store'])->name('product-category.store');
        Route::get('product-category/{category}/edit', [ProductCategoryController::class, 'edit'])->name('product-category.edit');
        Route::put('product-category/{category}/update', [ProductCategoryController::class, 'update'])->name('product-category.update');
        // ⭐ SỬA LỖI NGHIÊM TRỌNG: Đã đổi từ ProductController -> ProductCategoryController
        Route::delete('product-category/{category}/delete', [ProductCategoryController::class, 'destroy'])->name('product-category.destroy');

        // QUẢN LÝ SẢN PHẨM (Route chi tiết)
        Route::get('product-list', [ProductController::class, 'product'])->name('product-list');
        Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
        Route::post('/product', [ProductController::class, 'store'])->name('product.store');
        Route::get('/product/{id}', [ProductController::class, 'show'])->name('product.show'); // <-- BỔ SUNG
        Route::get('/product/{id}/edit', [ProductController::class, 'edit'])->name('product.edit');
        Route::put('/product/{id}', [ProductController::class, 'update'])->name('product.update');
        Route::delete('/product/{id}', [ProductController::class, 'destroy'])->name('product.destroy');

        // QUẢN LÝ HỒ SƠ CÁ NHÂN (PROFILE)
        Route::get('profile', [ProfileController::class, 'profile'])->name('profile');
        Route::post('/profile', [ProfileController::class, 'update'])->name('profile.update');
        Route::put('/profile/address', [ProfileController::class, 'updateAddress'])->name('profile.address.update');
        Route::put('/profile/avatar', [ProfileController::class, 'updateAvatar'])->name('profile.avatarUpdate');
    });
