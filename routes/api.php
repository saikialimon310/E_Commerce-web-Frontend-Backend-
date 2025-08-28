<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\apiController;

// Route::get('product-cat', function () {
//     return dd("ok");
//     // return redirect()->route('login');
// });

Route::get('/product-cat', [App\Http\Controllers\apiController::class, 'productCat'])->name('product-cat');

Route::get('/products', [App\Http\Controllers\apiController::class, 'products'])->name('products');

Route::get('/sin-products', [App\Http\Controllers\apiController::class, 'sinProducts'])->name('sin-products');

Route::middleware('auth:sanctum')->get('/add-cart', [App\Http\Controllers\apiController::class, 'addToCart'])->name('add-cart');

Route::middleware('auth:sanctum')->post('/buy-now', [App\Http\Controllers\apiController::class, 'buyNow'])->name('buy-now');

Route::middleware('auth:sanctum')->post('/buy-all', [App\Http\Controllers\apiController::class, 'buyAll'])->name('buy-all');

// Route::middleware('auth:sanctum')->get('/add-cart', [apiController::class, 'addToCart']);

Route::get('/my-cart', [App\Http\Controllers\apiController::class, 'myCart'])->name('my-cart');
Route::get('/my-orders', [App\Http\Controllers\apiController::class, 'myOrders'])->name('my-orders');


Route::post('/login', [App\Http\Controllers\apiLoginController::class, 'login'])->name('login');
Route::post('/register', [App\Http\Controllers\apiLoginController::class, 'register'])->name('register');

Route::middleware('auth:sanctum')->post('/logout', [App\Http\Controllers\apiLoginController::class, 'logout'])->name('logout');

