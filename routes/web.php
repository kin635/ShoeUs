<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\AuthController; 
    

// Home route with name
Route::get('/', function () {
    return view('home');
})->name('home');

// Product routes
Route::get('/products', [ProductController::class, 'index'])->name('products.index');
Route::get('/products/{id}', [ProductController::class, 'show'])->name('products.show');

// Categories route
Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');

// Brands route
Route::get('/brands', [BrandController::class, 'index'])->name('brands.index');

// Sale route
Route::get('/sale', function () {
    return view('sale.index');
})->name('sale.index');

// Auth route
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

// Cart routes
Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
Route::post('/cart/add', [CartController::class, 'add'])->name('cart.add');
Route::put('/cart/update/{id}', [CartController::class, 'update'])->name('cart.update');
Route::delete('/cart/remove/{id}', [CartController::class, 'remove'])->name('cart.remove');
Route::delete('/cart/clear', [CartController::class, 'clear'])->name('cart.clear');

// Cart data route for AJAX requests
Route::get('/cart/count', [CartController::class, 'getCartCount'])->name('cart.count');

// Auth routes
Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/user', [AuthController::class, 'user'])->name('user.data');
Route::get('/auth/check', [AuthController::class, 'check'])->name('auth.check');