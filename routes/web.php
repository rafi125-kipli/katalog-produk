<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ProductController::class, 'index'])->name('products.index');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'loginView'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'registerView'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

Route::middleware('auth')->group(function () {
    
    Route::get('/products/{product}', [ProductController::class, 'show'])->name('products.show');

    Route::post('/products/{product}/comment', [ProductController::class, 'storeComment'])->name('comments.store');
    
    Route::delete('/comments/{comment}', [ProductController::class, 'destroyComment'])->name('comments.destroy');

    Route::get('/admin/dashboard', [ProductController::class, 'adminDashboard'])->name('admin.dashboard');

    Route::prefix('admin')->group(function () {
        Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
        Route::post('/products', [ProductController::class, 'store'])->name('products.store');
        Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
        Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
        Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');
        
        Route::post('/comments/{comment}/reply', [ProductController::class, 'replyComment'])->name('comments.reply');
    });
});