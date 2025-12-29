<?php

use Illuminate\Support\Facades\Route;

// routes/web.php
use App\Http\Controllers\AdminController;

Route::get('/admin/category/add', [AdminController::class, 'addCategory']);
Route::post('/admin/category/store', [AdminController::class, 'storeCategory']);

Route::get('/admin/product/add', [AdminController::class, 'addProduct']);
Route::post('/admin/product/store', [AdminController::class, 'storeProduct']);





Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');
});
