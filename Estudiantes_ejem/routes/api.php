<?php

use App\Http\Controllers\EstudianteController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/hola', function() {
    return response() ->json([
        'mensaje' => 'Hola Mundo desde mi API',
    ]);
});

Route::get('/estudiantes', [EstudianteController::class, 'index']); 
Route::get('/estudiantes/{id}', [EstudianteController::class, 'show']) -> whereNumber('id');
Route::post('/estudiantes', [EstudianteController::class, 'store']);
Route::put('/estudiantes/{id}', [EstudianteController::class, 'update'])-> whereNumber('id');
Route::delete('/estudiantes/{id}', [EstudianteController::class, 'destroy'])->whereNumber('id');