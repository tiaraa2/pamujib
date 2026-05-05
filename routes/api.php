<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductController;

// route default
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// route product
Route::post('/products', [ProductController::class, 'store']);
Route::get('/products',[ProductController::class,'showAll']);
Route::get('/products/{id}',[ProductController::class,'showById']);
Route::get('/product/search/product_name={product_name)',[ProductController::class,'showByname']);