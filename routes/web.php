<?php

use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DistributorController;
use App\Http\Controllers\Admin\FlashSaleController;
use App\Http\Controllers\Admin\HistoryController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\User\UserController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('login');
})->name('login');

// Register
Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/post-register', [AuthController::class, 'post_register'])->name('post.register');

// Login
Route::post('/post-login', [AuthController::class, 'login'])->name('login.post');

// ================================================================
// ROUTE ADMIN
// ================================================================
Route::prefix('admin')->name('admin.')->middleware(['role:admin'])->group(function () {
    
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'admin_logout'])->name('logout');
    
    // ===== PRODUCT ROUTES =====
    Route::get('/product', [ProductController::class, 'index'])->name('product');
    Route::get('/product/create', [ProductController::class, 'create'])->name('product.create');
    Route::post('/product/store', [ProductController::class, 'store'])->name('product.store');
    Route::get('/product/detail/{id}', [ProductController::class, 'detail'])->name('product.detail');
    Route::get('/product/edit/{id}', [ProductController::class, 'edit'])->name('product.edit');
    Route::post('/product/update/{id}', [ProductController::class, 'update'])->name('product.update');
    Route::get('/product/delete/{id}', [ProductController::class, 'delete'])->name('product.delete');
    
    // ===== DISTRIBUTOR ROUTES (PINDAHKAN KE SINI) =====
    Route::get('/distributor', [DistributorController::class, 'index'])->name('distributor');
    Route::get('/distributor/create', [DistributorController::class, 'create'])->name('distributor.create');
    Route::post('/distributor/store', [DistributorController::class, 'store'])->name('distributor.store');
    Route::get('/distributor/edit/{id}', [DistributorController::class, 'edit'])->name('distributor.edit');
    Route::post('/distributor/update/{id}', [DistributorController::class, 'update'])->name('distributor.update');
    Route::get('/distributor/delete/{id}', [DistributorController::class, 'delete'])->name('distributor.delete');
    Route::post('/distributor/import', [DistributorController::class, 'import'])->name('distributor.import');   // ← PINDAHKAN
    Route::get('/distributor/export', [DistributorController::class, 'export'])->name('distributor.export');   // ← PINDAHKAN
    
    // ===== FLASH SALE ROUTES =====
    Route::get('/flashsale', [FlashSaleController::class, 'index'])->name('flashsale');
    Route::get('/flashsale/create', [FlashSaleController::class, 'create'])->name('flashsale.create');
    Route::post('/flashsale/store', [FlashSaleController::class, 'store'])->name('flashsale.store');
    Route::get('/flashsale/edit/{id}', [FlashSaleController::class, 'edit'])->name('flashsale.edit');
    Route::post('/flashsale/update/{id}', [FlashSaleController::class, 'update'])->name('flashsale.update');
    Route::get('/flashsale/delete/{id}', [FlashSaleController::class, 'delete'])->name('flashsale.delete');
    Route::get('/flashsale/toggle/{id}', [FlashSaleController::class, 'toggle'])->name('flashsale.toggle');
    
    // ===== HISTORY ROUTES (TAMBAHKAN) =====
    Route::get('/history', [HistoryController::class, 'index'])->name('history');
    Route::get('/history/detail/{id}', [HistoryController::class, 'detail'])->name('history.detail');
});

// ================================================================
// ROUTE USER
// ================================================================
Route::prefix('user')->name('user.')->middleware(['role:user'])->group(function () {
    
    Route::get('/', [UserController::class, 'index'])->name('dashboard');
    Route::get('/logout', [AuthController::class, 'user_logout'])->name('logout');
    Route::get('/product/detail/{id}', [UserController::class, 'detail_product'])->name('detail.product');
    Route::get('/flash-sale', [UserController::class, 'flashSale'])->name('flash.sale');
    Route::get('/history/{id}', [UserController::class, 'history'])->name('history');
    Route::get('/history/detail/{id}', [UserController::class, 'detail_history'])->name('detail.history');
    
    // HAPUS INI DARI SINI ↓↓↓
    // Route::post('/distributor/import', [DistributorController::class, 'import'])->name('distributor.import');
    // Route::get('/distributor/export', [DistributorController::class, 'export'])->name('distributor.export');
});

// Route untuk pembelian produk
Route::get('/product/purchase/{productId}/{userId}', [UserController::class, 'purchase'])->name('product.purchase');