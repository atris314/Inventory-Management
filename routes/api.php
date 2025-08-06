<?php

use App\Http\Controllers\api\OrderController;
use App\Http\Controllers\api\ProductController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::controller(ProductController::class)->prefix('products')->group(function () {
    Route::get('/',  'index')->name('product.all');
    Route::get('/transaction/{product}',  'transaction')->name('product.show.transaction');
});

Route::controller(OrderController::class)->prefix('orders')->group(function () {
    Route::get('/',  'index')->name('order.all');
    Route::post('/store',  'store')->name('order.store');
    Route::get('/{order}',  'show')->name('order.show');
    Route::post('/approve/{order}',  'approve')->name('order.approve');
});
