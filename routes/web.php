<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

use App\Http\Controllers\ProductController;
use App\Http\Controllers\CustomerController;

// 1. صفحة تعرض كل الـ products
Route::get('/products', [ProductController::class, 'index']);

// 2. صفحة تعرض كل الـ products اللى سعرها اكبر من 100
Route::get('/products/expensive', [ProductController::class, 'expensiveProducts']);

// 3. صفحة تعرض كل الـ customers
Route::get('/customers', [CustomerController::class, 'index']);

// 4. صفحة تعرض كل الـ customers اللي من مدينة cairo
Route::get('/customers/cairo', [CustomerController::class, 'cairoCustomers']);