<?php

use Illuminate\Support\Facades\Route;

// routes/web.php
use App\Http\Controllers\AdminController;

Route::get('/admin/category/add', [AdminController::class, 'addCategory']);
Route::post('/admin/category/store', [AdminController::class, 'storeCategory']);



Route::get('/admin/product/add', [AdminController::class, 'productForm'])
    ->name('admin.product.add');

Route::post('/admin/product/add', [AdminController::class, 'storeProduct'])
    ->name('admin.product.store');



Route::get('/', function () {
    return view('welcome');
});


Route::get('/myproducts', [AdminController::class, 'showProducts'])
    ->name('products.list');

Route::post('/cart/add/{id}', [AdminController::class, 'addToCart'])
    ->name('cart.add');

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
