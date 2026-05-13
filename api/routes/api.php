<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ChatController;
use App\Http\Controllers\Api\CustomerController;
use Illuminate\Support\Facades\Route;

// Rotas públicas
Route::post('/auth/identify', [AuthController::class, 'identify']);

// Rotas protegidas (requer autenticação Sanctum)
Route::middleware('auth:sanctum')->group(function () {
    // Chat
    Route::post('/chat/message', [ChatController::class, 'message']);
    
    // Customer/Faturas
    Route::get('/customer/invoices', [CustomerController::class, 'invoices']);
    Route::get('/customer/invoices/{id}', [CustomerController::class, 'invoiceDetail']);
});
