<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\UploadImageController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('logout', [AuthController::class, 'logout']);
    Route::get('user', function (Request $request) {
        return $request->user();
    });

    Route::resource('produk', ProdukController::class);
    Route::resource('cart', CartController::class);
    Route::resource('order', OrderController::class);
    Route::post('order_complete', [OrderController::class, 'complete']);
    Route::resource('upload_image', UploadImageController::class);
});
