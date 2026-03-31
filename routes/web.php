<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ContactController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AdminContoller;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;

Route::get('/', [HomeController:: class, 'index'])->name('home');
Route::get('contact', [ContactController::class, 'kontak'])->name('contact');
Route::get('tentang', [AboutController::class, 'tentang'])->name('about');
Route::get('admin', [AdminContoller::class, 'index'])->name('admin.dashboard');
Route::get('/category', [CategoryController::class, 'index'])->name('admin.category.index');
Route::get('/category/create', [CategoryController::class, 'create'])->name('admin.category.create');
Route::post('/category/store', [CategoryController::class, 'store'])->name('admin.category.store');
Route::get('/products', [ProductController::class, 'index'])->name('admin.products.index');
Route::get('/products/create', [ProductController::class, 'create'])->name('admin.products.create');
Route::post('/products/store', [ProductController::class, 'store'])->name('admin.products.store');


