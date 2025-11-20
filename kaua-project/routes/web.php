<?php

use App\Http\Controllers\ClientController;
use Illuminate\Support\Facades\Route;

// Exercício 1: NotificationService
Route::get('/notification', [ClientController::class, 'notification']);

// Exercício 3: Cliente consumindo API
Route::get('/create-order', [ClientController::class, 'createOrder']); // Versão mock
Route::get('/create-real-order', [ClientController::class, 'createRealOrder']); // Versão real