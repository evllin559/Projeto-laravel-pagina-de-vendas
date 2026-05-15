<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\VendaController;

Route::get('/', [VendaController::class, 'criar']);
Route::get('/vendas', [VendaController::class, 'criar']);
Route::post('/vendas', [VendaController::class, 'store']);
