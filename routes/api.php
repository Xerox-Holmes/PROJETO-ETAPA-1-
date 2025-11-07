<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\CategoriaController;
use App\Http\Controllers\Api\ProdutoController;

Route::apiResource('categorias', CategoriaController::class);
Route::apiResource('produtos', ProdutoController::class);