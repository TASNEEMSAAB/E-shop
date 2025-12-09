<?php

use App\Http\Controllers\CategoryController;
use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ProductController;

Route::resource('categories', CategoryController::class);
Route::get('categories/{categoryId}/subcategories', [CategoryController::class, 'getSubcategories'])
     ->name('categories.subcategories');
 
Route::resource('products', ProductController::class);


Route::post('products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])
    ->name('products.toggle-status');

Route::post('products/{product}/update-stock', [ProductController::class, 'updateStock'])
    ->name('products.update-stock');








