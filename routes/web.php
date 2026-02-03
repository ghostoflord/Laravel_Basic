<?php

use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ProductController;
use Illuminate\Routing\Router;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Route::prefix('categories')->controller(CategoryController::class)
//     ->name('categories')
//     ->group(function () {
//         Router::get('/', 'index')->name('index');
//     });
Route::resource('products', ProductController::class);
