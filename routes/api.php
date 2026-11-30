<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\ProductController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\OrderItemController;


// Ruta de prueba
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


// PRODUCTOS

Route::get('/products', [ProductController::class, 'index']);

Route::post('/products', [ProductController::class, 'store'])
    ->middleware('auth:sanctum');

Route::put('/products/{id}', [ProductController::class, 'update'])
    ->middleware('auth:sanctum');

Route::delete('/products/{id}', [ProductController::class, 'destroy'])
    ->middleware('auth:sanctum');


// AUTENTICACIÓN

Route::post('/register', [AuthController::class, 'register']);

Route::post('/login', [AuthController::class, 'login']);


// PEDIDOS

Route::post('/orders', [OrderController::class, 'store'])
    ->middleware('auth:sanctum');

Route::get('/orders', [OrderController::class, 'index'])
    ->middleware('auth:sanctum');


// DETALLES DEL PEDIDO

Route::post('/order-items', [OrderItemController::class, 'store'])
    ->middleware('auth:sanctum');
