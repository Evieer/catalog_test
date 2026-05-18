<?php

use App\Http\Controllers\Web\AdminController;
use App\Http\Controllers\Web\ProductController as WebProductController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [WebProductController::class, 'index'])->name('home');
Route::get('/product/{product}', [WebProductController::class, 'show'])->name('product.show');

Route::get('/login', fn () => Inertia::render('Admin/Login'))->name('login');

Route::get('/admin/products', [AdminController::class, 'index'])->name('admin.products.index');
Route::get('/admin/products/create', [AdminController::class, 'create'])->name('admin.products.create');
Route::get('/admin/products/{product}/edit', [AdminController::class, 'edit'])->name('admin.products.edit');
