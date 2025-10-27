<?php
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\ProductoController;

Route::apiResource('categoria',CategoriaController::class);
Route::apiResource('productos',ProductoController::class);