<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DonutController;
use App\Http\Controllers\OrderController;

Route::get('/', [DonutController::class, 'index'])->name('donuts.index');
Route::get('/donuts/{id}', [DonutController::class, 'show'])->name('donuts.show');
Route::get('/cart', [OrderController::class, 'cart'])->name('cart');
Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
Route::post('/order', [OrderController::class, 'store'])->name('order.store');
Route::get('/order/{id}/confirmation', [OrderController::class, 'confirmation'])->name('order.confirmation');

Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [App\Http\Controllers\Admin\AdminController::class, 'index'])->name('dashboard');
    Route::get('/donuts', [App\Http\Controllers\Admin\DonutManagementController::class, 'index'])->name('donuts.index');
    Route::get('/donuts/create', [App\Http\Controllers\Admin\DonutManagementController::class, 'create'])->name('donuts.create');
    Route::post('/donuts', [App\Http\Controllers\Admin\DonutManagementController::class, 'store'])->name('donuts.store');
    Route::get('/donuts/{id}/edit', [App\Http\Controllers\Admin\DonutManagementController::class, 'edit'])->name('donuts.edit');
    Route::put('/donuts/{id}', [App\Http\Controllers\Admin\DonutManagementController::class, 'update'])->name('donuts.update');
    Route::delete('/donuts/{id}', [App\Http\Controllers\Admin\DonutManagementController::class, 'destroy'])->name('donuts.destroy');
    Route::get('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [App\Http\Controllers\Admin\CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{id}', [App\Http\Controllers\Admin\CategoryController::class, 'destroy'])->name('categories.destroy');
    Route::get('/orders', [App\Http\Controllers\Admin\OrderManagementController::class, 'index'])->name('orders.index');
    Route::get('/orders/{id}', [App\Http\Controllers\Admin\OrderManagementController::class, 'show'])->name('orders.show');
});