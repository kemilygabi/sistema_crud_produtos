<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FornecedorController;
use App\Http\Controllers\ProdutoController;

// Página Inicial (Redireciona para produtos)
Route::get('/', function () {
    return redirect()->route('produtos.index');
});

// Rotas Automáticas do CRUD (Resource)
Route::resource('fornecedores', FornecedorController::class);
Route::resource('produtos', ProdutoController::class);