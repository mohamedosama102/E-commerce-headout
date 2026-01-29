<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\CategoryController;
use Illuminate\Support\Facades\Route;

Route::middleware(["admin"])->group(function () {
// Dashboard Routes
Route::get('/admin/dashboard/{id}', [DashboardController::class, 'index'])->name('admin.dashboard') ;

// Categories Routes
Route::post('/categories', [CategoryController::class,'store'])->name('categories.store');
Route::delete('/categories/{id}', [CategoryController::class,'destroy'])->name('categories.destroy');

// Products Routes
Route::post('/store/products', [ProductController::class, 'store'])->name('products.store');
Route::delete('/products/{id}', [ProductController::class, 'destroy'])->name('products.destroy'); 
Route::get('/products/{id}/edit', [ProductController::class, 'edit'])->name('products.edit'); 
Route::put('/products/{id}', [ProductController::class, 'update'])->name('products.update'); 
Route::delete('/product-images/{id}', [ProductController::class, 'destroyimg'])
    ->name('product-images.destroy');


// Orders Routes
Route::get('/orders/create', [OrderController::class, 'create'])->name('orders.create'); 
Route::post('/orders', [OrderController::class, 'store'])->name('orders.store'); 
Route::get('/orders/{id}/edit', [OrderController::class, 'edit'])->name('orders.edit'); 
Route::put('/orders/{id}', [OrderController::class, 'update'])->name('orders.update'); 
Route::delete('/orders/{id}', [OrderController::class, 'destroy'])->name('orders.destroy'); 

});
