<?php

use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('products.index');
});

Route::get('api/products', [ProductController::class, 'apiData'])->name('api.products');
Route::resource('products', ProductController::class);

Route::get('/members', function () {
    return view('members.index');
});

Route::get('/categories', function () {
    return view('categories.index');
});

Route::get('/users', function () {
    return view('users.index');
});