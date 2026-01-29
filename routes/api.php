<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;

Route::get('/usuarios', [UsuarioController::class, 'index']);       // 1. EP Listar
Route::post('/usuarios', [UsuarioController::class, 'store']);      // 2. EP Registrar
Route::put('/usuarios/{id}', [UsuarioController::class, 'update']); // 3. EP Editar
Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']); // 4. EP Eliminar

