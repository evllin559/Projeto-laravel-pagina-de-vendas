<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\VendaController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProdutoController;

// Autenticação
Route::get('/', function () {
    return redirect('/vendas');
});

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister']);
Route::post('/register', [AuthController::class, 'register']);

Route::get('/logout', [AuthController::class, 'logout'])->middleware('auth');

// Vendas
Route::middleware('auth')->group(function () {
    Route::get('/vendas', [VendaController::class, 'index']);
    Route::get('/vendas/criar', [VendaController::class, 'criar']);
    Route::post('/vendas', [VendaController::class, 'salvar']);
    Route::get('/vendas/{id}', [VendaController::class, 'detalhes']);
    Route::get('/vendas/{id}/editar', [VendaController::class, 'editar']);
    Route::put('/vendas/{id}', [VendaController::class, 'atualizar']);
    Route::delete('/vendas/{id}', [VendaController::class, 'excluir']);
    Route::get('/vendas/{id}/pdf', [VendaController::class, 'pdf']);
    Route::post('/parcelas/{id}/pagar', [VendaController::class, 'pagarParcela']);

    // Clientes
    Route::get('/clientes', [ClienteController::class, 'index']);
    Route::get('/clientes/criar', [ClienteController::class, 'criar']);
    Route::post('/clientes', [ClienteController::class, 'salvar']);
    Route::get('/clientes/{id}/editar', [ClienteController::class, 'editar']);
    Route::put('/clientes/{id}', [ClienteController::class, 'atualizar']);
    Route::delete('/clientes/{id}', [ClienteController::class, 'excluir']);

    // Produtos
    Route::get('/produtos', [ProdutoController::class, 'index']);
    Route::get('/produtos/criar', [ProdutoController::class, 'criar']);
    Route::post('/produtos', [ProdutoController::class, 'salvar']);
    Route::get('/produtos/{id}/editar', [ProdutoController::class, 'editar']);
    Route::put('/produtos/{id}', [ProdutoController::class, 'atualizar']);
    Route::get('/api/produtos', [ProdutoController::class, 'json']);
});
