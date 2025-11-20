<?php

use App\Http\Controllers\Api\OrderController;
use Illuminate\Support\Facades\Route;

// Exercício 2: OrderService (API)
Route::post('/orders', [OrderController::class, 'store']);

Route::post('/orders', [OrderController::class, 'store']); // POST original
Route::get('/orders', [OrderController::class, 'index']); // GET para teste